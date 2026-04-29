<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div style="max-width: 800px; margin: 0 auto;">
    <div class="card" style="padding: 2.5rem;">
        <h3 style="margin-bottom: 2rem; font-weight: 800; letter-spacing: -0.5px;">Edit Lead Details</h3>
        
        <form action="<?= base_url('leads/update/'.$lead['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" name="customer_name" class="form-control" value="<?= $lead['customer_name'] ?>" required maxlength="20" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '');">
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="text" name="phone" id="phone-input" class="form-control" value="<?= $lead['phone'] ?>" required maxlength="10" oninput="this.value = this.value.replace(/\D/g, '').substring(0, 10);">
                </div>
            </div>

            <div class="form-group">
                <label>Address</label>
                <textarea name="address" class="form-control" style="height: 100px;"><?= $lead['address'] ?></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 2rem;">
                <label>State</label>
                <input type="text" name="state" class="form-control" value="<?= $lead['state'] ?>" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '');">
            </div>


            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="<?= base_url('leads') ?>" class="btn" style="background: #f1f5f9; text-decoration: none; padding: 0.8rem 2rem;">Cancel</a>
                <button type="submit" class="btn btn-primary" style="padding: 0.8rem 3rem;">Update Lead Pipeline</button>
            </div>
        </form>
    </div>
    <!-- Follow-up History -->
    <div class="card" style="margin-top: 2rem; padding: 2.5rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h4 style="font-weight: 800; letter-spacing: -0.5px;">Follow-up History</h4>
            <div style="display: flex; gap: 0.75rem;">
                <?php if(!empty($followups)): ?>
                    <a href="<?= base_url('followups/deleteAll/'.$lead['id']) ?>" class="btn confirm-action" data-message="Are you sure you want to CLEAR ALL follow-up history for this customer? This cannot be undone." style="background: rgba(239, 68, 68, 0.1); color: var(--danger); text-decoration: none; display: flex; align-items: center; gap: 8px; font-weight: 700;">
                        <i class="fas fa-trash-can"></i> Clear All
                    </a>
                <?php endif; ?>
                <button class="btn btn-primary" onclick="$('#followupModal').show()"><i class="fas fa-plus"></i> Add New Task</button>
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Notes</th>
                        <th>Status</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($followups as $f): ?>
                    <tr>
                        <td><?= date('d M, Y', strtotime($f['follow_up_date'])) ?></td>
                        <td><?= $f['notes'] ?></td>
                        <td>
                            <span class="badge" style="background: <?= $f['status'] == 'completed' ? '#dcfce7; color: #166534;' : '#fef3c7; color: #92400e;' ?>">
                                <?= strtoupper($f['status']) ?>
                            </span>
                        </td>
                        <td style="text-align: right; display: flex; gap: 0.5rem; justify-content: flex-end;">
                            <button class="btn-action-edit" style="padding: 6px 12px; border: 1px solid #e2e8f0;" onclick="editFollowup(<?= htmlspecialchars(json_encode($f)) ?>)">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <a href="<?= base_url('followups/delete/'.$f['id']) ?>" class="btn-action-delete confirm-action" data-message="Delete this specific follow-up entry?" style="padding: 6px 12px; border: 1px solid #fee2e2;">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($followups)): ?>
                        <tr><td colspan="3" style="text-align: center; color: var(--text-muted);">No follow-up history.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal: Add Follow-up -->
<div id="followupModal" style="display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(8px);">
    <div class="card" style="max-width: 500px; margin: 10% auto; padding: 2.5rem;">
        <h3 style="margin-bottom: 2rem; font-weight: 800;">Schedule New Follow-up</h3>
        <form action="<?= base_url('followups/store') ?>" method="post" class="no-confirm">
            <?= csrf_field() ?>
            <input type="hidden" name="lead_id" value="<?= $lead['id'] ?>">
            
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div class="form-group">
                    <label>Update Lead Stage</label>
                    <select name="lead_status" class="form-control">
                        <option value="new" <?= $lead['status'] == 'new' ? 'selected' : '' ?>>New / Uncontacted</option>
                        <option value="contacted" <?= $lead['status'] == 'contacted' ? 'selected' : '' ?>>Contacted</option>
                        <option value="interested" <?= $lead['status'] == 'interested' ? 'selected' : '' ?>>Interested / Hot</option>
                        <option value="converted" <?= $lead['status'] == 'converted' ? 'selected' : '' ?>>Converted to Sale</option>
                        <option value="lost" <?= $lead['status'] == 'lost' ? 'selected' : '' ?>>Lost / No Interest</option>
                    </select>
                </div>
                <div class="form-group">
                    <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;"><i class="fas fa-id-shield" style="margin-right: 5px; color: var(--primary);"></i> Assign Personnel</label>
                    <select name="assigned_to" class="form-control">
                        <option value="">-- Unassigned --</option>
                        <option value="<?= session()->get('user_id') ?>" <?= $lead['assigned_to'] == session()->get('user_id') ? 'selected' : '' ?>>Assign to Me</option>
                        <?php foreach($staff as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= $lead['assigned_to'] == $s['id'] ? 'selected' : '' ?>><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Next Follow-up Date</label>
                <input type="date" name="follow_up_date" class="form-control" value="<?= date('Y-m-d', strtotime('+1 day')) ?>" min="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group" style="margin-bottom: 2rem;">
                <label>Task Notes</label>
                <textarea name="notes" class="form-control" placeholder="e.g. Call to discuss pro max features" required></textarea>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="button" class="btn" style="flex: 1; background: #f1f5f9;" onclick="$('#followupModal').hide()">Cancel</button>
                <button type="submit" class="btn btn-primary" style="flex: 2;">Schedule Task</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Follow-up -->
<div id="editFollowupModal" style="display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(8px);">
    <div class="card" style="max-width: 500px; margin: 10% auto; padding: 2.5rem;">
        <h3 style="margin-bottom: 2rem; font-weight: 800;">Edit Follow-up Task</h3>
        <form id="editFollowupForm" action="" method="post" class="no-confirm">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Date</label>
                <input type="date" name="follow_up_date" id="ef-date" class="form-control" min="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" id="ef-status" class="form-control">
                    <option value="pending">Pending</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
            <div class="form-group" style="margin-bottom: 2rem;">
                <label>Task Notes</label>
                <textarea name="notes" id="ef-notes" class="form-control" required></textarea>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="button" class="btn" style="flex: 1; background: #f1f5f9;" onclick="$('#editFollowupModal').hide()">Cancel</button>
                <button type="submit" class="btn btn-primary" style="flex: 2;">Update Task</button>
            </div>
        </form>
    </div>
</div>

<script>
    function editFollowup(data) {
        $('#ef-date').val(data.follow_up_date);
        $('#ef-status').val(data.status);
        $('#ef-notes').val(data.notes);
        $('#editFollowupForm').attr('action', '<?= base_url('followups/update/') ?>' + data.id);
        $('#editFollowupModal').show();
    }
    $(document).keydown(function(e) { 
        if (e.keyCode == 27) {
            $("#followupModal").hide();
            $("#editFollowupModal").hide();
        }
    });
</script>

<?= $this->endSection() ?>
