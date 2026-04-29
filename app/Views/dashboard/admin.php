<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- 🔷 A. KPI CARDS (SaaS Style) -->
<div class="kpi-grid">
    <a href="<?= base_url('reports') ?>" class="kpi-link" aria-label="Open reports">
    <div class="card kpi-card" style="background-image: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), url('<?= base_url('images/dashboard/revenue.png') ?>') !important; background-size: cover !important; background-position: center !important; border-left: 5px solid #6366f1 !important; border-radius: 18px;">
        <div>
            <p class="kpi-title" style="color: #4f46e5; font-weight: 800; letter-spacing: 0.5px;">Total Revenue</p>
            <h3 class="kpi-value count-up" data-value="<?= $total_revenue ?>" style="font-size: 1.6rem; color: #1e1b4b;">₹<?= number_format($total_revenue, 2) ?></h3>
            <p class="kpi-trend <?= $rev_growth >= 0 ? 'up' : 'down' ?>">
                <i class="fas <?= $rev_growth >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' ?>"></i> 
                <?= abs($rev_growth) ?>% <span style="color: var(--text-muted); font-weight: 400;">vs last month</span>
            </p>
        </div>
        <div class="kpi-icon" style="background: #ffffff; color: var(--primary); border: 2px solid rgba(99, 102, 241, 0.15); box-shadow: 0 8px 16px rgba(99, 102, 241, 0.1);">
            <i class="fas fa-sack-dollar"></i>
        </div>
    </div>
    </a>

    <a href="<?= base_url('leads') ?>" class="kpi-link" aria-label="Open leads">
    <div class="card kpi-card" style="background-image: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), url('<?= base_url('images/dashboard/leads.png') ?>') !important; background-size: cover !important; background-position: center !important; border-left: 5px solid #8b5cf6 !important; border-radius: 18px;">
        <div>
            <p class="kpi-title" style="color: #7c3aed; font-weight: 800; letter-spacing: 0.5px;">Total Leads</p>
            <h3 class="kpi-value count-up" data-value="<?= $total_leads ?>" style="color: #2e1065;"><?= $total_leads ?></h3>
            <p class="kpi-trend <?= $leads_growth >= 0 ? 'up' : 'down' ?>">
                <i class="fas <?= $leads_growth >= 0 ? 'fa-arrow-up' : 'fa-arrow-down' ?>"></i> 
                <?= abs($leads_growth) ?>% <span style="color: var(--text-muted); font-weight: 400;">new arrivals</span>
            </p>
        </div>
        <div class="kpi-icon" style="background: #ffffff; color: #8b5cf6; border: 2px solid rgba(139, 92, 246, 0.15); box-shadow: 0 8px 16px rgba(139, 92, 246, 0.1);">
            <i class="fas fa-address-book"></i>
        </div>
    </div>
    </a>

    <a href="<?= base_url('followups') ?>" class="kpi-link" aria-label="Open follow-ups">
    <div class="card kpi-card" style="background-image: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), url('<?= base_url('images/dashboard/actions.png') ?>') !important; background-size: cover !important; background-position: center !important; border-left: 5px solid #f43f5e !important; border-radius: 18px;">
        <div>
            <p class="kpi-title" style="color: #e11d48; font-weight: 800; letter-spacing: 0.5px;">Pending Actions</p>
            <h3 class="kpi-value count-up" data-value="<?= $pending_followups ?>" style="color: #881337;"><?= $pending_followups ?></h3>
            <p class="kpi-trend <?= $followup_growth >= 0 ? 'down' : 'up' ?>">
                <i class="fas <?= $followup_growth >= 0 ? 'fa-exclamation-circle' : 'fa-check-circle' ?>"></i> 
                <?= abs($followup_growth) ?>% <span style="color: var(--text-muted); font-weight: 400;">vs last month</span>
            </p>
        </div>
        <div class="kpi-icon" style="background: #ffffff; color: #f43f5e; border: 2px solid rgba(244, 63, 94, 0.15); box-shadow: 0 8px 16px rgba(244, 63, 94, 0.1);">
            <i class="fas fa-triangle-exclamation"></i>
        </div>
    </div>
    </a>


    <a href="<?= base_url('inventory') ?>" class="kpi-link" aria-label="Open inventory">
    <div class="card kpi-card" style="background-image: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), url('<?= base_url('images/dashboard/'.($low_stock_count > 0 ? 'stock.png' : 'conversion.png')) ?>') !important; background-size: cover !important; background-position: center !important; border-left: 5px solid <?= $low_stock_count > 0 ? '#f59e0b' : '#10b981' ?> !important; border-radius: 18px;">
        <div>
            <p class="kpi-title" style="color: <?= $low_stock_count > 0 ? '#d97706' : '#059669' ?>; font-weight: 800; letter-spacing: 0.5px;">Stock Health</p>
            <h3 class="kpi-value" style="color: <?= $low_stock_count > 0 ? '#78350f' : '#064e3b' ?>;">
                <?= $low_stock_count > 0 ? $low_stock_count : 'Healthy' ?>
            </h3>
            <p class="kpi-trend <?= $low_stock_count > 0 ? 'down' : 'up' ?>">
                <i class="fas <?= $low_stock_count > 0 ? 'fa-triangle-exclamation' : 'fa-check-circle' ?>"></i> 
                <?= $low_stock_count > 0 ? 'Items below threshold' : 'All items in stock' ?>
            </p>
        </div>
        <div class="kpi-icon" style="background: #ffffff; color: <?= $low_stock_count > 0 ? '#f59e0b' : 'var(--success)' ?>; border: 2px solid <?= $low_stock_count > 0 ? 'rgba(245, 158, 11, 0.15)' : 'rgba(16, 185, 129, 0.15)' ?>; box-shadow: 0 8px 16px rgba(0,0,0,0.05);">
            <i class="fas fa-boxes-stacked"></i>
        </div>
    </div>
    </a>
