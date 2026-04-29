<?php

namespace App\Controllers;

use App\Models\SalesModel;
use App\Models\LeadModel;
use App\Models\ProductModel;
use App\Models\InvoiceModel;
use App\Models\CreditModel;
use App\Models\ShopSettingModel;

class SalesController extends BaseController
{
    protected $salesModel;
    protected $leadModel;
    protected $productModel;
    protected $rawModel;

    public function __construct()
    {
        $this->salesModel = new SalesModel();
        $this->leadModel = new LeadModel();
        $this->productModel = new ProductModel();
        $this->rawModel = new \App\Models\RawMaterialModel();
    }

    public function index()
    {
        $role = session()->get('role');
        $user_id = session()->get('user_id');

        $data['sales'] = $this->salesModel->select('sales.*, leads.customer_name, leads.phone, leads.state as customer_state, invoices.cgst, invoices.sgst, invoices.igst, invoices.total_tax')
                                          ->join('leads', 'leads.id = sales.lead_id', 'left')
                                          ->join('invoices', 'invoices.sale_id = sales.id', 'left')
                                          ->orderBy('sales.created_at', 'DESC')
                                          ->findAll();

        $data['title'] = 'Sales & Invoices';
        return view('sales/index', $data);
    }

    public function create()
    {
        $role = session()->get('role');
        $user_id = session()->get('user_id');

        // Make all leads searchable for all staff during billing
        $data['leads'] = $this->leadModel->findAll();
        
        $data['products'] = $this->productModel->where('stock >', 0)->findAll();
        $data['raw_materials'] = $this->rawModel->where('stock >', 0)->findAll();
        $data['shop'] = (new ShopSettingModel())->first();
        $data['title'] = 'Create New Sale';
        return view('sales/create', $data);
    }

    public function store()
    {
        // Validation and complex logic for GST calculation would go here.
        // For brevity in this demo, I'll implement the core flow.
        
        $post = $this->request->getPost();
        
        // --- LOGIC FIX: Prevent empty bills ---
        if (empty($post['cart_items']) || json_decode($post['cart_items']) == [] || $post['grand_total'] <= 0) {
            return redirect()->back()->withInput()->with('error', 'Cannot process an empty bill. Please add at least one item.');
        }

        $invoice_no = 'INV-' . time();
        
        $saleData = [
            'lead_id'      => $post['lead_id'],
            'invoice_no'   => $invoice_no,
            'total_amount' => $post['grand_total'],
            'payment_type' => $post['payment_type'],
            'status'       => $post['payment_type'] == 'cash' ? 'completed' : 'partial'
        ];

        $sale_id = $this->salesModel->insert($saleData);

        // Update Lead status to converted
        $this->leadModel->update($post['lead_id'], ['status' => 'converted']);

        // Handle Invoicing (GST logic)
        $invoiceModel = new InvoiceModel();
        $shop = (new ShopSettingModel())->first();
        $lead = $this->leadModel->find($post['lead_id']);

        $invoiceData = [
            'sale_id'      => $sale_id,
            'invoice_date' => date('Y-m-d'),
            'shop_details' => json_encode($shop),
            'customer_details' => json_encode($lead),
            'cgst'         => $post['total_cgst'],
            'sgst'         => $post['total_sgst'],
            'igst'         => $post['total_igst'] ?? 0,
            'total_tax'    => $post['total_tax'],
            'grand_total'  => $post['grand_total'],
            'qr_code'      => 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' . urlencode(base_url('verify/' . $invoice_no))
        ];

        $invoice_id = $invoiceModel->insert($invoiceData);
        $cartItems = json_decode($post['cart_items'], true);

        foreach ($cartItems as $item) {
            // Insert into invoice_items
            $db = \Config\Database::connect();
            $db->table('invoice_items')->insert([
                'invoice_id' => $invoice_id,
                'product_id' => $item['id'],
                'quantity'   => $item['qty'],
                'unit_price' => $item['price'],
                'tax_rate'   => $item['taxRate'],
                'tax_amount' => $item['taxAmt'],
                'total'      => $item['total'],
                'item_type'  => $item['type'] ?? 'product' // Track type for future reference
            ]);

            // Deduct Stock based on type
            if (($item['type'] ?? 'product') === 'product') {
                $product = $this->productModel->find($item['id']);
                if ($product) {
                    $this->productModel->update($item['id'], [
                        'stock' => $product['stock'] - $item['qty']
                    ]);
                }
            } else {
                $material = $this->rawModel->find($item['id']);
                if ($material) {
                    $this->rawModel->update($item['id'], [
                        'stock' => $material['stock'] - $item['qty']
                    ]);
                }
            }
        }

        // Handle Credit if payment_type is credit
        if ($post['payment_type'] == 'credit') {
            $creditModel = new CreditModel();
            
            // --- DATE BUG FIX: Handle empty due_date ---
            $dueDate = !empty($post['due_date']) ? $post['due_date'] : date('Y-m-d', strtotime('+7 days'));
            
            $creditModel->insert([
                'sale_id'        => $sale_id,
                'lead_id'        => $post['lead_id'],
                'total_amount'   => $post['grand_total'],
                'paid_amount'    => $post['paid_amount'] ?: 0, // Fallback to 0 if empty
                'balance_amount' => $post['grand_total'] - ($post['paid_amount'] ?: 0),
                'due_date'       => $dueDate,
                'status'         => 'pending'
            ]);
        }

        return redirect()->to('sales')->with('success', 'Sale processed and invoice generated: ' . $invoice_no);
    }

    public function viewInvoice($id)
    {
        $invoiceModel = new InvoiceModel();
        $data['invoice'] = $invoiceModel->select('invoices.*, sales.invoice_no')
                                        ->join('sales', 'sales.id = invoices.sale_id')
                                        ->where('invoices.sale_id', $id)
                                        ->first();
        
        if (!$data['invoice']) {
            return redirect()->to('sales')->with('error', 'Invoice record not found.');
        }

        // Regenerate dynamic QR code for old/new invoices to point to verification page
        $data['invoice']['qr_code'] = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' . urlencode(base_url('verify/' . $data['invoice']['invoice_no']));

        // Fetch invoice items with smart name resolution
        $db = \Config\Database::connect();
        $itemsRaw = $db->table('invoice_items')
                            ->select('invoice_items.*, products.name as product_lookup, products.hsn_code')
                            ->join('products', 'products.id = invoice_items.product_id', 'left')
                            ->where('invoice_id', $data['invoice']['id'])
                            ->get()->getResultArray();

        $data['items'] = [];
        foreach ($itemsRaw as $item) {
            if ($item['item_type'] === 'material') {
                $material = $this->rawModel->find($item['product_id']);
                $item['product_name'] = $material['name'] ?? 'Unknown Material';
                $item['hsn_code'] = 'N/A'; // Or a custom field if you have one
            } else {
                $item['product_name'] = $item['product_lookup'] ?? 'Unknown Product';
            }
            $data['items'][] = $item;
        }

        $data['shop'] = (new \App\Models\ShopSettingModel())->first();
        $data['customer'] = json_decode($data['invoice']['customer_details'], true);
        $data['title'] = 'Tax Invoice: ' . $data['invoice']['invoice_no'];
        
        return view('sales/invoice', $data);
    }

    public function delete($id)
    {
        // Deleting a sale will cascade to invoices, invoice_items, and credits due to FK constraints
        if ($this->salesModel->delete($id)) {
            return redirect()->to('sales')->with('success', 'Transaction and all linked invoice records have been permanently removed.');
        }
        return redirect()->to('sales')->with('error', 'Failed to delete transaction.');
    }
}
