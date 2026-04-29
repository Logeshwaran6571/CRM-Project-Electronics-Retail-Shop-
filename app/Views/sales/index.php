<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
            <h3 style="font-weight: 800; letter-spacing: -0.5px; margin-bottom: 5px;">Sales &amp; Billing Ledger</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">Track all generated invoices and transaction statuses.</p>
        </div>
        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button class="btn btn-success" onclick="downloadSalesExcel()"><i class="fas fa-file-excel"></i> Download Excel Ledger</button>
            <a href="<?= base_url('sales/create') ?>" class="btn btn-primary" style="text-decoration: none;"><i class="fas fa-plus"></i> New Sale / Billing</a>
        </div>
    </div>

    <div class="table-container">
        <table class="acc-table">
            <thead>
                <tr>
                    <th style="width:40px;"></th>
                    <th><i class="fas fa-file-invoice" style="margin-right: 5px; color: var(--primary);"></i> Invoice No</th>
                    <th><i class="fas fa-user-astronaut" style="margin-right: 5px; color: var(--primary);"></i> Lead</th>
                    <th><i class="fas fa-sack-dollar" style="margin-right: 5px; color: var(--primary);"></i> Grand Total</th>
                    <th><i class="fas fa-rotate" style="margin-right: 5px; color: var(--primary);"></i> Status</th>
                    <th><i class="fas fa-calendar-day" style="margin-right: 5px; color: var(--primary);"></i> Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($sales as $sale): ?>
                <!-- Summary Row -->
                <tr class="acc-row">
                    <td style="text-align:center;"><i class="fas fa-chevron-down acc-chevron"></i></td>
                    <td>
                        <div style="font-weight:700; color:var(--primary);"><?= $sale['invoice_no'] ?></div>
                    </td>
                    <td>
                        <div style="font-weight:700; color:var(--text-main);"><?= $sale['customer_name'] ?? 'Walk-in Customer' ?></div>
                        <div style="font-size:0.75rem; color:var(--text-muted);">Lead #<?= $sale['lead_id'] ?></div>
                    </td>
                    <td>
                        <div style="font-weight:700;">₹<?= number_format($sale['total_amount'], 2) ?></div>
                    </td>
                    <td>
                        <span class="badge" style="background:<?= $sale['status'] == 'completed' ? '#dcfce7; color:#166534;' : '#fef3c7; color:#92400e;' ?> font-weight:700;">
                            <?= strtoupper($sale['status']) ?>
                        </span>
                    </td>
                    <td style="color:var(--text-muted); font-size:0.85rem; white-space:nowrap;">
                        <?= date('d M, Y', strtotime($sale['created_at'])) ?>
                    </td>
                </tr>
                <!-- Detail Row -->
                <tr class="acc-detail-row">
                    <td colspan="6">
                        <div class="acc-detail-body">
                            <div class="acc-detail-grid">
                                <div class="acc-detail-item">
                                    <label>Customer Phone</label>
                                    <span><?= $sale['phone'] ?? 'N/A' ?></span>
                                </div>
                                <div class="acc-detail-item">
                                    <label>Region / State</label>
                                    <span><?= $sale['customer_state'] ?? 'Local' ?></span>
                                </div>
                                <div class="acc-detail-item">
                                    <label>Tax Components</label>
                                    <span style="font-size: 0.8rem; color: var(--text-muted);">
                                        C: ₹<?= number_format($sale['cgst'], 2) ?> | 
                                        S: ₹<?= number_format($sale['sgst'], 2) ?> | 
                                        I: ₹<?= number_format($sale['igst'], 2) ?>
                                    </span>
                                </div>
                                <div class="acc-detail-item">
                                    <label>Total GST</label>
                                    <span style="font-weight:700; color:var(--secondary);">₹<?= number_format($sale['total_tax'], 2) ?></span>
                                </div>
                                <div class="acc-detail-item">
                                    <label>Payment Mode</label>
                                    <span class="badge" style="background:<?= $sale['payment_type'] == 'cash' ? '#dcfce7; color: #166534;' : '#fef3c7; color: #92400e;' ?> font-weight: 700; text-transform: uppercase;">
                                        <?= $sale['payment_type'] ?>
                                    </span>
                                </div>
                                <div class="acc-detail-item">
                                    <label>Filing Status</label>
                                    <span style="color: var(--success);"><i class="fas fa-check-circle"></i> GST Invoice Generated</span>
                                </div>
                            </div>
                            <div class="acc-detail-actions">
                                <a href="<?= base_url('sales/invoice/'.$sale['id']) ?>" target="_blank" class="btn-action-edit" style="background:rgba(99,102,241,0.1); color:var(--primary); border:1px solid rgba(99,102,241,0.2);">
                                    <i class="fas fa-file-invoice"></i> View Invoice
                                </a>
                                <a href="<?= base_url('sales/delete/'.$sale['id']) ?>" class="btn-action-delete confirm-action" data-message="CRITICAL: This will permanently delete this sale, all linked invoice records, and any outstanding credit balance. Continue?">
                                    <i class="fas fa-trash"></i> Delete Sale
                                </a>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function downloadSalesExcel() {
    const table = document.querySelector('.acc-table');
    const date = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    const wb = XLSX.utils.book_new();
    const rows = [];
    const headers = ["Invoice No", "Customer", "Grand Total", "Status", "Date"];
    rows.push(headers);

    table.querySelectorAll('tbody tr.acc-row').forEach(tr => {
        const rowData = [];
        const tds = tr.querySelectorAll('td');
        
        // 1. Invoice
        rowData.push(tds[1].innerText.trim());
        
        // 2. Customer
        const customerText = tds[2].querySelector('div:first-child').innerText.trim();
        rowData.push(customerText);
        
        // 3. Grand Total
        let total = tds[3].innerText.trim().replace('₹', '').replace(/,/g, '');
        rowData.push(parseFloat(total));
        
        // 4. Status
        rowData.push(tds[4].innerText.trim());
        
        // 5. Date
        rowData.push(tds[5].innerText.trim());
        
        rows.push(rowData);
    });

    const ws = XLSX.utils.aoa_to_sheet(rows);
    XLSX.utils.book_append_sheet(wb, ws, "Sales_Ledger");
    XLSX.writeFile(wb, `Sales_Ledger_${date.replace(/ /g, '_')}.xlsx`);
}

$(document).ready(function() {
    $('.acc-row').click(function() {
        $(this).toggleClass('active');
        $(this).next('.acc-detail-row').toggle();
    });
});
</script>
<?= $this->endSection() ?>
