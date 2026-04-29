<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php 
    $totalBalance = 0;
    foreach($credits as $c) {
        if($c['status'] !== 'cleared') $totalBalance += $c['balance_amount'];
    }
?>

<!-- 🔷 KPI Section -->
<div class="kpi-grid">
    <div class="card" style="background: #ffffff !important; padding: 1.5rem !important; border-radius: 16px; border-left: 5px solid var(--danger) !important; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <p class="kpi-title" style="color: var(--danger); font-weight: 800;">Total Outstanding</p>
            <h3 class="kpi-value" style="color: var(--text-main);">₹<?= number_format($totalBalance, 2) ?></h3>
            <p class="kpi-trend down"><i class="fas fa-hand-holding-usd"></i> Total Udhaar</p>
        </div>
        <div class="kpi-icon" style="background: rgba(239, 68, 68, 0.1); color: var(--danger);">
            <i class="fas fa-file-invoice-dollar"></i>
        </div>
    </div>
    
    <div class="card" style="background: #ffffff !important; padding: 1.5rem !important; border-radius: 16px; border-left: 5px solid var(--warning) !important; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <p class="kpi-title" style="color: var(--warning); font-weight: 800;">Pending Vouchers</p>
            <h3 class="kpi-value" style="color: var(--text-main);"><?= count(array_filter($credits, fn($c) => $c['status'] !== 'cleared')) ?></h3>
            <p class="kpi-trend up" style="color: var(--success);"><i class="fas fa-clock"></i> Awaiting clearance</p>
        </div>
        <div class="kpi-icon" style="background: rgba(245, 158, 11, 0.1); color: var(--warning);">
            <i class="fas fa-calendar-day"></i>
        </div>
    </div>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; gap: 1rem;">
        <h4 style="font-weight: 700; margin: 0;">Outstanding Payment Ledger</h4>
        <div style="display: flex; align-items: center; gap: 0.75rem; flex-shrink: 0;">
            <div style="position: relative;">
                <input type="text" id="ledger-search" placeholder="Search records..." class="form-control" style="padding: 0.5rem 0.75rem; font-size: 0.85rem; width: 180px;">
                <span id="ledger-search-clear" class="search-clear" style="display: none; position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #cbd5e1; font-size: 1.1rem; transition: color 0.2s;"><i class="fas fa-times"></i></span>
            </div>
            <button class="btn btn-primary btn-sm" onclick="printDebtors()"><i class="fas fa-file-pdf"></i> Download PDF Ledger</button>
            <button class="btn btn-success btn-sm" onclick="downloadExcel()"><i class="fas fa-file-excel"></i> Download Excel</button>
        </div>
    </div>

    <div class="table-container" id="debtors-table">
        <table id="ledger-table" class="datatable">
            <thead>
                <tr>
                    <th><i class="fas fa-file-invoice" style="margin-right: 5px; color: var(--primary);"></i> Invoice</th>
                    <th><i class="fas fa-user-astronaut" style="margin-right: 5px; color: var(--primary);"></i> Customer</th>
                    <th><i class="fas fa-sack-dollar" style="margin-right: 5px; color: var(--primary);"></i> Total</th>
                    <th><i class="fas fa-hand-holding-dollar" style="margin-right: 5px; color: var(--primary);"></i> Paid</th>
                    <th><i class="fas fa-hand-holding-dollar" style="margin-right: 5px; color: var(--primary);"></i> Balance</th>
                    <th><i class="fas fa-triangle-exclamation" style="margin-right: 5px; color: var(--primary);"></i> Due Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($credits as $c): ?>
                <tr>
                    <td style="font-weight: 700; color: var(--primary);"><?= $c['invoice_no'] ?></td>
                    <td style="font-weight: 600;"><?= $c['customer_name'] ?></td>
                    <td>₹<?= number_format($c['total_amount'], 2) ?></td>
                    <td style="color: var(--success); font-weight: 600;">₹<?= number_format($c['paid_amount'], 2) ?></td>
                    <td style="color: <?= $c['status'] == 'cleared' ? 'var(--success)' : 'var(--danger)' ?>; font-weight: 700;">₹<?= number_format($c['balance_amount'], 2) ?></td>
                    <td>
                        <span class="badge" style="background: <?= (strtotime($c['due_date']) < time() && $c['status'] !== 'cleared') ? 'rgba(239, 68, 68, 0.1); color: var(--danger);' : '#f1f5f9; color: var(--text-muted);' ?>">
                            <?php 
                                if (!empty($c['due_date']) && $c['due_date'] != '0000-00-00') {
                                    echo date('d M, Y', strtotime($c['due_date']));
                                } else {
                                    echo 'No Due Date';
                                }
                            ?>
                        </span>
                    </td>
                    <td>
                        <?php if($c['status'] !== 'cleared'): ?>
                            <div style="display: flex; gap: 4px;">
                                <button onclick="payCredit(<?= $c['id'] ?>, <?= $c['balance_amount'] ?>)" class="btn-action-edit" style="background: var(--primary); color: white; border: none; padding: 6px 10px;">
                                    <i class="fas fa-hand-holding-usd"></i> Settle
                                </button>
                                <a href="<?= base_url('credits/delete/'.$c['id']) ?>" class="btn-action-delete confirm-action" style="padding: 6px 10px;" data-message="Attention: Deleting this credit record will also permanently delete the linked sale and revenue. Proceed?">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        <?php else: ?>
                            <span style="background: #dcfce7; color: #166534; padding: 5px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: 700; border: 1px solid #bbf7d0;">PAID</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>

            </tbody>
        </table>
    </div>
</div>