</div>

<!-- 📈 B. CHARTS & SMART PANELS -->
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem;">
    <!-- 📊 AM Charts Row -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <!-- Revenue Line Chart -->
        <div class="card" style="height: 100%; position: relative; overflow: hidden; background: linear-gradient(165deg, #ffffff 0%, #f9fafb 100%); border: 1px solid rgba(0,0,0,0.03);">
            <div style="position: relative; z-index: 1; margin-bottom: 1rem; display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <h4 style="font-weight: 800; margin-bottom: 4px; font-size: 1.05rem; color: #1e293b;">Revenue Trend</h4>
                    <p style="font-size: 0.78rem; color: #64748b; letter-spacing: 0.3px; font-weight: 500;">Performance Analytics (Last 7 Days)</p>
                </div>
                <div style="display: flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 12px; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2); font-size: 0.7rem; font-weight: 700; color: #10b981; letter-spacing: 0.5px;">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #10b981; animation: pulse-live 1.5s infinite;"></span>
                    LIVE
                </div>
            </div>
            <div id="chartdiv_sales" style="height: 280px; width: 100%; position: relative; z-index: 1;"></div>
        </div>

        <!-- Top Products Pie Chart -->
        <div class="card" style="height: 100%; position: relative; overflow: hidden; background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);">
            <div style="position: absolute; bottom: -30px; left: -30px; width: 120px; height: 120px; background: radial-gradient(circle, rgba(16,185,129,0.05) 0%, transparent 70%); pointer-events: none;"></div>
            <div style="margin-bottom: 0.5rem; position: relative; z-index: 1; display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <h4 style="font-weight: 800; margin-bottom: 2px; font-size: 1.05rem; color: #000000;">Top Selling Products</h4>
                    <p style="font-size: 0.78rem; color: var(--text-muted); letter-spacing: 0.3px;">Market Share by Volume</p>
                </div>
                <div style="display: flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 12px; background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2); font-size: 0.7rem; font-weight: 700; color: #10b981; letter-spacing: 0.5px;">
                    <span style="width: 6px; height: 6px; border-radius: 50%; background: #10b981; animation: pulse-live 1.5s infinite;"></span>
                    LIVE
                </div>
            </div>
            <div id="chartdiv_products" style="height: 310px; width: 100%; position: relative; z-index: 1;"></div>
        </div>
    </div>

    <!-- 🧠 C. SMART PANELS -->
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">


        <!-- Follow-up Alerts -->
        <div class="card" style="border-left: 4px solid var(--warning); height: 100%; display: flex; flex-direction: column;">
            <h4 style="font-weight: 700; margin-bottom: 0.5rem;">🔔 Pending Closures</h4>
            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1.5rem;">You have <strong><?= $pending_followups ?></strong> follow-ups pending across the shop.</p>
            
            <div style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 1.5rem; flex-grow: 1;">
                <?php foreach($top_pending as $tp): ?>
                <div style="padding: 12px; background: #fffbeb; border-radius: 12px; border: 1px solid #fef3c7; display: flex; align-items: center; gap: 12px; transition: all 0.2s ease;">
                    <div style="width: 38px; height: 38px; border-radius: 50%; background: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 0.9rem;">
                        <i class="fas fa-user"></i>
                    </div>
                    <div style="flex: 1; overflow: hidden;">
                        <div style="font-weight: 700; font-size: 0.85rem; color: #92400e; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= $tp['customer_name'] ?></div>
                        <div style="font-size: 0.7rem; color: #b45309; display: flex; align-items: center; gap: 4px;">
                            <i class="fas fa-phone-alt" style="font-size: 0.6rem; opacity: 0.7;"></i> <?= $tp['phone'] ?>
                        </div>
                    </div>
                    <div style="text-align: right; flex-shrink: 0;">
                        <div style="font-size: 0.7rem; font-weight: 800; color: #d97706; text-transform: uppercase;"><?= date('d M', strtotime($tp['follow_up_date'])) ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
                
                <?php if(empty($top_pending)): ?>
                <div style="text-align: center; padding: 2rem; color: var(--text-muted); font-size: 0.85rem; border: 2px dashed #f1f5f9; border-radius: 12px; height: 100%; display: flex; flex-direction: column; justify-content: center;">
                    <i class="fas fa-check-double" style="font-size: 1.5rem; color: var(--success); display: block; margin-bottom: 0.5rem; opacity: 0.5;"></i>
                    Pipeline is clear!
                </div>
                <?php endif; ?>
            </div>

            <a href="<?= base_url('followups') ?>" class="btn btn-primary" style="display: block; text-align: center; text-decoration: none; margin-top: auto;">View All Tasks</a>
        </div>
    </div>
