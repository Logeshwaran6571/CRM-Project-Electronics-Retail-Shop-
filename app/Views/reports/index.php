<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    .reports-switch {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem;
        margin-bottom: 1.1rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.82);
        border: 1px solid rgba(226, 232, 240, 0.95);
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
    }

    .reports-switch a {
        text-decoration: none;
        padding: 0.62rem 1rem;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-muted);
        transition: all 0.2s ease;
    }

    .reports-switch a:hover {
        color: var(--primary);
        background: rgba(99, 102, 241, 0.08);
    }

    .reports-switch a.active {
        color: white;
        background: var(--primary-gradient);
        box-shadow: 0 10px 20px rgba(99, 102, 241, 0.22);
    }
</style>

<?php $hasActiveFilters = !empty($filter_day) || !empty($filter_month) || !empty($filter_year); ?>

<div class="reports-switch">
    <a href="<?= base_url('reports') ?>" class="<?= ($reportSection ?? 'reports') === 'reports' ? 'active' : '' ?>">Business Reports</a>
    <a href="<?= base_url('reports/analytics') ?>" class="<?= ($reportSection ?? '') === 'analytics' ? 'active' : '' ?>">Business Analytics</a>
</div>

<!-- 📊 SaaS KPI Section -->
<div class="kpi-grid">
    <div class="card" style="background: #ffffff !important; padding: 1.5rem !important; border-radius: 16px; border-left: 5px solid var(--primary) !important; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <p class="kpi-title" style="color: var(--primary); font-weight: 800;">Total Invoices</p>
            <h3 class="kpi-value" style="color: var(--text-main);"><?= $total_sales ?></h3>
            <p class="kpi-trend up" style="color: var(--success);"><i class="fas fa-file-invoice"></i> All periods</p>
        </div>
        <div class="kpi-icon" style="background: rgba(99, 102, 241, 0.1); color: var(--primary);">
            <i class="fas fa-receipt"></i>
        </div>
    </div>

    <div class="card" style="background: #ffffff !important; padding: 1.5rem !important; border-radius: 16px; border-left: 5px solid var(--success) !important; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <p class="kpi-title" style="color: var(--success); font-weight: 800;">Gross Revenue</p>
            <h3 class="kpi-value" style="color: var(--text-main);">₹<?= number_format($total_revenue, 2) ?></h3>
            <p class="kpi-trend up" style="color: var(--success);"><i class="fas fa-chart-line"></i> Total collected</p>
        </div>
        <div class="kpi-icon" style="background: rgba(16, 185, 129, 0.1); color: var(--success);">
            <i class="fas fa-wallet"></i>
        </div>
    </div>

    <div class="card" style="background: #ffffff !important; padding: 1.5rem !important; border-radius: 16px; border-left: 5px solid #a855f7 !important; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <p class="kpi-title" style="color: #9333ea; font-weight: 800;">Net Margin (Est.)</p>
            <h3 class="kpi-value" style="color: var(--text-main);">₹<?= number_format($total_revenue * 0.15, 2) ?></h3>
            <p class="kpi-trend up" style="color: #a855f7;"><i class="fas fa-percent"></i> 15% estimated</p>
        </div>
        <div class="kpi-icon" style="background: rgba(168, 85, 247, 0.1); color: #a855f7;">
            <i class="fas fa-piggy-bank"></i>
        </div>
    </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem; margin-bottom: 1.25rem; flex-wrap: wrap;">
        <h4 style="font-weight: 700;">Full Financial History</h4>
        <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
            <button
                type="button"
                id="report-filter-toggle"
                class="btn btn-sm"
                onclick="toggleReportFilters()"
                aria-expanded="<?= $hasActiveFilters ? 'true' : 'false' ?>"
                style="background: <?= $hasActiveFilters ? 'rgba(99, 102, 241, 0.12)' : '#f1f5f9' ?>; color: <?= $hasActiveFilters ? 'var(--primary)' : 'var(--text-muted)' ?>; border: 1px solid <?= $hasActiveFilters ? 'rgba(99, 102, 241, 0.2)' : '#e2e8f0' ?>; padding: 0.45rem 0.8rem;">
                <i class="fas fa-filter"></i> Filters
            </button>
            <button type="button" class="btn btn-sm" onclick="downloadExcel()" style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; padding: 0.45rem 0.8rem; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25);"><i class="fas fa-file-excel"></i> Download Excel</button>
            <button type="button" class="btn btn-primary btn-sm" onclick="printReport()" style="padding: 0.45rem 0.8rem; box-shadow: 0 4px 10px rgba(99, 102, 241, 0.25);"><i class="fas fa-file-pdf"></i> Download PDF Report</button>
        </div>
    </div>

    <form
        method="get"
        action="<?= base_url('reports') ?>"
        id="report-filter-panel"
        style="display: <?= $hasActiveFilters ? 'block' : 'none' ?>; width: 100%; margin: 0 0 0.85rem 0; padding: 0.55rem 0.65rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 0.45rem; align-items: end;">
            <div>
                <label style="font-size: 0.62rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.15rem; display: block; text-transform: uppercase;">Day</label>
                <select name="day" class="form-control" style="background-color: white; border: 1px solid #e2e8f0; font-weight: 600; font-size: 0.82rem; padding: 0.34rem 0.6rem; height: auto; border-radius: 10px;">
                    <option value="">All Days</option>
                    <?php for($i=1; $i<=31; $i++): ?>
                        <option value="<?= $i ?>" <?= isset($filter_day) && $filter_day == $i ? 'selected' : '' ?>><?= str_pad($i, 2, '0', STR_PAD_LEFT) ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div>
                <label style="font-size: 0.62rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.15rem; display: block; text-transform: uppercase;">Month</label>
                <select name="month" class="form-control" style="background-color: white; border: 1px solid #e2e8f0; font-weight: 600; font-size: 0.82rem; padding: 0.34rem 0.6rem; height: auto; border-radius: 10px;">
                    <option value="">All Months</option>
                    <?php
                    $months = [1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August', 9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'];
                    foreach($months as $num => $name): ?>
                        <option value="<?= $num ?>" <?= isset($filter_month) && $filter_month == $num ? 'selected' : '' ?>><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="font-size: 0.62rem; font-weight: 700; color: var(--text-muted); margin-bottom: 0.15rem; display: block; text-transform: uppercase;">Year</label>
                <select name="year" class="form-control" style="background-color: white; border: 1px solid #e2e8f0; font-weight: 600; font-size: 0.82rem; padding: 0.34rem 0.6rem; height: auto; border-radius: 10px;">
                    <option value="">All Years</option>
                    <?php $currentYear = date('Y'); for($y=$currentYear+1; $y>=$currentYear-5; $y--): ?>
                        <option value="<?= $y ?>" <?= isset($filter_year) && $filter_year == $y ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div style="display: flex; gap: 0.4rem; justify-content: flex-end; align-items: end; min-width: 130px;">
                <button type="submit" class="btn btn-primary btn-sm" style="padding: 0.36rem 0.8rem;"><i class="fas fa-filter"></i> Apply</button>
                <a href="<?= base_url('reports') ?>" class="btn btn-sm" style="background: #e2e8f0; color: #475569; border: 1px solid #e2e8f0; padding: 0.36rem 0.7rem;"><i class="fas fa-sync-alt"></i></a>
            </div>
        </div>
    </form>

    <div class="table-container" id="report-table">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; border-bottom: 2px solid #e2e8f0;">
                    <th style="padding: 12px;"><i class="fas fa-calendar-days" style="margin-right: 5px; color: var(--primary);"></i> Date</th>
                    <th style="padding: 12px;"><i class="fas fa-file-invoice" style="margin-right: 5px; color: var(--primary);"></i> Invoice ID</th>
                    <th style="padding: 12px;"><i class="fas fa-sack-dollar" style="margin-right: 5px; color: var(--primary);"></i> Total Revenue</th>
                    <th style="padding: 12px;"><i class="fas fa-wallet" style="margin-right: 5px; color: var(--primary);"></i> Payment Method</th>
                    <th style="padding: 12px;"><i class="fas fa-chart-pie" style="margin-right: 5px; color: var(--primary);"></i> Profit Share</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recent_sales as $sale): ?>
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 12px;"><?= date('d M, Y', strtotime($sale['created_at'])) ?></td>
                    <td style="padding: 12px; font-weight: 700; color: #6366f1;"><?= $sale['invoice_no'] ?></td>
                    <td style="padding: 12px; font-weight: 700;">₹<?= number_format($sale['total_amount'], 2) ?></td>
                    <td style="padding: 12px;">
                        <span style="background:<?= $sale['payment_type'] == 'cash' ? '#dcfce7; color: #166534;' : '#fef3c7; color: #92400e;' ?> padding: 4px 8px; border-radius: 6px; font-size: 0.75rem; font-weight: 700;">
                            <?= strtoupper($sale['payment_type']) ?>
                        </span>
                    </td>
                    <td style="padding: 12px; color: #10b981; font-weight: 600;">₹<?= number_format($sale['total_amount'] * 0.15, 2) ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($recent_sales)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                        <i class="fas fa-folder-open" style="font-size: 2.5rem; opacity: 0.2; margin-bottom: 1rem; display: block;"></i>
                        No data available for the selected period.
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function toggleReportFilters() {
    const panel = document.getElementById('report-filter-panel');
    const toggle = document.getElementById('report-filter-toggle');
    const shouldOpen = panel.style.display === 'none';

    panel.style.display = shouldOpen ? 'block' : 'none';
    toggle.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
    toggle.style.background = shouldOpen ? 'rgba(99, 102, 241, 0.12)' : '#f1f5f9';
    toggle.style.color = shouldOpen ? 'var(--primary)' : 'var(--text-muted)';
    toggle.style.borderColor = shouldOpen ? 'rgba(99, 102, 241, 0.2)' : '#e2e8f0';
}

