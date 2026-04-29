<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
    $monthlyTrend = $analyticsCharts['monthlyTrend'] ?? ['labels' => [], 'revenue' => [], 'invoices' => []];
    $paymentMix = $analyticsCharts['paymentMix'] ?? ['labels' => [], 'values' => []];
    $leadPipeline = $analyticsCharts['leadPipeline'] ?? ['labels' => [], 'values' => []];
    $topCustomers = $analyticsCharts['topCustomers'] ?? ['labels' => [], 'values' => []];
    $topProducts = $analyticsCharts['topProducts'] ?? ['labels' => [], 'values' => []];
    $creditStatus = $analyticsCharts['creditStatus'] ?? ['labels' => [], 'values' => []];

    $hasPaymentMix = array_sum($paymentMix['values']) > 0;
    $hasLeadPipeline = array_sum($leadPipeline['values']) > 0;
    $hasTopCustomers = ! empty($topCustomers['labels']);
    $hasTopProducts = ! empty($topProducts['labels']);
    $hasCreditStatus = array_sum($creditStatus['values']) > 0;
?>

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

    .analytics-kpi-note {
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.02em;
    }

    .analytics-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.2rem;
        margin-top: 1.5rem;
    }

    .analytics-card {
        position: relative;
        overflow: hidden;
        border-radius: 22px;
    }

    .analytics-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at top right, rgba(99, 102, 241, 0.08), transparent 32%),
            linear-gradient(180deg, rgba(255,255,255,0.98), rgba(248,250,252,0.98));
        pointer-events: none;
    }

    .analytics-card > * {
        position: relative;
        z-index: 1;
    }

    .analytics-card.span-2 {
        grid-column: span 2;
    }

    .analytics-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1rem;
    }

    .analytics-card-header h4 {
        margin: 0 0 0.25rem;
        font-size: 1.05rem;
        font-weight: 800;
        letter-spacing: -0.02em;
    }

    .analytics-card-header p {
        margin: 0;
        color: var(--text-muted);
        font-size: 0.84rem;
        line-height: 1.5;
    }

    .analytics-insight {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.48rem 0.8rem;
        border-radius: 999px;
        background: rgba(99, 102, 241, 0.08);
        color: var(--primary);
        font-size: 0.76rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .analytics-chart-wrap {
        position: relative;
        height: 320px;
    }

    .analytics-chart-wrap.compact {
        height: 290px;
    }

    .analytics-empty {
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: var(--text-muted);
        font-weight: 600;
        padding: 1rem;
        border-radius: 18px;
        background: rgba(248, 250, 252, 0.75);
        border: 1px dashed #dbe3ef;
    }

    .analytics-banner {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-top: 0.2rem;
        padding: 1rem 1.15rem;
        border-radius: 18px;
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.92), rgba(49, 46, 129, 0.94));
        color: white;
        box-shadow: 0 18px 36px rgba(15, 23, 42, 0.18);
    }

    .analytics-banner h3 {
        margin: 0 0 0.25rem;
        font-size: 1.08rem;
        letter-spacing: -0.02em;
    }

    .analytics-banner p {
        margin: 0;
        color: rgba(255,255,255,0.75);
        font-size: 0.84rem;
    }

    .analytics-banner-stat {
        flex-shrink: 0;
        padding: 0.7rem 0.95rem;
        border-radius: 16px;
        background: rgba(255,255,255,0.1);
        text-align: right;
    }

    .analytics-banner-stat strong {
        display: block;
        font-size: 1.15rem;
        line-height: 1.1;
    }

    .analytics-banner-stat span {
        font-size: 0.75rem;
        color: rgba(255,255,255,0.7);
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    @media (max-width: 1100px) {
        .analytics-grid {
            grid-template-columns: 1fr;
        }

        .analytics-card.span-2 {
            grid-column: span 1;
        }
    }

    @media (max-width: 700px) {
        .analytics-card-header,
        .analytics-banner {
            flex-direction: column;
            align-items: stretch;
        }

        .analytics-banner-stat {
            text-align: left;
        }
    }
</style>

<div class="reports-switch">
    <a href="<?= base_url('reports') ?>" class="<?= ($reportSection ?? '') === 'reports' ? 'active' : '' ?>">Business Reports</a>
    <a href="<?= base_url('reports/analytics') ?>" class="<?= ($reportSection ?? 'analytics') === 'analytics' ? 'active' : '' ?>">Business Analytics</a>
</div>

<div class="analytics-banner">
    <div>
        <h3>Business Analytics Command Center</h3>
        <p>Track revenue momentum, customer concentration, payment behavior, credit risk, and pipeline health from one screen.</p>
    </div>
    <div class="analytics-banner-stat">
        <strong><?= number_format($analyticsKpis['collectionRate'] ?? 0, 1) ?>%</strong>
        <span>Collection Efficiency</span>
    </div>
</div>

<div class="kpi-grid" style="margin-top: 1.35rem;">
    <div class="card" style="background: #ffffff !important; padding: 1.5rem !important; border-radius: 16px; border-left: 5px solid var(--primary) !important; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <p class="kpi-title" style="color: var(--primary); font-weight: 800;">Billed Revenue</p>
            <h3 class="kpi-value" style="color: var(--text-main);">&#8377;<?= number_format($analyticsKpis['billedRevenue'] ?? 0, 2) ?></h3>
            <p class="analytics-kpi-note" style="color: var(--primary);"><i class="fas fa-chart-column"></i> <?= number_format($analyticsKpis['invoiceCount'] ?? 0) ?> invoices tracked</p>
        </div>
        <div class="kpi-icon" style="background: rgba(99, 102, 241, 0.1); color: var(--primary);">
            <i class="fas fa-sack-dollar"></i>
        </div>
    </div>

    <div class="card" style="background: #ffffff !important; padding: 1.5rem !important; border-radius: 16px; border-left: 5px solid var(--success) !important; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <p class="kpi-title" style="color: var(--success); font-weight: 800;">Collected Revenue</p>
            <h3 class="kpi-value" style="color: var(--text-main);">&#8377;<?= number_format($analyticsKpis['collectedRevenue'] ?? 0, 2) ?></h3>
            <p class="analytics-kpi-note" style="color: var(--success);"><i class="fas fa-bolt"></i> Cash sales + credit recoveries</p>
        </div>
        <div class="kpi-icon" style="background: rgba(16, 185, 129, 0.1); color: var(--success);">
            <i class="fas fa-wallet"></i>
        </div>
    </div>

    <div class="card" style="background: #ffffff !important; padding: 1.5rem !important; border-radius: 16px; border-left: 5px solid #f59e0b !important; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <p class="kpi-title" style="color: #d97706; font-weight: 800;">Outstanding Credit</p>
            <h3 class="kpi-value" style="color: var(--text-main);">&#8377;<?= number_format($analyticsKpis['outstandingCredit'] ?? 0, 2) ?></h3>
            <p class="analytics-kpi-note" style="color: #d97706;"><i class="fas fa-clock"></i> <?= number_format($analyticsInsights['openCredits'] ?? 0) ?> open credit account(s)</p>
        </div>
        <div class="kpi-icon" style="background: rgba(245, 158, 11, 0.12); color: #d97706;">
            <i class="fas fa-hourglass-half"></i>
        </div>
    </div>

    <div class="card" style="background: #ffffff !important; padding: 1.5rem !important; border-radius: 16px; border-left: 5px solid #8b5cf6 !important; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <p class="kpi-title" style="color: #7c3aed; font-weight: 800;">Average Invoice</p>
            <h3 class="kpi-value" style="color: var(--text-main);">&#8377;<?= number_format($analyticsKpis['averageInvoiceValue'] ?? 0, 2) ?></h3>
            <p class="analytics-kpi-note" style="color: #7c3aed;"><i class="fas fa-people-group"></i> <?= number_format($analyticsKpis['leadCount'] ?? 0) ?> leads in pipeline</p>
        </div>
        <div class="kpi-icon" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
            <i class="fas fa-receipt"></i>
        </div>
    </div>
</div>

<div class="analytics-grid">
    <div class="card analytics-card span-2">
        <div class="analytics-card-header">
            <div>
                <h4>Revenue Momentum</h4>
                <p>Six-month view of billed revenue and invoice throughput to reveal growth spikes and slow periods.</p>
            </div>
            <span class="analytics-insight"><i class="fas fa-rocket"></i> Peak: <?= esc($analyticsInsights['peakMonth'] ?? 'No sales yet') ?></span>
        </div>
        <div class="analytics-chart-wrap">
            <canvas id="monthlyTrendChart"></canvas>
        </div>
    </div>

    <div class="card analytics-card">
        <div class="analytics-card-header">
            <div>
                <h4>Payment Mix</h4>
                <p>Understand how much value comes in immediately versus how much is entering the credit cycle.</p>
            </div>
            <span class="analytics-insight"><i class="fas fa-coins"></i> Dominant: <?= esc($analyticsInsights['dominantPayment'] ?? 'No payments yet') ?></span>
        </div>
        <div class="analytics-chart-wrap compact">
            <?php if ($hasPaymentMix): ?>
                <canvas id="paymentMixChart"></canvas>
            <?php else: ?>
                <div class="analytics-empty">No payment mix data available yet.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card analytics-card">
        <div class="analytics-card-header">
            <div>
                <h4>Lead Pipeline</h4>
                <p>Compare how many prospects sit in each stage so the team knows where follow-up energy should go.</p>
            </div>
            <span class="analytics-insight"><i class="fas fa-bullseye"></i> Focus: <?= esc($analyticsInsights['leadFocus'] ?? 'New') ?></span>
        </div>
        <div class="analytics-chart-wrap compact">
            <?php if ($hasLeadPipeline): ?>
                <canvas id="leadPipelineChart"></canvas>
            <?php else: ?>
                <div class="analytics-empty">No lead pipeline data available yet.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card analytics-card">
        <div class="analytics-card-header">
            <div>
                <h4>Top Customers by Revenue</h4>
                <p>Spot who is contributing the most revenue so the business can protect and grow those relationships.</p>
            </div>
            <span class="analytics-insight"><i class="fas fa-crown"></i> Leader: <?= esc($analyticsInsights['topCustomer'] ?? 'No customers yet') ?></span>
        </div>
        <div class="analytics-chart-wrap compact">
            <?php if ($hasTopCustomers): ?>
                <canvas id="topCustomersChart"></canvas>
            <?php else: ?>
                <div class="analytics-empty">No customer revenue data available yet.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card analytics-card">
        <div class="analytics-card-header">
            <div>
                <h4>Product Movement</h4>
                <p>Measure which products are moving fastest so purchasing and stocking decisions stay data-driven.</p>
            </div>
            <span class="analytics-insight"><i class="fas fa-box-open"></i> Best mover: <?= esc($analyticsInsights['topProduct'] ?? 'No products sold yet') ?></span>
        </div>
        <div class="analytics-chart-wrap compact">
            <?php if ($hasTopProducts): ?>
                <canvas id="topProductsChart"></canvas>
            <?php else: ?>
                <div class="analytics-empty">No invoice item data available yet.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card analytics-card">
        <div class="analytics-card-header">
            <div>
                <h4>Credit Status Exposure</h4>
                <p>Track how many credit accounts are open versus cleared to keep working capital risk visible.</p>
            </div>
            <span class="analytics-insight"><i class="fas fa-shield-halved"></i> Open accounts: <?= number_format($analyticsInsights['openCredits'] ?? 0) ?></span>
        </div>
        <div class="analytics-chart-wrap compact">
            <?php if ($hasCreditStatus): ?>
                <canvas id="creditStatusChart"></canvas>
            <?php else: ?>
                <div class="analytics-empty">No credit status data available yet.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const analyticsData = {
        monthlyTrend: <?= json_encode($monthlyTrend, JSON_UNESCAPED_UNICODE) ?>,
        paymentMix: <?= json_encode($paymentMix, JSON_UNESCAPED_UNICODE) ?>,
        leadPipeline: <?= json_encode($leadPipeline, JSON_UNESCAPED_UNICODE) ?>,
        topCustomers: <?= json_encode($topCustomers, JSON_UNESCAPED_UNICODE) ?>,
        topProducts: <?= json_encode($topProducts, JSON_UNESCAPED_UNICODE) ?>,
        creditStatus: <?= json_encode($creditStatus, JSON_UNESCAPED_UNICODE) ?>
    };

    const chartFontFamily = "'Inter', sans-serif";
    const gridColor = 'rgba(148, 163, 184, 0.14)';
    const labelColor = '#64748b';
    const titleColor = '#1e293b';

    const formatCompactCurrency = (value) => {
        const amount = Number(value || 0);
        const absolute = Math.abs(amount);

        if (absolute >= 10000000) {
            return '₹' + (amount / 10000000).toFixed(1).replace(/\.0$/, '') + 'Cr';
        }

        if (absolute >= 100000) {
            return '₹' + (amount / 100000).toFixed(1).replace(/\.0$/, '') + 'L';
        }

        if (absolute >= 1000) {
            return '₹' + (amount / 1000).toFixed(1).replace(/\.0$/, '') + 'K';
        }

        return '₹' + amount.toLocaleString('en-IN', { maximumFractionDigits: 0 });
    };

    const baseTooltipCallbacks = {
        label: function(context) {
            const label = context.dataset.label ? context.dataset.label + ': ' : '';
            return label + formatCompactCurrency(context.raw || 0);
        }
    };

    Chart.defaults.font.family = chartFontFamily;
    Chart.defaults.color = labelColor;

    const buildLineBarChart = () => {
        const canvas = document.getElementById('monthlyTrendChart');
        if (!canvas) return;

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: analyticsData.monthlyTrend.labels,
                datasets: [
                    {
                        type: 'bar',
                        label: 'Invoices',
                        data: analyticsData.monthlyTrend.invoices,
                        backgroundColor: 'rgba(99, 102, 241, 0.16)',
                        borderColor: 'rgba(99, 102, 241, 0.65)',
                        borderWidth: 1.5,
                        borderRadius: 10,
                        yAxisID: 'yInvoices',
                    },
                    {
                        type: 'line',
                        label: 'Revenue',
                        data: analyticsData.monthlyTrend.revenue,
                        tension: 0.36,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.18)',
                        fill: true,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#10b981',
                        yAxisID: 'yRevenue',
                    }
                ]
            },
            options: {
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { labels: { usePointStyle: true, color: titleColor } },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                if (context.dataset.yAxisID === 'yInvoices') {
                                    return 'Invoices: ' + context.raw;
                                }
                                return 'Revenue: ' + formatCompactCurrency(context.raw || 0);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: labelColor }
                    },
                    yRevenue: {
                        position: 'left',
                        beginAtZero: true,
                        grid: { color: gridColor },
                        ticks: {
                            callback: function(value) { return formatCompactCurrency(value); }
                        }
                    },
                    yInvoices: {
                        position: 'right',
                        beginAtZero: true,
                        grid: { display: false },
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    };

    const buildDoughnutChart = (id, labels, values, colors, tooltipLabel) => {
        const canvas = document.getElementById(id);
        if (!canvas) return;

        new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors,
                    borderColor: '#ffffff',
                    borderWidth: 3,
                    hoverOffset: 8
                }]
            },
            options: {
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 18
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const raw = context.raw || 0;
                                return tooltipLabel === 'currency'
                                    ? context.label + ': ' + formatCompactCurrency(raw)
                                    : context.label + ': ' + raw;
                            }
                        }
                    }
                }
            }
        });
    };

    const buildBarChart = (id, labels, values, color, formatter) => {
        const canvas = document.getElementById(id);
        if (!canvas) return;

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: color,
                    borderRadius: 10,
                    borderSkipped: false
                }]
            },
            options: {
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return formatter(context.raw || 0);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: gridColor },
                        ticks: {
                            callback: function(value) {
                                return formatter(value);
                            }
                        }
                    },
                    y: {
                        grid: { display: false }
                    }
                }
            }
        });
    };

    const buildVerticalBarChart = (id, labels, values, colors) => {
        const canvas = document.getElementById(id);
        if (!canvas) return;

        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors,
                    borderRadius: 12,
                    borderSkipped: false
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Leads: ' + (context.raw || 0);
                            }
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor },
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    };

    buildLineBarChart();
    buildDoughnutChart('paymentMixChart', analyticsData.paymentMix.labels, analyticsData.paymentMix.values, ['#10b981', '#f59e0b'], 'currency');
    buildVerticalBarChart('leadPipelineChart', analyticsData.leadPipeline.labels, analyticsData.leadPipeline.values, ['#60a5fa', '#38bdf8', '#818cf8', '#10b981', '#f87171']);
    buildBarChart('topCustomersChart', analyticsData.topCustomers.labels, analyticsData.topCustomers.values, 'rgba(99, 102, 241, 0.78)', formatCompactCurrency);
    buildBarChart('topProductsChart', analyticsData.topProducts.labels, analyticsData.topProducts.values, 'rgba(14, 165, 233, 0.78)', function(value) { return value + ' units'; });
    buildDoughnutChart('creditStatusChart', analyticsData.creditStatus.labels, analyticsData.creditStatus.values, ['#f59e0b', '#10b981'], 'count');
</script>
<?= $this->endSection() ?>
