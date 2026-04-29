<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; gap: 1rem;">
        <div>
            <h3 style="font-weight: 800; letter-spacing: -0.5px; margin-bottom: 5px;">Customer Pipeline</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">Manage leads from initial contact to conversion.</p>
        </div>
        <div style="display: flex; align-items: center; gap: 0.75rem; flex-shrink: 0;">
            <div style="position: relative;">
                <input type="text" id="leads-search" placeholder="Search records..." class="form-control" style="padding: 0.5rem 0.75rem; font-size: 0.85rem; width: 180px;">
                <span id="leads-search-clear" class="search-clear" style="display: none; position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #cbd5e1; font-size: 1.1rem; transition: color 0.2s;"><i class="fas fa-times"></i></span>
            </div>
            <button class="btn btn-success" onclick="downloadLeadsExcel()"><i class="fas fa-file-excel"></i> Export Excel</button>
            <a href="<?= base_url('leads/create') ?>" class="btn btn-primary" style="text-decoration: none;"><i class="fas fa-plus"></i> Add New Lead</a>
        </div>
    </div>

    <div class="table-container">
        <table class="datatable">
            <thead>
                <tr>
                    <th><i class="fas fa-user-astronaut" style="margin-right: 5px; color: var(--primary);"></i> Customer Name</th>
                    <th><i class="fas fa-address-book" style="margin-right: 5px; color: var(--primary);"></i> Contact Info</th>
                    <th><i class="fas fa-map-location-dot" style="margin-right: 5px; color: var(--primary);"></i> Location</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($leads as $lead): ?>
                <tr>
                    <td>
                        <div style="font-weight: 700; color: var(--text-main);"><?= $lead['customer_name'] ?></div>
                        <small style="color: var(--text-muted);">#LEAD-<?= $lead['id'] ?></small>
                    </td>
                    <td>
                        <div style="font-weight: 600; color: var(--primary);">
                            <i class="fas fa-phone-alt" style="font-size: 0.8rem;"></i> <?= $lead['phone'] ?>
                        </div>
                    </td>
                    <td>
                        <?php if (!empty($lead['address'])): ?>
                            <span style="font-size: 0.9rem; color: var(--text-main); display: block; font-weight: 500;"><?= $lead['address'] ?></span>
                        <?php endif; ?>
                        <span style="font-size: 0.8rem; color: var(--text-muted);"><?= $lead['state'] ?></span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="<?= base_url('leads/edit/'.$lead['id']) ?>" class="btn-action-edit">
                                <i class="fas fa-pen"></i> Edit
                            </a>
                            <a href="<?= base_url('leads/delete/'.$lead['id']) ?>" class="btn-action-delete confirm-action" data-message="Archive this lead permanently?">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function downloadLeadsExcel() {
    const table = document.querySelector('.datatable');
    const date = new Date().toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    const wb = XLSX.utils.book_new();
    const rows = [];
    rows.push(["Customer Name", "Contact", "Location"]);

    table.querySelectorAll('tbody tr').forEach(tr => {
        const tds = tr.querySelectorAll('td');
        const rowData = [
            tds[0].querySelector('div').innerText.trim(),
            tds[1].innerText.trim(),
            tds[2].innerText.trim().replace(/\n/g, ' - ')
        ];
        rows.push(rowData);
    });

    const ws = XLSX.utils.aoa_to_sheet(rows);
    XLSX.utils.book_append_sheet(wb, ws, "Customer_Pipeline");
    XLSX.writeFile(wb, `Customer_Pipeline_${date.replace(/ /g, '_')}.xlsx`);
}

// Search functionality for leads
$('#leads-search').on('keyup', function() {
    let table = $('table.datatable').DataTable();
    table.search($(this).val()).draw();
    
    // Show/hide clear button
    if($(this).val().length > 0) {
        $('#leads-search-clear').show();
    } else {
        $('#leads-search-clear').hide();
    }
});

// Clear leads search
$('#leads-search-clear').on('click', function() {
    $('#leads-search').val('').focus();
    let table = $('table.datatable').DataTable();
    table.search('').draw();
    $(this).hide();
});

// Hover effect for clear button
$('#leads-search-clear').hover(
    function() { $(this).css('color', '#64748b'); },
    function() { $(this).css('color', '#cbd5e1'); }
);
</script>
<?= $this->endSection() ?>