function printReport() {
    const tableHtml = document.getElementById('report-table').innerHTML;
    const shopName = "Annamalai Electronics & Mobiles";
    const date = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    
    const printWindow = window.open('', '_blank', 'width=900,height=700');
    printWindow.document.write(`
        <html>
            <head>
                <title>Financial Report - ${date}</title>
                <style>
                    body { font-family: 'Inter', sans-serif; padding: 40px; color: #1e293b; }
                    .header { margin-bottom: 30px; border-bottom: 2px solid #6366f1; padding-bottom: 20px; }
                    h2 { margin: 0; color: #6366f1; }
                    .meta { color: #64748b; font-size: 0.9rem; margin-top: 5px; }
                    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                    th { background: #f8fafc; text-align: left; padding: 12px; border-bottom: 2px solid #e2e8f0; font-size: 0.85rem; }
                    td { padding: 12px; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; }
                    .footer { margin-top: 40px; font-size: 0.8rem; color: #94a3b8; text-align: center; }
                </style>
            </head>
            <body>
                <div class="header">
                    <h2>${shopName}</h2>
                    <div class="meta">Full Financial History Report | Generated on ${date}</div>
                </div>
                ${tableHtml}
                <div class="footer">Generated by Electronics CRM System &bull; Confidential Business Document</div>
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 500);
}

function downloadExcel() {
    const table = document.querySelector("#report-table table");
    const wb = XLSX.utils.table_to_book(table, { sheet: "Financial History" });
    const date = new Date().toISOString().split('T')[0];
    const filename = `Financial_Report_${date}.xlsx`;
    XLSX.writeFile(wb, filename);
    
    if (typeof Toast !== 'undefined') {
        Toast.fire({ icon: 'success', title: 'Excel Report Downloaded' });
    }
}
</script>
<script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script>

<?= $this->endSection() ?>
