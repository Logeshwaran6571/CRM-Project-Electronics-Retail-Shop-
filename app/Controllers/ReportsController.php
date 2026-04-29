<?php

namespace App\Controllers;

use App\Models\CreditModel;
use App\Models\LeadModel;
use App\Models\SalesModel;

class ReportsController extends BaseController
{
    public function index()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('dashboard');
        }

        $modelCount = new SalesModel();
        $modelRevenue = new SalesModel();
        $modelList = new SalesModel();

        $day = $this->request->getGet('day');
        $month = $this->request->getGet('month');
        $year = $this->request->getGet('year');

        $this->applyDateFilters($modelCount, $day, $month, $year);
        $this->applyDateFilters($modelRevenue, $day, $month, $year);
        $this->applyDateFilters($modelList, $day, $month, $year);

        $data['total_sales'] = $modelCount->countAllResults();
        $data['total_revenue'] = $modelRevenue->selectSum('total_amount')->first()['total_amount'] ?? 0;
        $data['recent_sales'] = $modelList->orderBy('created_at', 'DESC')->findAll();
        $data['filter_day'] = $day;
        $data['filter_month'] = $month;
        $data['filter_year'] = $year;
        $data['title'] = 'Business Reports';
        $data['reportSection'] = 'reports';

        return view('reports/index', $data);
    }

    public function analytics()
    {
        if (session()->get('role') !== 'admin') {
            return redirect()->to('dashboard');
        }

        $db = \Config\Database::connect();
        $salesModel = new SalesModel();
        $leadModel = new LeadModel();
        $creditModel = new CreditModel();

        $billedRevenue = (float) ($db->table('sales')
            ->selectSum('total_amount')
            ->where('status !=', 'cancelled')
            ->get()
            ->getRow('total_amount') ?? 0);

        $cashCollected = (float) ($db->table('sales')
            ->selectSum('total_amount')
            ->where('status !=', 'cancelled')
            ->where('payment_type', 'cash')
            ->get()
            ->getRow('total_amount') ?? 0);

        $creditCollected = (float) ($db->table('credits')
            ->selectSum('paid_amount')
            ->get()
            ->getRow('paid_amount') ?? 0);

        $collectedRevenue = $cashCollected + $creditCollected;
        $outstandingCredit = (float) ($db->table('credits')
            ->selectSum('balance_amount')
            ->where('balance_amount >', 0)
            ->get()
            ->getRow('balance_amount') ?? 0);

        $invoiceCount = $salesModel->where('status !=', 'cancelled')->countAllResults();
        $averageInvoiceValue = $invoiceCount > 0 ? $billedRevenue / $invoiceCount : 0;
        $collectionRate = $billedRevenue > 0 ? round(($collectedRevenue / $billedRevenue) * 100, 1) : 0;

        $data['analyticsKpis'] = [
            'billedRevenue' => $billedRevenue,
            'collectedRevenue' => $collectedRevenue,
            'outstandingCredit' => $outstandingCredit,
            'averageInvoiceValue' => $averageInvoiceValue,
            'collectionRate' => $collectionRate,
            'invoiceCount' => $invoiceCount,
            'leadCount' => $leadModel->countAllResults(),
            'creditCount' => $creditModel->countAllResults(),
        ];

        $startMonth = date('Y-m-01', strtotime('-5 months'));
        $monthlyRows = $db->table('sales')
            ->select("DATE_FORMAT(created_at, '%Y-%m') as month_key, DATE_FORMAT(created_at, '%b %Y') as month_label, COUNT(*) as invoice_count, SUM(total_amount) as revenue", false)
            ->where('status !=', 'cancelled')
            ->where('created_at >=', $startMonth)
            ->groupBy("DATE_FORMAT(created_at, '%Y-%m')", false)
            ->orderBy('month_key', 'ASC')
            ->get()
            ->getResultArray();

        $monthlyTrendMap = [];
        for ($i = 5; $i >= 0; $i--) {
            $key = date('Y-m', strtotime("-{$i} months"));
            $monthlyTrendMap[$key] = [
                'label' => date('M Y', strtotime($key . '-01')),
                'revenue' => 0.0,
                'invoices' => 0,
            ];
        }

        foreach ($monthlyRows as $row) {
            $key = $row['month_key'];

            if (! isset($monthlyTrendMap[$key])) {
                continue;
            }

            $monthlyTrendMap[$key]['revenue'] = (float) ($row['revenue'] ?? 0);
            $monthlyTrendMap[$key]['invoices'] = (int) ($row['invoice_count'] ?? 0);
        }

        $monthlyTrend = array_values($monthlyTrendMap);
        $monthlyTrendRevenue = array_column($monthlyTrend, 'revenue');

        $paymentRows = $db->table('sales')
            ->select('payment_type, SUM(total_amount) as total_amount', false)
            ->where('status !=', 'cancelled')
            ->groupBy('payment_type')
            ->get()
            ->getResultArray();

        $paymentMixMap = [
            'cash' => 0.0,
            'credit' => 0.0,
        ];

        foreach ($paymentRows as $row) {
            $type = strtolower((string) ($row['payment_type'] ?? ''));

            if (! array_key_exists($type, $paymentMixMap)) {
                continue;
            }

            $paymentMixMap[$type] = (float) ($row['total_amount'] ?? 0);
        }

        $leadRows = $db->table('leads')
            ->select('status, COUNT(*) as total', false)
            ->groupBy('status')
            ->get()
            ->getResultArray();

        $leadPipelineMap = [
            'new' => 0,
            'contacted' => 0,
            'interested' => 0,
            'converted' => 0,
            'lost' => 0,
        ];

        foreach ($leadRows as $row) {
            $status = strtolower((string) ($row['status'] ?? ''));

            if (! array_key_exists($status, $leadPipelineMap)) {
                continue;
            }

            $leadPipelineMap[$status] = (int) ($row['total'] ?? 0);
        }

        $topCustomerRows = $db->table('sales')
            ->select("COALESCE(leads.customer_name, 'Walk-in Customer') as customer_name, SUM(sales.total_amount) as revenue, COUNT(sales.id) as invoice_count", false)
            ->join('leads', 'leads.id = sales.lead_id', 'left')
            ->where('sales.status !=', 'cancelled')
            ->groupBy('sales.lead_id, leads.customer_name', false)
            ->orderBy('revenue', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        $topProductRows = $db->table('invoice_items')
            ->select('products.name, SUM(invoice_items.quantity) as units_sold, SUM(invoice_items.total) as revenue_generated', false)
            ->join('products', 'products.id = invoice_items.product_id')
            ->join('invoices', 'invoices.id = invoice_items.invoice_id')
            ->join('sales', 'sales.id = invoices.sale_id')
            ->where('sales.status !=', 'cancelled')
            ->groupBy('invoice_items.product_id, products.name', false)
            ->orderBy('units_sold', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        $creditStatusRows = $db->table('credits')
            ->select('status, COUNT(*) as total_accounts, SUM(balance_amount) as outstanding_amount', false)
            ->groupBy('status')
            ->get()
            ->getResultArray();

        $creditStatusMap = [
            'pending' => ['count' => 0, 'amount' => 0.0],
            'cleared' => ['count' => 0, 'amount' => 0.0],
        ];

        foreach ($creditStatusRows as $row) {
            $status = strtolower((string) ($row['status'] ?? ''));
            // Merge partially_paid into pending for simplified analytics
            $mappedStatus = ($status === 'partially_paid' || $status === 'pending') ? 'pending' : $status;

            if (! array_key_exists($mappedStatus, $creditStatusMap)) {
                continue;
            }

            $creditStatusMap[$mappedStatus]['count'] += (int) ($row['total_accounts'] ?? 0);
            $creditStatusMap[$mappedStatus]['amount'] += (float) ($row['outstanding_amount'] ?? 0);
        }

        $data['analyticsCharts'] = [
            'monthlyTrend' => [
                'labels' => array_column($monthlyTrend, 'label'),
                'revenue' => array_column($monthlyTrend, 'revenue'),
                'invoices' => array_column($monthlyTrend, 'invoices'),
            ],
            'paymentMix' => [
                'labels' => ['Cash', 'Credit'],
                'values' => [$paymentMixMap['cash'], $paymentMixMap['credit']],
            ],
            'leadPipeline' => [
                'labels' => ['New', 'Contacted', 'Interested', 'Converted', 'Lost'],
                'values' => [
                    $leadPipelineMap['new'],
                    $leadPipelineMap['contacted'],
                    $leadPipelineMap['interested'],
                    $leadPipelineMap['converted'],
                    $leadPipelineMap['lost'],
                ],
            ],
            'topCustomers' => [
                'labels' => array_map(static fn ($row) => $row['customer_name'], $topCustomerRows),
                'values' => array_map(static fn ($row) => (float) ($row['revenue'] ?? 0), $topCustomerRows),
            ],
            'topProducts' => [
                'labels' => array_map(static fn ($row) => $row['name'], $topProductRows),
                'values' => array_map(static fn ($row) => (int) ($row['units_sold'] ?? 0), $topProductRows),
            ],
            'creditStatus' => [
                'labels' => ['Pending', 'Cleared'],
                'values' => [
                    $creditStatusMap['pending']['count'],
                    $creditStatusMap['cleared']['count'],
                ],
            ],
        ];

        $peakRevenue = ! empty($monthlyTrendRevenue) ? max($monthlyTrendRevenue) : 0;
        $peakRevenueIndex = $peakRevenue > 0 ? array_search($peakRevenue, $monthlyTrendRevenue, true) : false;
        $dominantPaymentValue = max($paymentMixMap);
        $dominantPaymentType = $dominantPaymentValue === $paymentMixMap['credit'] ? 'Credit' : 'Cash';
        $leadFocusCount = max($leadPipelineMap);
        $leadFocusStatus = $leadFocusCount > 0 ? array_search($leadFocusCount, $leadPipelineMap, true) : 'new';
        $creditOpenCount = $creditStatusMap['pending']['count'];

        $data['analyticsInsights'] = [
            'peakMonth' => $peakRevenueIndex !== false ? $monthlyTrend[$peakRevenueIndex]['label'] : 'No sales yet',
            'dominantPayment' => $dominantPaymentValue > 0 ? $dominantPaymentType : 'No payments yet',
            'leadFocus' => ucfirst(str_replace('_', ' ', (string) $leadFocusStatus)),
            'topCustomer' => $topCustomerRows[0]['customer_name'] ?? 'No customers yet',
            'topProduct' => $topProductRows[0]['name'] ?? 'No products sold yet',
            'openCredits' => $creditOpenCount,
        ];

        $data['title'] = 'Business Analytics';
        $data['reportSection'] = 'analytics';

        return view('reports/analytics', $data);
    }

    private function applyDateFilters(object $query, ?string $day, ?string $month, ?string $year): void
    {
        if ($day !== null && $day !== '') {
            $query->where('DAY(created_at)', $day);
        }

        if ($month !== null && $month !== '') {
            $query->where('MONTH(created_at)', $month);
        }

        if ($year !== null && $year !== '') {
            $query->where('YEAR(created_at)', $year);
        }
    }
}