</div>

<!-- 📊 REVENUE AUDIT PANEL (Transparent Math) -->
<div class="card" style="margin-top: 1.5rem; background: #fafafa; border: 1.2px dashed var(--border-color); padding: 1rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <div>
            <h4 style="font-weight: 800; color: #1e1b4b; margin-bottom: 2px; font-size: 0.95rem;">Revenue Outcome Calculation</h4>
            <p style="font-size: 0.75rem; color: #64748b;">Source data points for audit period</p>
        </div>
        <div style="text-align: right;">
            <div style="font-size: 0.65rem; font-weight: 700; color: #6366f1; text-transform: uppercase; letter-spacing: 0.5px;">Outcome Revenue</div>
            <div style="font-size: 1.25rem; font-weight: 900; color: #1e1b4b;">₹<?= number_format($total_revenue, 2) ?></div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(<?= $revenue_breakdown['others'] > 0 ? 4 : 3 ?>, 1fr); gap: 0.75rem;">
        <div style="padding: 0.75rem; background: #ffffff; border-radius: 10px; border: 1px solid #e2e8f0;">
            <div style="font-size: 0.6rem; font-weight: 800; color: #10b981; text-transform: uppercase; margin-bottom: 4px;">(+) Cash</div>
            <div style="font-size: 0.95rem; font-weight: 700;">₹<?= number_format($revenue_breakdown['cash'], 2) ?></div>
            <div style="font-size: 0.65rem; color: #64748b; margin-top: 2px;">Direct cash flow</div>
        </div>
        <div style="padding: 0.75rem; background: #ffffff; border-radius: 10px; border: 1px solid #e2e8f0;">
            <div style="font-size: 0.6rem; font-weight: 800; color: #6366f1; text-transform: uppercase; margin-bottom: 4px;">(+) Credit</div>
            <div style="font-size: 0.95rem; font-weight: 700;">₹<?= number_format($revenue_breakdown['credit'], 2) ?></div>
            <div style="font-size: 0.65rem; color: #64748b; margin-top: 2px;">Invoiced as Udhaar</div>
        </div>
        <?php if ($revenue_breakdown['others'] > 0): ?>
        <div style="padding: 0.75rem; background: #ffffff; border-radius: 10px; border: 1px solid #e2e8f0;">
            <div style="font-size: 0.6rem; font-weight: 800; color: #8b5cf6; text-transform: uppercase; margin-bottom: 4px;">(+) Others</div>
            <div style="font-size: 0.95rem; font-weight: 700;">₹<?= number_format($revenue_breakdown['others'], 2) ?></div>
            <div style="font-size: 0.65rem; color: #64748b; margin-top: 2px;">Online/Cheque/Other</div>
        </div>
        <?php endif; ?>
        <div style="padding: 0.75rem; background: #fef2f2; border-radius: 10px; border: 1px solid #fee2e2;">
            <div style="font-size: 0.6rem; font-weight: 800; color: #ef4444; text-transform: uppercase; margin-bottom: 4px;">(x) Excluded</div>
            <div style="font-size: 0.95rem; font-weight: 700; color: #b91c1c;">₹<?= number_format($revenue_breakdown['excluded'], 2) ?></div>
            <div style="font-size: 0.65rem; color: #991b1b; margin-top: 2px;">Cancelled invoices</div>
        </div>
    </div>
    
