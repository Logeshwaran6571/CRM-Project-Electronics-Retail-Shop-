<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- SaaS KPI Grid -->
<div class="kpi-grid">
    <a href="<?= base_url('leads') ?>" class="kpi-link" aria-label="Open leads">
    <div class="card kpi-card" style="background-image: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), url('<?= base_url('images/dashboard/revenue.png') ?>') !important; background-size: cover !important; background-position: center !important; border-left: 5px solid #6366f1 !important; border-radius: 18px;">
        <div>
            <p class="kpi-title" style="color: #4f46e5; font-weight: 800; letter-spacing: 0.5px;">My Assigned Leads</p>
            <h3 class="kpi-value count-up" data-value="<?= $total_leads ?>" style="color: #1e1b4b;"><?= $total_leads ?></h3>
            <p class="kpi-trend up"><i class="fas fa-check-circle"></i> Pipeline monitoring</p>
        </div>
        <div class="kpi-icon" style="background: #ffffff; color: var(--primary); border: 2px solid rgba(99, 102, 241, 0.15); box-shadow: 0 8px 16px rgba(99, 102, 241, 0.1);">
            <i class="fas fa-address-book"></i>
        </div>
    </div>
    </a>

    <a href="<?= base_url('sales') ?>" class="kpi-link" aria-label="Open sales">
    <div class="card kpi-card" style="background-image: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), url('<?= base_url('images/dashboard/conversion.png') ?>') !important; background-size: cover !important; background-position: center !important; border-left: 5px solid #10b981 !important; border-radius: 18px;">
        <div>
            <p class="kpi-title" style="color: #059669; font-weight: 800; letter-spacing: 0.5px;">My Sales Revenue</p>
            <h3 class="kpi-value count-up" data-value="<?= $total_revenue ?>" style="font-size: 1.6rem; color: #064e3b;">₹<?= number_format($total_revenue, 2) ?></h3>
            <p class="kpi-trend up"><i class="fas fa-chart-line"></i> This month</p>
        </div>
        <div class="kpi-icon" style="background: #ffffff; color: var(--success); border: 2px solid rgba(16, 185, 129, 0.15); box-shadow: 0 8px 16px rgba(16, 185, 129, 0.1);">
            <i class="fas fa-sack-dollar"></i>
        </div>
    </div>
    </a>

    <a href="<?= base_url('followups') ?>" class="kpi-link" aria-label="Open follow-ups">
    <div class="card kpi-card" style="background-image: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), url('<?= base_url('images/dashboard/actions.png') ?>') !important; background-size: cover !important; background-position: center !important; border-left: 5px solid #f43f5e !important; border-radius: 18px;">
        <div>
            <p class="kpi-title" style="color: #e11d48; font-weight: 800; letter-spacing: 0.5px;">Pending Tasks</p>
            <h3 class="kpi-value count-up" data-value="<?= $pending_followups ?>" style="color: #881337;"><?= $pending_followups ?></h3>
            <p class="kpi-trend <?= $pending_followups > 0 ? 'down' : 'up' ?>">
                <i class="fas fa-clock"></i> Action required
            </p>
        </div>
        <div class="kpi-icon" style="background: #ffffff; color: #f43f5e; border: 2px solid rgba(244, 63, 94, 0.15); box-shadow: 0 8px 16px rgba(244, 63, 94, 0.1);">
            <i class="fas fa-triangle-exclamation"></i>
        </div>
    </div>
    </a>

    <a href="<?= base_url('inventory') ?>" class="kpi-link" aria-label="Open inventory health">
    <div class="card kpi-card" style="background-image: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), url('<?= base_url('images/dashboard/'.($low_stock_count > 0 ? 'stock.png' : 'conversion.png')) ?>') !important; background-size: cover !important; background-position: center !important; border-left: 5px solid <?= $low_stock_count > 0 ? '#f59e0b' : '#10b981' ?> !important; border-radius: 18px;">
        <div>
            <p class="kpi-title" style="color: <?= $low_stock_count > 0 ? '#d97706' : '#059669' ?>; font-weight: 800; letter-spacing: 0.5px;">Stock Health</p>
            <h3 class="kpi-value count-up" data-value="<?= $low_stock_count ?>" style="color: <?= $low_stock_count > 0 ? '#78350f' : '#064e3b' ?>;">
                <?= $low_stock_count > 0 ? $low_stock_count : 'Healthy' ?>
            </h3>
            <p class="kpi-trend <?= $low_stock_count > 0 ? 'down' : 'up' ?>">
                <i class="fas <?= $low_stock_count > 0 ? 'fa-triangle-exclamation' : 'fa-check-circle' ?>"></i> 
                <?= $low_stock_count > 0 ? 'Items low in shop' : 'Inventory is full' ?>
            </p>
        </div>
        <div class="kpi-icon" style="background: #ffffff; color: <?= $low_stock_count > 0 ? '#f59e0b' : 'var(--success)' ?>; border: 2px solid <?= $low_stock_count > 0 ? 'rgba(245, 158, 11, 0.15)' : 'rgba(16, 185, 129, 0.15)' ?>; box-shadow: 0 8px 16px rgba(0,0,0,0.05);">
            <i class="fas fa-boxes-stacked"></i>
        </div>
    </div>
    </a>
</div>

<!-- My Daily Tasks Panel -->
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h4 style="font-weight: 700;">Today's Follow-up Schedule</h4>
        <a href="<?= base_url('followups') ?>" class="btn btn-primary btn-sm">Manage All</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Required Notes</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($today_followups as $tf): ?>
                <tr>
                    <td><div style="font-weight: 700; color: var(--text-main);"><?= $tf['customer_name'] ?></div></td>
                    <td><span style="font-size: 0.85rem; color: var(--text-muted);"><?= $tf['notes'] ?></span></td>
                    <td><span class="badge" style="background: rgba(245, 158, 11, 0.1); color: var(--warning);">Pending Today</span></td>
                    <td>
                        <a href="<?= base_url('followups/complete/'.$tf['id']) ?>" class="btn btn-primary btn-sm" style="padding: 4px 10px; font-size: 0.75rem;">Mark Done</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if(empty($today_followups)): ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                        <i class="fas fa-mug-hot" style="font-size: 2rem; display: block; margin-bottom: 1rem; opacity: 0.3;"></i>
                        No pending follow-ups for today. Great job!
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div style="margin-top: 1.5rem;">
    <!-- My Recent Sales -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h4 style="font-weight: 700;">My Recent Sales</h4>
            <a href="<?= base_url('sales') ?>" style="color: var(--primary); text-decoration: none; font-size: 0.85rem; font-weight: 600;">Full List</a>
        </div>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Payment Mode</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($recent_sales)): ?>
                        <?php foreach($recent_sales as $rs): ?>
                        <tr>
                            <td><strong><?= $rs['customer_name'] ?></strong></td>
                            <td>₹<?= number_format($rs['total_amount'], 2) ?></td>
                            <td>
                                <span class="badge" style="background:<?= $rs['payment_type'] == 'cash' ? '#dcfce7; color: #166534;' : '#fef3c7; color: #92400e;' ?> font-weight: 700; text-transform: uppercase;">
                                    <?= $rs['payment_type'] ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" style="text-align: center; color: var(--text-muted); padding: 2rem;">No sales record.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // ── Count-Up Animation ──────────────────────────
        document.querySelectorAll('.count-up').forEach(el => {
            const valAttr = el.getAttribute('data-value');
            if (!valAttr) return;
            
            const finalValue = parseFloat(valAttr);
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
