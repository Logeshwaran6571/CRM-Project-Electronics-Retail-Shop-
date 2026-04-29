<?php

namespace App\Controllers;

use App\Models\LeadModel;
use App\Models\SalesModel;
use App\Models\FollowUpModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $leadModel = new LeadModel();
        $salesModel = new SalesModel();
        $followUpModel = new FollowUpModel();

        // Admin Stats - DYNAMIC FIX: Only sum active revenue
        if (session()->get('role') === 'admin') {
            $db = \Config\Database::connect();
            
            // 1. Total Revenue: Sum of all non-cancelled transactions
            $data['total_revenue'] = $salesModel->where('status !=', 'cancelled')->selectSum('total_amount')->get()->getRow('total_amount') ?? 0;

            $data['revenue_breakdown'] = [
                'cash' => $salesModel->builder()
                    ->selectSum('total_amount')
                    ->where('status !=', 'cancelled')
                    ->where('payment_type', 'cash')
                    ->get()->getRow('total_amount') ?? 0,
                
                'credit' => $salesModel->builder()
                    ->selectSum('total_amount')
                    ->where('status !=', 'cancelled')
                    ->where('payment_type', 'credit')
                    ->get()->getRow('total_amount') ?? 0,
                
                'others' => $salesModel->builder()
                    ->selectSum('total_amount')
                    ->where('status !=', 'cancelled')
                    ->whereNotIn('payment_type', ['cash', 'credit'])
                    ->get()->getRow('total_amount') ?? 0,

                'excluded' => $salesModel->builder()
                    ->selectSum('total_amount')
                    ->where('status', 'cancelled')
                    ->get()->getRow('total_amount') ?? 0
            ];

            // 2. Growth Calculation - REVENUE
            $curMonthStart = date('Y-m-01 00:00:00');
            $prevMonthStart = date('Y-m-01 00:00:00', strtotime('-1 month'));
            $prevMonthEnd = date('Y-m-t 23:59:59', strtotime('-1 month'));

            $curMonthRevenue = $salesModel->builder()
                ->selectSum('total_amount')
                ->where('created_at >=', $curMonthStart)
                ->where('status !=', 'cancelled')
                ->get()->getRow('total_amount') ?? 0;

            $prevMonthRevenue = $salesModel->builder()
                ->selectSum('total_amount')
                ->where('created_at >=', $prevMonthStart)
                ->where('created_at <=', $prevMonthEnd)
                ->where('status !=', 'cancelled')
                ->get()->getRow('total_amount') ?? 0;

            $data['rev_growth'] = ($prevMonthRevenue > 0) ? round((($curMonthRevenue - $prevMonthRevenue) / $prevMonthRevenue) * 100, 1) : 100;

            // 3. Growth Calculation - LEADS
            $data['total_leads'] = $leadModel->countAll();
            $curMonthLeads = $leadModel->where('created_at >=', $curMonthStart)->countAllResults();
            $prevMonthLeads = $leadModel->where('created_at >=', $prevMonthStart)->where('created_at <=', $prevMonthEnd)->countAllResults();
            $data['leads_growth'] = ($prevMonthLeads > 0) ? round((($curMonthLeads - $prevMonthLeads) / $prevMonthLeads) * 100, 1) : 100;

            // 4. Pending Actions
            $data['pending_followups'] = $followUpModel->join('leads', 'leads.id = followups.lead_id')
                                                       ->where('followups.status', 'pending')
                                                       ->where('leads.assigned_to >', 0)
                                                       ->countAllResults();
            
            $curMonthFollowups = $followUpModel->where('created_at >=', $curMonthStart)->countAllResults();
            $prevMonthFollowups = $followUpModel->where('created_at >=', $prevMonthStart)->where('created_at <=', $prevMonthEnd)->countAllResults();
            $data['followup_growth'] = ($prevMonthFollowups > 0) ? round((($curMonthFollowups - $prevMonthFollowups) / $prevMonthFollowups) * 100, 1) : 0;
            
            // 5. Conversion Rate
            $convertedLeads = (int) ($salesModel->builder()
                ->select('COUNT(DISTINCT sales.lead_id) AS converted_leads', false)
                ->where('sales.lead_id IS NOT NULL', null, false)
                ->where('sales.status !=', 'cancelled')
                ->groupStart()
                    ->where('sales.payment_type', 'cash')
                    ->orWhereIn('sales.id', function($builder) {
                        return $builder->select('sale_id')->from('credits');
                    })
                ->groupEnd()
                ->get()
                ->getRow('converted_leads') ?? 0);
                
            $data['converted_leads'] = $convertedLeads;
            $data['conversion_rate'] = ($data['total_leads'] > 0)
                ? min(100, round(($convertedLeads / $data['total_leads']) * 100, 1))
                : 0;
            
            // Dynamic Chart Data (Last 7 Days) - DYNAMIC FIX
            $chartData = $salesModel->builder()
                ->select("DATE(sales.created_at) as date, SUM(sales.total_amount) as total")
                ->where('sales.status !=', 'cancelled')
                ->groupStart()
                    ->where('sales.payment_type', 'cash')
                    ->orWhereIn('sales.id', function($builder) {
                        return $builder->select('sale_id')->from('credits');
                    })
                ->groupEnd()
                ->groupBy("DATE(sales.created_at)")
                ->orderBy("DATE(sales.created_at)", "ASC")
                ->limit(7)
                ->get()->getResultArray();
                                     
            $data['chart_labels'] = array_column($chartData, 'date');
            $data['chart_values'] = array_column($chartData, 'total');
            
            // Recent Conversions - DYNAMIC FIX
            $data['recent_sales'] = $salesModel->select('sales.*, leads.customer_name')
                ->join('leads', 'leads.id = sales.lead_id', 'left')
                ->where('sales.status !=', 'cancelled')
                ->groupStart()
                    ->where('sales.payment_type', 'cash')
                    ->orWhereIn('sales.id', function($builder) {
                        return $builder->select('sale_id')->from('credits');
                    })
                ->groupEnd()
                ->orderBy('sales.created_at', 'DESC')->limit(5)->findAll();
                                               
            // Hot Leads
            $data['hot_leads'] = $leadModel->where('status', 'interested')->limit(3)->findAll();

            // Fetch Top Pending Follow-ups for the list view
            $data['top_pending'] = $followUpModel->select('followups.*, leads.customer_name, leads.phone')
                                                 ->join('leads', 'leads.id = followups.lead_id')
                                                 ->where('followups.status', 'pending')
                                                 ->where('leads.assigned_to >', 0)
                                                 ->orderBy('followups.follow_up_date', 'ASC')
                                                 ->limit(3)
                                                 ->findAll();

            // Top Selling Products (for amCharts Pie Chart)
            $db = \Config\Database::connect();
            $data['top_products'] = $db->table('invoice_items')
                                       ->select('products.name, SUM(invoice_items.quantity) as total_qty')
                                       ->join('products', 'products.id = invoice_items.product_id')
                                       ->groupBy('invoice_items.product_id')
                                       ->orderBy('total_qty', 'DESC')
                                       ->limit(5)
                                       ->get()->getResultArray();

            // Stock Health Calculation (Standardized to < 5)
            $productModel = new \App\Models\ProductModel();
            $rawModel = new \App\Models\RawMaterialModel();
            $data['low_stock_count'] = $productModel->where('stock <', 5)->countAllResults() + 
                                       $rawModel->where('stock <', 5)->countAllResults();

            return view('dashboard/admin', $data);
        }

        // Staff Stats
        $userId = session()->get('id');
        $data['total_leads'] = $leadModel->where('assigned_to', $userId)->countAllResults();
        $data['total_revenue'] = $salesModel->join('leads', 'leads.id = sales.lead_id')
                                            ->where('leads.assigned_to', $userId)
                                            ->selectSum('sales.total_amount')->first()['total_amount'] ?? 0;
        $data['pending_followups'] = $followUpModel->join('leads', 'leads.id = followups.lead_id')
                                                 ->where('leads.assigned_to', $userId)
                                                 ->where('followups.status', 'pending')
                                                 ->countAllResults();

        // Fetch today's follow-ups for staff
        $data['today_followups'] = $followUpModel->select('followups.*, leads.customer_name')
                                                 ->join('leads', 'leads.id = followups.lead_id')
                                                 ->where('leads.assigned_to', $userId)
                                                 ->where('followups.status', 'pending')
                                                 ->where('followups.follow_up_date <=', date('Y-m-d'))
                                                 ->findAll();

        // Fetch recent sales for staff
        $data['recent_sales'] = $salesModel->select('sales.*, leads.customer_name')
                                           ->join('leads', 'leads.id = sales.lead_id')
                                           ->where('leads.assigned_to', $userId)
                                           ->orderBy('sales.created_at', 'DESC')
                                           ->limit(5)
                                           ->findAll();

        // Fetch hot leads for staff
        $data['hot_leads'] = $leadModel->where('assigned_to', $userId)
                                       ->where('status', 'interested')
                                       ->limit(3)
                                       ->findAll();

        // Stock Health Calculation for Staff (Standardized to < 5)
        $productModel = new \App\Models\ProductModel();
        $rawModel = new \App\Models\RawMaterialModel();
        $data['low_stock_count'] = $productModel->where('stock <', 5)->countAllResults() + 
                                   $rawModel->where('stock <', 5)->countAllResults();

        return view('dashboard/staff', $data);
    }
}