<script>
function printDebtors() {
    const shopName = "<?= esc($shop['shop_name'] ?? 'Electronics Shop') ?>";
    const date = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });

    // Clone the raw <table> element only (not the DataTables wrapper)
    const rawTable = document.querySelector('#debtors-table table').cloneNode(true);

    // Remove the Action column (last th and last td in every row)
    rawTable.querySelectorAll('thead tr').forEach(row => { if(row.lastElementChild) row.lastElementChild.remove(); });
    rawTable.querySelectorAll('tbody tr').forEach(row => { if(row.lastElementChild) row.lastElementChild.remove(); });

    // Remove badge/button wrappers — just show plain text
    rawTable.querySelectorAll('.badge, button, a').forEach(el => {
        el.replaceWith(document.createTextNode(el.textContent.trim()));
    });

    const printWindow = window.open('', '_blank', 'width=1000,height=700');
    printWindow.document.write(`
        <html>
            <head>
                <title>Outstanding Ledger - ${date}</title>
                <style>
                    body { font-family: Arial, sans-serif; padding: 40px; color: #1e293b; }
                    .header { margin-bottom: 24px; border-bottom: 2px solid #ef4444; padding-bottom: 16px; }
                    h2 { margin: 0; color: #ef4444; font-size: 1.4rem; }
                    .meta { color: #64748b; font-size: 0.85rem; margin-top: 4px; }
                    table { width: 100%; border-collapse: collapse; margin-top: 16px; }
                    th { background: #f8fafc; text-align: left; padding: 10px 12px; border-bottom: 2px solid #e2e8f0; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.4px; color: #64748b; }
                    td { padding: 10px 12px; border-bottom: 1px solid #f1f5f9; font-size: 0.88rem; }
                    .footer { margin-top: 36px; font-size: 0.78rem; color: #94a3b8; text-align: center; }
                </style>
            </head>
            <body>
                <div class="header">
                    <h2>${shopName}</h2>
                    <div class="meta">Outstanding Payment Ledger | Generated on ${date}</div>
                </div>
                ${rawTable.outerHTML}
                <div class="footer">Generated by Electronics CRM System &bull; Confidential Business Document</div>
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 400);
}
function downloadExcel() {
    const table = document.getElementById('ledger-table');
    const shopName = "<?= esc($shop['shop_name'] ?? 'Electronics Shop') ?>";
    const date = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    
    // Create a new workbook
    const wb = XLSX.utils.book_new();
    
    // Prepare data manually to exclude "Action" column and clean text
    const rows = [];
    const headers = [];
    table.querySelectorAll('thead th').forEach((th, i) => {
        if (i < 6) headers.push(th.innerText.trim()); // Exclude Action column
    });
    rows.push(headers);

    table.querySelectorAll('tbody tr').forEach(tr => {
        const rowData = [];
        tr.querySelectorAll('td').forEach((td, i) => {
            if (i < 6) {
                // Remove ₹ and commas for numeric values if possible, or just trim
                let text = td.innerText.trim();
                // Special handling for clean numbers in Excel
                if (text.startsWith('₹')) {
                    text = text.replace('₹', '').replace(/,/g, '');
                    text = parseFloat(text);
                }
                rowData.push(text);
            }
        });
        rows.push(rowData);
    });

    const ws = XLSX.utils.aoa_to_sheet(rows);
    XLSX.utils.book_append_sheet(wb, ws, "Outstanding_Ledger");
    
    // Download
    XLSX.writeFile(wb, `Outstanding_Ledger_${date.replace(/ /g, '_')}.xlsx`);
}

function payCredit(id, balance) {
    Swal.fire({
        title: 'Enter Payment Amount',
        text: `Remaining Balance: ₹${balance.toFixed(2)}`,
        input: 'number',
        inputAttributes: {
            min: 0.01,
            max: balance,
            step: 0.01
        },
        showCancelButton: true,
        confirmButtonText: 'Record Payment',
        confirmButtonColor: '#6366f1',
        cancelButtonColor: '#94a3b8',
        didOpen: () => {
            const input = Swal.getInput();
            input.oninput = () => {
                if (parseFloat(input.value) > balance) {
                    input.value = balance;
                }
            };
        },
        preConfirm: (value) => {
            const amount = parseFloat(value);
            if (!amount || amount <= 0) {
                Swal.showValidationMessage('Please enter a valid amount greater than 0');
                return false;
            }
            if (amount > balance) {
                Swal.showValidationMessage(`Amount cannot exceed the balance of ₹${balance.toFixed(2)}`);
                return false;
            }
            return amount;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const amount = result.value;
            const form = document.createElement('form');
            form.method = 'POST';
            form.classList.add('no-confirm');
            form.action = '<?= base_url('credits/pay') ?>/' + id;
            
            const csrf = document.createElement('input');
            csrf.type = 'hidden';
            csrf.name = '<?= csrf_token() ?>';
            csrf.value = '<?= csrf_hash() ?>';
            form.appendChild(csrf);
            
            const amtInput = document.createElement('input');
            amtInput.type = 'hidden';
            amtInput.name = 'amount';
            amtInput.value = amount;
            form.appendChild(amtInput);
            
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    const ledgerTable = $('#ledger-table').DataTable();

    $('#ledger-search').on('input', function() {
        const searchValue = $(this).val();
        ledgerTable.search(searchValue).draw();
        $('#ledger-search-clear').toggle(searchValue.length > 0);
    });

    $('#ledger-search-clear').on('click', function() {
        $('#ledger-search').val('').focus();
        ledgerTable.search('').draw();
        $(this).hide();
    });

    $('#ledger-search-clear').hover(
        function() { $(this).css('color', '#64748b'); },
        function() { $(this).css('color', '#cbd5e1'); }
    );
});
</script>
<?= $this->endSection() ?>
