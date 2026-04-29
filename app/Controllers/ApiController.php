<?php

namespace App\Controllers;

use App\Models\FollowUpModel;
use App\Models\CreditModel;
use App\Models\LeadModel;

class ApiController extends BaseController
{
    public function notifications()
    {
        $this->response->setHeader('Content-Type', 'application/json');
        
        $userId = session()->get('id');
        $role = session()->get('role');
        $notifications = [];

        // Get Follow Up Model
        $followUpModel = new FollowUpModel();
        $creditModel = new CreditModel();
        $leadModel = new LeadModel();

        // Fetch Pending Follow-ups
        $followUpQuery = $followUpModel->select('followups.*, leads.customer_name, leads.phone')
                                       ->join('leads', 'leads.id = followups.lead_id')
                                       ->where('followups.status', 'pending')
                                       ->where('followups.follow_up_date <=', date('Y-m-d'));

        // If staff, only show their assigned leads
        if ($role !== 'admin') {
            $followUpQuery->where('leads.assigned_to', $userId);
        }

        $pendingFollowUps = $followUpQuery->orderBy('followups.follow_up_date', 'ASC')
                                         ->limit(5)
                                         ->findAll();

        foreach ($pendingFollowUps as $followUp) {
            $notifications[] = [
                'id' => 'followup_' . $followUp['id'],
                'type' => 'followup',
                'title' => 'Follow-up Pending: ' . $followUp['customer_name'],
                'description' => 'Phone: ' . ($followUp['phone'] ?? 'N/A'),
                'url' => base_url('followups'),
                'timestamp' => strtotime($followUp['follow_up_date']),
                'time_ago' => $this->getTimeAgo($followUp['follow_up_date']),
                'priority' => 'high'
            ];
        }

        // Fetch Pending Dues (Credits with pending status)
        $creditQuery = $creditModel->select('credits.*, leads.customer_name, leads.phone')
                                   ->join('leads', 'leads.id = credits.lead_id')
                                   ->where('credits.status', 'pending')
                                   ->where('credits.balance_amount >', 0);

        // If staff, only show credits from their assigned leads
        if ($role !== 'admin') {
            $creditQuery->where('leads.assigned_to', $userId);
        }

        $pendingCredits = $creditQuery->orderBy('credits.created_at', 'DESC')
                                      ->limit(5)
                                      ->findAll();

        foreach ($pendingCredits as $credit) {
            $notifications[] = [
                'id' => 'credit_' . $credit['id'],
                'type' => 'credit',
                'title' => 'Pending Due: ₹' . number_format($credit['balance_amount'], 2),
                'description' => $credit['customer_name'] . ' (Balance)',
                'url' => base_url('credits'),
                'timestamp' => strtotime($credit['created_at']),
                'time_ago' => $this->getTimeAgo($credit['created_at']),
                'priority' => 'medium'
            ];
        }

        // Fetch Low Stock Items (Products and Raw Materials)
        $productModel = new \App\Models\ProductModel();
        $rawMaterialModel = new \App\Models\RawMaterialModel();

        $lowStockProducts = $productModel->where('stock <', 5)->findAll();
        $lowStockRaw = $rawMaterialModel->where('stock <', 5)->findAll();

        // Total Low Stock Count
        $totalLowCount = count($lowStockProducts) + count($lowStockRaw);

        if ($totalLowCount > 3) {
            // Grouped notification
            $notifications[] = [
                'id' => 'stock_health_summary',
                'type' => 'stock',
                'title' => 'Stock Health: ' . $totalLowCount . ' Items Low',
                'description' => 'Multiple products & materials are below threshold.',
                'url' => base_url('inventory'),
                'timestamp' => time(),
                'time_ago' => 'Just now',
                'priority' => 'critical'
            ];
        } else {
            // Individual notifications
            foreach ($lowStockProducts as $product) {
                $notifications[] = [
                    'id' => 'product_stock_' . $product['id'],
                    'type' => 'stock',
                    'title' => 'Low Stock: ' . $product['name'],
                    'description' => 'Only ' . $product['stock'] . ' unit' . ($product['stock'] != 1 ? 's' : '') . ' remaining',
                    'url' => base_url('inventory'),
                    'timestamp' => time(),
                    'time_ago' => 'Just now',
                    'priority' => 'critical'
                ];
            }

            foreach ($lowStockRaw as $raw) {
                $notifications[] = [
                    'id' => 'raw_stock_' . $raw['id'],
                    'type' => 'stock',
                    'title' => 'Low Stock: ' . $raw['name'],
                    'description' => 'Only ' . $raw['stock'] . ' unit' . ($raw['stock'] != 1 ? 's' : '') . ' remaining',
                    'url' => base_url('inventory'),
                    'timestamp' => time(),
                    'time_ago' => 'Just now',
                    'priority' => 'critical'
                ];
            }
        }

        // Sort by priority (critical first) and then timestamp
        usort($notifications, function($a, $b) {
            $priorities = ['critical' => 1, 'high' => 2, 'medium' => 3, 'low' => 4];
            $pA = $priorities[$a['priority']] ?? 99;
            $pB = $priorities[$b['priority']] ?? 99;
            
            if ($pA != $pB) {
                return $pA - $pB;
            }
            return $b['timestamp'] - $a['timestamp'];
        });

        // Limit to 8 notifications
        $notifications = array_slice($notifications, 0, 8);

        return $this->response->setJSON([
            'notifications' => $notifications,
            'total_count' => count($pendingFollowUps) + count($pendingCredits) + count($lowStockProducts) + count($lowStockRaw)
        ]);
    }

    private function getTimeAgo($date)
    {
        $timestamp = strtotime($date);
        $now = time();
        $diff = $now - $timestamp;

        if ($diff < 60) {
            return 'Just now';
        } elseif ($diff < 3600) {
            $mins = floor($diff / 60);
            return $mins . ' minute' . ($mins > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ago';
        } elseif ($diff < 604800) {
            $days = floor($diff / 86400);
            return $days . ' day' . ($days > 1 ? 's' : '') . ' ago';
        } else {
            return date('M d, Y', $timestamp);
        }
    }
}
