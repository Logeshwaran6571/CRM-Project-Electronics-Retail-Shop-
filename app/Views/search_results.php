<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div style="max-width: 1000px; margin: 0 auto;">
    <h3 style="margin-bottom: 2rem;">Search Results for "<?= esc($query) ?>"</h3>

    <!-- Leads Results -->
    <div class="card" style="margin-bottom: 2rem; padding: 2rem;">
        <h4 style="margin-bottom: 1.5rem; color: var(--primary);"><i class="fas fa-user-tag"></i> Matching Leads (<?= count($leads) ?>)</h4>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Phone</th>
                        <th>Assigned To</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($leads as $lead): ?>
                    <tr>
                        <td><strong><?= $lead['customer_name'] ?></strong></td>
                        <td><?= $lead['phone'] ?></td>
                        <td><?= $lead['staff_name'] ?? 'Unassigned' ?></td>
                        <td>
                            <a href="<?= base_url('leads/edit/'.$lead['id']) ?>" style="color: var(--primary);"><i class="fas fa-pen"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($leads)): ?>
                        <tr><td colspan="4" style="text-align: center; color: var(--text-muted);">No matching leads found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sales Results -->
    <div class="card" style="padding: 2rem;">
        <h4 style="margin-bottom: 1.5rem; color: var(--success);"><i class="fas fa-shopping-cart"></i> Matching Invoices (<?= count($sales) ?>)</h4>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Invoice No</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($sales as $sale): ?>
                    <tr>
                        <td style="font-weight: 700;"><?= $sale['invoice_no'] ?></td>
                        <td><?= $sale['customer_name'] ?? 'Walk-in' ?></td>
                        <td>₹<?= number_format($sale['total_amount'], 2) ?></td>
                        <td>
                            <a href="<?= base_url('sales/invoice/'.$sale['id']) ?>" style="color: var(--primary);"><i class="fas fa-eye"></i> View</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($sales)): ?>
                        <tr><td colspan="4" style="text-align: center; color: var(--text-muted);">No matching invoices found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
