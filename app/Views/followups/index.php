<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <div>
            <h3 style="font-weight: 800; letter-spacing: -0.5px; margin-bottom: 5px;">Customer Follow-up Tasks</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin: 0;">Maintain momentum with leads and track conversion progress.</p>
        </div>
        <div style="text-align: right;">
            <p style="font-size: 0.8rem; color: var(--text-muted); font-weight: 600;">Today: <?= date('d M, Y') ?></p>
        </div>
    </div>

    <div class="table-container">
        <table class="acc-table">
            <thead>
                <tr>
                    <th style="width:40px;"></th>
                    <th><i class="fas fa-calendar-day" style="margin-right: 5px; color: var(--primary);"></i> Schedule Date</th>
                    <th><i class="fas fa-user-astronaut" style="margin-right: 5px; color: var(--primary);"></i> Customer</th>
                    <th><i class="fas fa-rotate" style="margin-right: 5px; color: var(--primary);"></i> Status</th>
                    <th><i class="fas fa-flag-checkered" style="margin-right: 5px; color: var(--primary);"></i> Priority</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($followups as $f): ?>
                <?php
                    $isOverdue = (strtotime($f['follow_up_date']) < strtotime(date('Y-m-d'))) && ($f['status'] == 'pending');
                    $isToday   = (strtotime($f['follow_up_date']) == strtotime(date('Y-m-d'))) && ($f['status'] == 'pending');
                ?>
                <!-- Summary Row -->
                <tr class="acc-row" style="<?= $isOverdue ? 'background:#fffafa;' : '' ?>">
                    <td style="text-align:center;"><i class="fas fa-chevron-down acc-chevron"></i></td>
                    <td>
                        <div style="display:flex; flex-direction:column; align-items:flex-start; gap:4px;">
                            <span style="font-weight:700; color:<?= $isOverdue ? 'var(--danger)' : 'var(--text-main)' ?>; white-space:nowrap;">
                                <?= date('d M. Y', strtotime($f['follow_up_date'])) ?>
                            </span>
                            <?php if($isOverdue): ?>
                                <span class="badge" style="background:#fee2e2; color:#991b1b;">OVERDUE</span>
                            <?php elseif($isToday): ?>
                                <span class="badge" style="background:#e0f2fe; color:#0369a1;">TODAY</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td>
                        <div style="font-weight:700; color:var(--primary);"><?= $f['customer_name'] ?></div>
                        <div style="font-size:0.78rem; color:var(--text-muted);"><i class="fas fa-phone-alt"></i> <?= $f['customer_phone'] ?></div>
                    </td>
                    <td>
                        <?php if($f['status'] == 'completed'): ?>
                            <span class="badge" style="background:#dcfce7; color:#166534;">COMPLETED</span>
                        <?php else: ?>
                            <span class="badge" style="background:#fef3c7; color:#92400e;">PENDING</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display:flex; align-items:center; gap:5px; color:<?= $isOverdue ? 'var(--danger)' : 'var(--text-muted)' ?>; font-weight:600; font-size:0.85rem;">
                            <i class="fas fa-flag"></i> <?= $isOverdue ? 'High' : 'Normal' ?>
                        </div>
                    </td>
                </tr>
                <!-- Detail Row -->
                <tr class="acc-detail-row">
                    <td colspan="5">
                        <div class="acc-detail-body">
                            <div class="acc-detail-grid">
                                <div class="acc-detail-item">
                                    <label>Notes / Interaction</label>
                                    <span><?= $f['notes'] ?: '—' ?></span>
                                </div>
                                <div class="acc-detail-item">
                                    <label>Phone</label>
                                    <span><?= $f['customer_phone'] ?></span>
                                </div>
                                <div class="acc-detail-item">
                                    <label>Follow-up Date</label>
                                    <span><?= date('d M, Y', strtotime($f['follow_up_date'])) ?></span>
                                </div>
                                <div class="acc-detail-item">
                                    <label>Priority Level</label>
                                    <span style="color:<?= $isOverdue ? 'var(--danger)' : 'var(--success)' ?>"><?= $isOverdue ? 'High' : 'Normal' ?></span>
                                </div>
                                <div class="acc-detail-item">
                                    <label>Assigned Staff</label>
                                    <span><?= esc($f['staff_name'] ?? 'Unassigned') ?></span>
                                    <?php if (!empty($f['staff_email'])): ?>
                                        <div style="font-size:0.78rem; color:var(--text-muted); margin-top:4px;"><i class="fas fa-envelope"></i> <?= esc($f['staff_email']) ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($f['staff_phone'])): ?>
                                        <div style="font-size:0.78rem; color:var(--text-muted); margin-top:4px;"><i class="fas fa-phone-alt"></i> <?= esc($f['staff_phone']) ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="acc-detail-actions">
                                <?php if($f['status'] == 'pending'): ?>
                                    <a href="<?= base_url('followups/complete/'.$f['id']) ?>" class="btn-action-edit" style="background:var(--primary); color:white; border:none;">
                                        <i class="fas fa-check"></i> Mark Complete
                                    </a>
                                    <a href="<?= base_url('followups/delete/'.$f['id']) ?>" class="btn-action-delete confirm-action" data-message="Remove this follow-up from schedule?">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                <?php else: ?>
                                    <span style="background:#f8fafc; padding:5px 14px; border-radius:8px; color:var(--text-muted); font-size:0.78rem; font-weight:700; border:1px solid #e2e8f0;">✓ DONE</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
