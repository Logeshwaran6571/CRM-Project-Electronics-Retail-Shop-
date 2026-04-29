<?php

namespace App\Controllers;

use App\Models\CreditModel;

class CreditController extends BaseController
{
    protected $creditModel;

    public function __construct()
    {
        $this->creditModel = new CreditModel();
    }

    public function index()
    {
        $role = session()->get('role');
        $user_id = session()->get('user_id');

        $query = $this->creditModel
            ->select('credits.*, leads.customer_name, sales.invoice_no')
            ->join('leads', 'leads.id = credits.lead_id')
            ->join('sales', 'sales.id = credits.sale_id');

        // Let all staff see full credit pipeline globally

        $data['credits'] = $query->findAll();
        $data['shop'] = (new \App\Models\ShopSettingModel())->first();
        $data['title'] = 'Credit Management (Udhaar)';
        return view('credits/index', $data);
    }

    public function settle($id)
    {
        // Simple settlement: Mark as cleared and sets balance to zero
        $credit = $this->creditModel->find($id);
        if ($credit) {
            $this->creditModel->update($id, [
                'paid_amount' => $credit['total_amount'],
                'balance_amount' => 0,
                'status' => 'cleared'
            ]);
        }
        return redirect()->to('credits')->with('success', 'Balance settled successfully.');
    }

    public function pay($id)
    {
        $credit = $this->creditModel->find($id);
        if ($credit) {
            $amount = (float)$this->request->getPost('amount');
            if ($amount > 0 && $amount <= $credit['balance_amount']) {
                $newPaid = $credit['paid_amount'] + $amount;
                $newBalance = $credit['balance_amount'] - $amount;
                
                $this->creditModel->update($id, [
                    'paid_amount'    => $newPaid,
                    'balance_amount' => $newBalance,
                    'status'         => $newBalance <= 0 ? 'cleared' : 'pending'
                ]);
                return redirect()->to('credits')->with('success', 'Payment of ₹' . number_format($amount, 2) . ' recorded successfully.');
            }
        }
        return redirect()->to('credits')->with('error', 'Invalid payment amount.');
    }

    public function delete($id)
    {
        $credit = $this->creditModel->find($id);
        if ($credit) {
            // DYNAMIC FIX: Delete linked sale to keep dashboard reflective
            $salesModel = new \App\Models\SalesModel();
            $salesModel->delete($credit['sale_id']);
            
            $this->creditModel->delete($id);
            return redirect()->to('credits')->with('success', 'Credit record and linked sale purged successfully.');
        }
        return redirect()->to('credits')->with('error', 'Record not found.');
    }
}