</div>

<!-- 🧾 D. TABLE SECTION -->
<div class="card" style="margin-top: 1.5rem;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h4 style="font-weight: 700;">Recent Sales Log</h4>
        <a href="<?= base_url('sales') ?>" style="color: var(--primary); text-decoration: none; font-size: 0.85rem; font-weight: 600;">Full Audit Trail</a>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Customer Name</th>
                    <th>Invoice No</th>
                    <th>Revenue</th>
                    <th>Date</th>
                    <th>Payment Mode</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recent_sales as $rs): ?>
                <tr>
                    <td><div style="font-weight: 600;"><?= $rs['customer_name'] ?? 'Walk-in Customer' ?></div></td>
                    <td><?= $rs['invoice_no'] ?></td>
                    <td><div style="font-weight: 700;">₹<?= number_format($rs['total_amount'], 2) ?></div></td>
                    <td><?= date('d M, Y', strtotime($rs['created_at'])) ?></td>
                    <td>
                        <span class="badge" style="background:<?= $rs['payment_type'] == 'cash' ? '#dcfce7; color: #166534;' : '#fef3c7; color: #92400e;' ?> font-weight: 700; text-transform: uppercase;">
                            <?= $rs['payment_type'] ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($recent_sales)): ?>
                    <tr><td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">No recent sales transactions.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<style>
    @keyframes pulse-live {
        0%,100% { transform: scale(1); opacity: 1; }
        50%      { transform: scale(1.6); opacity: 0.5; }
    }
</style>
<?= $this->section('scripts') ?>
<!-- Load amCharts 5 -->
<script src="https://cdn.amcharts.com/lib/5/index.js"></script>
<script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
<script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
<script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>

