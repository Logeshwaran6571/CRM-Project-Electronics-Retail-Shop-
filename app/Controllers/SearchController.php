<?php

namespace App\Controllers;

use App\Models\LeadModel;
use App\Models\SalesModel;

class SearchController extends BaseController
{
    public function index()
    {
        $query = $this->request->getVar('q');
        if (!$query) {
            return redirect()->back();
        }

        $role = session()->get('role');
        $user_id = session()->get('user_id');

        $leadModel = new LeadModel();
        $salesModel = new SalesModel();

        // Search Leads
        $leadQuery = $leadModel->select('leads.*, users.name as staff_name')
                               ->join('users', 'users.id = leads.assigned_to', 'left')
                               ->groupStart()
                                   ->like('customer_name', $query)
                                   ->orLike('leads.phone', $query)
                               ->groupEnd();
        
        if ($role !== 'admin') {
            $leadQuery->where('assigned_to', $user_id);
        }
        $data['leads'] = $leadQuery->findAll();

        // Search Sales
        $salesQuery = $salesModel->select('sales.*, leads.customer_name')
                                 ->join('leads', 'leads.id = sales.lead_id', 'left')
                                 ->groupStart()
                                     ->like('invoice_no', $query)
                                     ->orLike('leads.customer_name', $query)
                                     ->orLike('leads.phone', $query)
                                 ->groupEnd();
        
        if ($role !== 'admin') {
            $salesQuery->where('leads.assigned_to', $user_id);
        }
        $data['sales'] = $salesQuery->findAll();

        $data['query'] = $query;
        $data['title'] = 'Search Results: ' . $query;
        return view('search_results', $data);
    }
}
