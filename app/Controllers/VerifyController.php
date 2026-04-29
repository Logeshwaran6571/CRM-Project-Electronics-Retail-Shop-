<?php

namespace App\Controllers;

use App\Models\InvoiceModel;
use App\Models\SalesModel;
use Config\Database;

class VerifyController extends BaseController
{
    public function index($invoice_no)
    {
        $invoiceModel = new InvoiceModel();
        $salesModel = new SalesModel();

        $sale = $salesModel->where('invoice_no', $invoice_no)->first();
        
        if (!$sale) {
            return "Invalid Invoice Number";
        }

        $invoice = $invoiceModel->where('sale_id', $sale['id'])->first();
        
        if (!$invoice) {
            return "No invoice data available for this sale.";
        }

        $db = Database::connect();
        $items = $db->table('invoice_items')
                    ->select('invoice_items.*, products.name as product_name, products.image as product_image')
                    ->join('invoices', 'invoices.id = invoice_items.invoice_id')
                    ->join('products', 'products.id = invoice_items.product_id', 'left')
                    ->where('invoices.sale_id', $sale['id'])
                    ->get()->getResultArray();

        $customer = json_decode($invoice['customer_details'], true);
        $shop = json_decode($invoice['shop_details'], true);

        return view('sales/verify', [
            'invoice'  => $invoice,
            'sale'     => $sale,
            'items'    => $items,
            'customer' => $customer,
            'shop'     => $shop
        ]);
    }
}