<script>
    // ── Chart Custom Styles ──────────────────────────
    if (!document.getElementById('pulse-dot-style')) {
        var pds = document.createElement('style');
        pds.id = 'pulse-dot-style';
        pds.textContent = `
            /* Glassmorphism tooltip override */
            .am5-tooltip-html { pointer-events: none !important; }
            .rev-tooltip-wrap {
                font-family: 'Inter', 'Outfit', system-ui, sans-serif;
                padding: 0;
                border-radius: 20px;
                overflow: hidden;
                min-width: 220px;
                backdrop-filter: blur(18px);
                -webkit-backdrop-filter: blur(18px);
                box-shadow: 0 20px 60px rgba(99,102,241,0.35), 0 0 0 1px rgba(255,255,255,0.08) inset;
                background: linear-gradient(145deg, rgba(30,27,75,0.96) 0%, rgba(49,46,129,0.94) 60%, rgba(79,70,229,0.92) 100%);
                animation: tooltipPop 0.18s cubic-bezier(.34,1.56,.64,1) both;
            }
            @keyframes tooltipPop {
                from { transform: scale(0.88) translateY(6px); opacity: 0; }
                to   { transform: scale(1) translateY(0); opacity: 1; }
            }
            .rev-tt-header {
                padding: 14px 18px 10px;
                border-bottom: 1px solid rgba(255,255,255,0.08);
                display: flex; align-items: center; gap: 10px;
            }
            .rev-tt-icon {
                width: 32px; height: 32px; border-radius: 10px;
                background: rgba(99,102,241,0.3);
                display: flex; align-items: center; justify-content: center;
                flex-shrink: 0;
            }
            .rev-tt-icon svg { width:16px; height:16px; fill:none; stroke:#a5b4fc; stroke-width:2.2; stroke-linecap:round; }
            .rev-tt-label { font-size: 0.72rem; font-weight:700; letter-spacing:0.8px; color:rgba(165,180,252,0.8); text-transform:uppercase; }
            .rev-tt-date  { font-size: 0.82rem; font-weight:600; color:rgba(255,255,255,0.65); margin-top:1px; }
            .rev-tt-body  { padding: 12px 18px 16px; }
            .rev-tt-amount {
                font-size: 1.85rem; font-weight: 900; color: #fff;
                letter-spacing: -1px; line-height:1;
                display:flex; align-items:baseline; gap:4px;
            }
            .rev-tt-amount span.sym { font-size:1.1rem; font-weight:700; color:#a5b4fc; }
            .rev-tt-stats {
                margin-top: 12px;
                display: grid; grid-template-columns: 1fr 1fr;
                gap: 8px;
            }
            .rev-tt-stat {
                background: rgba(255,255,255,0.05);
                border: 1px solid rgba(255,255,255,0.06);
                border-radius: 10px;
                padding: 8px 10px;
            }
            .rev-tt-stat .s-label { font-size: 0.62rem; font-weight:700; letter-spacing:0.5px; color:rgba(165,180,252,0.6); text-transform:uppercase; margin-bottom:3px; }
            .rev-tt-stat .s-val   { font-size: 0.88rem; font-weight:800; color:#e0e7ff; }
            .rev-tt-stat.up   .s-val { color: #34d399; }
            .rev-tt-stat.down .s-val { color: #f87171; }
            .rev-tt-footer {
                padding: 9px 18px;
                background: rgba(0,0,0,0.18);
                border-top: 1px solid rgba(255,255,255,0.05);
                font-size: 0.68rem; color:rgba(165,180,252,0.5);
                display:flex; align-items:center; gap:6px;
            }
            .rev-tt-footer::before {
                content:''; display:inline-block; width:6px; height:6px;
                border-radius:50%; background:#6366f1;
                animation: pulse-dot 1.5s infinite;
            }

            /* Product Tooltip Modern Styling */
            .prod-tt-wrap {
                font-family: 'Inter', sans-serif;
                padding: 16px;
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(12px);
                border-radius: 16px;
                box-shadow: 0 20px 40px -10px rgba(0,0,0,0.15), 0 0 0 1px rgba(0,0,0,0.05);
                border: 1px solid rgba(255, 255, 255, 1);
                min-width: 180px;
                pointer-events: none;
            }
            .prod-tt-header {
                display: flex;
                align-items: flex-start;
                gap: 10px;
                margin-bottom: 12px;
            }
            .prod-tt-color {
                width: 10px;
                height: 10px;
                border-radius: 3px;
                margin-top: 4px;
                flex-shrink: 0;
            }
            .prod-tt-name {
                font-weight: 800;
                font-size: 0.9rem;
                color: #0f172a;
                line-height: 1.3;
                white-space: normal;
                word-break: break-word;
            }
            .prod-tt-stat {
                padding-top: 10px;
                border-top: 1px solid #f1f5f9;
                display: flex;
                flex-direction: column;
                gap: 2px;
            }
            .prod-tt-label {
                font-size: 0.6rem;
                color: #94a3b8;
                text-transform: uppercase;
                letter-spacing: 0.8px;
                font-weight: 700;
            }
            .prod-tt-value {
                font-size: 1.2rem;
                font-weight: 900;
                color: #1e293b;
                display: flex;
                align-items: baseline;
                gap: 4px;
            }
            .prod-tt-value span { font-size: 0.75rem; color: #64748b; font-weight: 600; }
        `;
        document.head.appendChild(pds);
    }

    am5.ready(function() {
        // Apply Global Theme
        var rootSales = am5.Root.new("chartdiv_sales");
        var rootProducts = am5.Root.new("chartdiv_products");

        // Remove amCharts logo/watermark
        rootSales._logo.dispose();
        rootProducts._logo.dispose();
        
        rootSales.setThemes([am5themes_Animated.new(rootSales)]);
        rootProducts.setThemes([am5themes_Animated.new(rootProducts)]);

        // ============================================
        // 1. REVENUE TREND CHART — Ultra Modern
        // ============================================
        var chartSales = rootSales.container.children.push(am5xy.XYChart.new(rootSales, {
            panX: false, 
            panY: false, 
            wheelX: "none", 
            wheelY: "none",
            paddingLeft: 0,
            paddingRight: 0
        }));
        
        // ── X Axis ──────────────────────────────────────────────────────
        var xRenderer = am5xy.AxisRendererX.new(rootSales, { 
            minGridDistance: 40,
            strokeOpacity: 0
        });
        xRenderer.grid.template.setAll({ strokeOpacity: 0 });

        var xAxis = chartSales.xAxes.push(am5xy.CategoryAxis.new(rootSales, {
            categoryField: "date",
            renderer: xRenderer
        }));
        xAxis.get("renderer").labels.template.setAll({
            fontSize: 11, fontWeight: "600",
            fill: am5.color(0x94a3b8),
            paddingTop: 8
        });

        // ── Y Axis ──────────────────────────────────────────────────────
        var yRenderer = am5xy.AxisRendererY.new(rootSales, { strokeOpacity: 0 });
        yRenderer.grid.template.setAll({
            stroke: am5.color(0x8b5cf6),
            strokeOpacity: 0.05,
            strokeDasharray: [4, 4]
        });

        var yAxis = chartSales.yAxes.push(am5xy.ValueAxis.new(rootSales, {
            min: 0,
            renderer: yRenderer,
            extraMax: 0.15
        }));
        yAxis.get("renderer").labels.template.setAll({
            fontSize: 11, fontWeight: "600",
            fill: am5.color(0x94a3b8)
        });

        // ── Super-Lite Violet Area Gradient Fill (Digital Glass) ──────
        var fillGradient = am5.LinearGradient.new(rootSales, {
            stops: [
                { color: am5.color(0x8b5cf6), opacity: 0.15 },
                { color: am5.color(0xa78bfa), opacity: 0.08 },
                { color: am5.color(0x8b5cf6), opacity: 0.01 },
                { color: am5.color(0xffffff), opacity: 0.0 }
            ],
            rotation: 90
        });

        // ── Line Series ─────────────────────────────────────────────────
        // Pre-build tooltip with native amCharts labelHTML
        var nativeTooltip = am5.Tooltip.new(rootSales, {
            pointerOrientation: "horizontal",
            labelHTML: `
                <div style="
                    font-family:'Inter',system-ui,sans-serif;
                    background:linear-gradient(145deg,rgba(22,18,70,0.97) 0%,rgba(49,46,129,0.96) 60%,rgba(139,92,246,0.94) 100%);
                    border-radius:12px;
                    overflow:hidden;
                    min-width:155px;
                    box-shadow:0 10px 30px rgba(139,92,246,0.4),0 0 0 1px rgba(255,255,255,0.07) inset;
                ">
                    <div style="padding:8px 12px 7px;border-bottom:1px solid rgba(255,255,255,0.08);display:flex;align-items:center;gap:7px;">
                        <div style="width:22px;height:22px;border-radius:6px;background:rgba(139,92,246,0.3);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#a5b4fc" stroke-width="2.5" stroke-linecap="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
                        </div>
                        <div>
                            <div style="font-size:0.58rem;font-weight:800;letter-spacing:0.7px;color:rgba(165,180,252,0.8);text-transform:uppercase;">Revenue</div>
                            <div style="font-size:0.68rem;font-weight:600;color:rgba(255,255,255,0.5);margin-top:1px;">{categoryX}</div>
                        </div>
                    </div>
                    <div style="padding:9px 12px 10px;">
                        <div style="font-size:1.25rem;font-weight:900;color:#fff;letter-spacing:-1px;line-height:1;display:flex;align-items:baseline;gap:3px;">
                            <span style="font-size:0.8rem;font-weight:700;color:#a5b4fc;">&#8377;</span>{valueY.formatNumber('#,##0')}
                        </div>
                        <div style="margin-top:2px;font-size:0.62rem;color:rgba(165,180,252,0.45);font-weight:500;">for this day</div>
                    </div>
                </div>
            `
        });
        nativeTooltip.get("background").setAll({
            fill: am5.color(0x000000),
            fillOpacity: 0,
            stroke: am5.color(0x000000),
            strokeOpacity: 0,
            shadowBlur: 0
        });

        var seriesSales = chartSales.series.push(am5xy.SmoothedXLineSeries.new(rootSales, {
            name: "Revenue",
            xAxis: xAxis,
            yAxis: yAxis,
            valueYField: "value",
            categoryXField: "date",
            tooltip: nativeTooltip,
            tooltipY: am5.percent(0),
            tooltipX: am5.percent(50)
        }));

        seriesSales.strokes.template.setAll({
            strokeWidth: 4,
            stroke: am5.color(0x8b5cf6),
            shadowColor: am5.color(0x8b5cf6),
            shadowBlur: 20,
            shadowOpacity: 0.45,
            shadowOffsetY: 10
        });

        seriesSales.fills.template.setAll({
            fillOpacity: 1,
            fill: fillGradient,
            visible: true
        });

        // ── Animated Bullet points ──────────────────────────────────────
        seriesSales.bullets.push(function() {
            var outerRing = am5.Circle.new(rootSales, {
                radius: 0,
                fill: am5.color(0x8b5cf6),
                fillOpacity: 0.2
            });
            var innerDot = am5.Circle.new(rootSales, {
                radius: 6,
                fill: am5.color(0xffffff),
                stroke: am5.color(0x8b5cf6),
                strokeWidth: 3,
                shadowColor: am5.color(0x8b5cf6),
                shadowOpacity: 0.7,
                shadowBlur: 8
            });
            var container = am5.Container.new(rootSales, {});
            container.children.push(outerRing);
            container.children.push(innerDot);

            container.events.on("pointerover", function() {
                innerDot.animate({ key:"radius", to:8, duration:220, easing:am5.ease.out(am5.ease.cubic) });
                outerRing.animate({ key:"radius", to:16, duration:300, easing:am5.ease.out(am5.ease.cubic) });
                outerRing.animate({ key:"fillOpacity", to:0.25, duration:300 });
                innerDot.set("fill", am5.color(0x8b5cf6));
                innerDot.set("stroke", am5.color(0xffffff));
            });
            container.events.on("pointerout", function() {
                innerDot.animate({ key:"radius", to:6, duration:220, easing:am5.ease.out(am5.ease.cubic) });
                outerRing.animate({ key:"radius", to:0, duration:250 });
                innerDot.set("fill", am5.color(0xffffff));
                innerDot.set("stroke", am5.color(0x8b5cf6));
            });

            return am5.Bullet.new(rootSales, { sprite: container });
        });

        // ── Digital Cursor ──────────────────────────────────────────────
        var cursor = am5xy.XYCursor.new(rootSales, { behavior: "none" });
        cursor.lineY.setAll({ visible: false });
        cursor.lineX.setAll({
            stroke: am5.color(0x8b5cf6),
            strokeWidth: 2,
            strokeOpacity: 0.4,
            strokeDasharray: [4, 4]
        });
        chartSales.set("cursor", cursor);

        // ── Data ────────────────────────────────────────────────────────
        var rawLabels = <?= json_encode($chart_labels ?? []) ?>;
        var rawValues = <?= json_encode($chart_values ?? []) ?>;

        if (rawLabels.length === 0) {
            rawLabels = ["No Data"]; rawValues = [0];
        }

        var salesData = rawLabels.map(function(lbl, i) {
            return { date: lbl, value: parseFloat(rawValues[i]) || 0 };
        });

        xAxis.data.setAll(salesData);
        seriesSales.data.setAll(salesData);

        seriesSales.appear(1200, 100);
        chartSales.appear(1000, 100);

        // ============================================
        // 2. TOP PRODUCTS CHART (Stable Visual)
        // ============================================
        var chartProducts = rootProducts.container.children.push(am5percent.PieChart.new(rootProducts, {
            layout: rootProducts.verticalLayout,
            paddingTop: 0,
            paddingBottom: 0
        }));

        var seriesProducts = chartProducts.series.push(am5percent.PieSeries.new(rootProducts, {
            valueField: "qty",
            categoryField: "product",
            alignLabels: false,
            innerRadius: am5.percent(70)
        }));

        // Styling
        seriesProducts.slices.template.setAll({
            cornerRadius: 10,
            strokeOpacity: 0,
            templateField: "settings"
        });

        // Hover Effect
        seriesProducts.slices.template.states.create("hover", {
            scale: 1.02,
            shiftRadius: 5
        });

        seriesProducts.labels.template.setAll({ forceHidden: true });
        seriesProducts.ticks.template.setAll({ forceHidden: true });

        // Tooltip
        var prodTooltip = am5.Tooltip.new(rootProducts, {
            getFillFromSprite: false,
            autoTextColor: false,
            pointerOrientation: "vertical",
            dy: -10,
            labelHTML: `
                <div class="prod-tt-wrap">
                    <div class="prod-tt-header">
                        <div class="prod-tt-color" style="background:{fill};"></div>
                        <div class="prod-tt-name">{category}</div>
                    </div>
                    <div class="prod-tt-stat">
                        <div class="prod-tt-label">Performance</div>
                        <div class="prod-tt-value">{value} <span>units</span></div>
                        <div style="font-size:0.7rem; color:#10b981; font-weight:800; margin-top:4px;">
                            {valuePercentTotal.formatNumber('#.0')}% Market Share
                        </div>
                    </div>
                </div>
            `
        });
        prodTooltip.get("background").setAll({ fillOpacity: 0, strokeOpacity: 0 });
        seriesProducts.set("tooltip", prodTooltip);

        // Center Labels (Native amCharts for Stability)
        var centerContainer = chartProducts.seriesContainer.children.push(am5.Container.new(rootProducts, {
            centerX: am5.p50,
            centerY: am5.p50,
            layout: rootProducts.verticalLayout
        }));

        var centerHeader = centerContainer.children.push(am5.Label.new(rootProducts, {
            text: "TOP PRODUCT",
            fontSize: 10,
            fontWeight: "800",
            fill: am5.color(0x94a3b8),
            centerX: am5.p50,
            paddingBottom: 5
        }));

        var centerProduct = centerContainer.children.push(am5.Label.new(rootProducts, {
            text: "...",
            fontSize: 16,
            fontWeight: "900",
            fill: am5.color(0x0f172a),
            centerX: am5.p50,
            textAlign: "center",
            maxWidth: 140,
            oversizedBehavior: "wrap"
        }));

        // Legend
        var legend = chartProducts.children.push(am5.Legend.new(rootProducts, {
            centerX: am5.p50,
            x: am5.p50,
            marginTop: 15
        }));
        legend.labels.template.setAll({ fontSize: 11, fontWeight: "600", fill: am5.color(0x64748b) });
        legend.valueLabels.template.setAll({ forceHidden: true });

        // Colors
        seriesProducts.get("colors").set("colors", [
            am5.color(0x6366f1), am5.color(0x10b981), am5.color(0x3b82f6), 
            am5.color(0xf59e0b), am5.color(0x8b5cf6)
        ]);

        // Data processing
        var topProductsRaw = <?= json_encode($top_products ?? []) ?>;
        var pData = topProductsRaw.map(p => ({ 
            product: p.name || "Unknown", 
            qty: parseInt(p.total_qty) || 0 
        }));
        
        if (pData.length === 0) pData = [{ product: "No Data", qty: 1 }];

        seriesProducts.data.setAll(pData);
        legend.data.setAll(seriesProducts.dataItems);

        // Initial Center Value
        centerProduct.set("text", pData[0].product);

        // Dynamic Center Updates
        seriesProducts.slices.template.events.on("pointerover", function(ev) {
            centerProduct.set("text", ev.target.dataItem.get("category"));
        });

        seriesProducts.appear(1000, 100);
        chartProducts.appear(1000, 100);

        // ── Count-Up Animation ──────────────────────────
        document.querySelectorAll('.count-up').forEach(el => {
            const finalValue = parseFloat(el.getAttribute('data-value'));
            const isCurrency = el.textContent.includes('₹');
            const duration = 1500;
            const steps = 60;
            const increment = finalValue / steps;
            let current = 0;
            let step = 0;

            const timer = setInterval(() => {
                step++;
                current += increment;
                if (step >= steps) {
                    current = finalValue;
                    clearInterval(timer);
                }
                
                if (isCurrency) {
                    el.textContent = '₹' + current.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                } else {
                    el.textContent = Math.floor(current).toLocaleString();
                }
            }, duration / steps);
        });
    });
</script>
<?= $this->endSection() ?>
