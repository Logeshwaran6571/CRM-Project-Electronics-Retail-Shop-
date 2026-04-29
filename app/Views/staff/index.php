<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
    $activeSection = ($activeSection ?? 'admin') === 'staff' ? 'staff' : 'admin';
    $adminCount = count($admins ?? []);
    $staffCount = count($staffMembers ?? []);
    $oldRole = old('role');
    $adminNameValue = $oldRole === 'admin' ? old('name') : '';
    $adminEmailValue = $oldRole === 'admin' ? old('email') : '';
    $staffNameValue = $oldRole === 'staff' ? old('name') : '';
    $staffEmailValue = $oldRole === 'staff' ? old('email') : '';
    $currentUserId = (int) session()->get('id');

    $renderUserRows = static function (array $users, string $emptyMessage) use ($currentUserId) {
        ob_start();

        if ($users === []) : ?>
            <tr>
                <td colspan="4" style="padding: 2rem 1rem; text-align: center; color: var(--text-muted); font-weight: 600;">
                    <?= $emptyMessage ?>
                </td>
            </tr>
        <?php
            return ob_get_clean();
        endif;

        foreach ($users as $user) :
            $isAdmin = ($user['role'] ?? '') === 'admin';
            $isCurrentUser = (int) ($user['id'] ?? 0) === $currentUserId;
            $badgeBackground = $isAdmin ? '#f59e0b' : '#6366f1';
            ?>
            <tr class="acc-row">
                <td style="text-align:center;"><i class="fas fa-chevron-down acc-chevron"></i></td>
                <td>
                    <div style="display:flex; align-items:center; gap:12px;">
                        <?php if (! empty($user['profile_pic'])): ?>
                            <img src="<?= base_url('uploads/profiles/' . $user['profile_pic']) ?>"
                                 style="width: 38px; height: 38px; border-radius: 10px; object-fit: cover; border: 1.5px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                        <?php else: ?>
                            <div style="width:38px; height:38px; border-radius:10px; background:<?= $isAdmin ? '#fef3c7' : '#e0f2fe' ?>; color:<?= $isAdmin ? '#b45309' : '#0369a1' ?>; display:flex; align-items:center; justify-content:center; font-size:0.85rem; font-weight:800; flex-shrink:0;">
                                <?= strtoupper(substr($user['name'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                        <span style="font-weight:700; color:var(--text-main);"><?= esc($user['name']) ?></span>
                    </div>
                </td>
                <td style="color:var(--text-muted);"><?= esc($user['email']) ?></td>
                <td>
                    <span class="badge" style="background:<?= $badgeBackground ?>; color:white; text-transform:uppercase;">
                        <?= esc($user['role']) ?>
                    </span>
                </td>
            </tr>
            <tr class="acc-detail-row">
                <td colspan="4">
                    <div class="acc-detail-body">
                        <div class="acc-detail-grid">
                            <div class="acc-detail-item">
                                <label style="font-weight: 800; display: block; margin-bottom: 4px;">Full Name</label>
                                <span><?= esc($user['name']) ?></span>
                            </div>
                            <div class="acc-detail-item">
                                <label style="font-weight: 800; display: block; margin-bottom: 4px;">Email / Login ID</label>
                                <span><?= esc($user['email']) ?></span>
                            </div>
                            <div class="acc-detail-item">
                                <label style="font-weight: 800; display: block; margin-bottom: 4px;">Access Role</label>
                                <span style="text-transform:capitalize;"><?= esc($user['role']) ?></span>
                            </div>
                            <div class="acc-detail-item">
                                <label style="font-weight: 800; display: block; margin-bottom: 4px;">Security Key</label>
                                <code style="background:rgba(0,0,0,0.05); padding:3px 8px; border-radius:6px; font-weight:700; font-family:monospace; letter-spacing:1px;"><?= esc($user['password']) ?></code>
                            </div>
                        </div>
                        <div class="acc-detail-actions">
                            <?php if (! $isCurrentUser): ?>
                                <a href="<?= base_url('staff/delete/' . $user['id']) ?>" class="btn-action-delete confirm-action" data-message="Revoke access for this user?">
                                    <i class="fas fa-trash-alt"></i> Revoke Access
                                </a>
                            <?php else: ?>
                                <span style="background:#f1f5f9; padding:5px 14px; border-radius:8px; color:var(--text-muted); font-size:0.75rem; font-weight:700;">YOU (Current Session)</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </td>
            </tr>
        <?php
        endforeach;

        return ob_get_clean();
    };
?>

<style>
    .users-form-validation .form-group {
        margin-bottom: 1rem;
    }

    .users-form-validation .field-error {
        min-height: 1rem;
        margin-top: 0.35rem;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--danger);
    }

    .users-form-validation .form-control.is-valid {
        border-color: var(--success);
        background: #ecfdf5;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.12);
    }

    .users-form-validation .form-control.is-invalid {
        border-color: var(--danger);
        background: #fef2f2;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.12);
    }

    .users-page {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .users-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
    }

    .users-summary-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1.35rem 1.5rem;
        border-radius: 18px;
        background: #ffffff;
        border: 1px solid rgba(226, 232, 240, 0.9);
        box-shadow: 0 14px 30px rgba(15, 23, 42, 0.05);
    }

    .users-summary-card p {
        margin: 0 0 0.4rem;
        font-size: 0.78rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .users-summary-card h3 {
        margin: 0;
        font-size: 1.85rem;
        line-height: 1;
        color: var(--text-main);
    }

    .users-summary-card span {
        font-size: 0.85rem;
        color: var(--text-muted);
        font-weight: 600;
    }

    .users-summary-icon {
        width: 54px;
        height: 54px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }

    .users-accordion {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .users-accordion-item {
        border-radius: 24px;
        overflow: hidden;
        border: 1px solid rgba(226, 232, 240, 0.9);
        background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(248,250,252,0.96));
        box-shadow: 0 16px 34px rgba(15, 23, 42, 0.06);
    }

    .users-accordion-toggle {
        width: 100%;
        border: none;
        background: transparent;
        padding: 1.35rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        cursor: pointer;
        text-align: left;
    }

    .users-accordion-toggle-title {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .users-accordion-toggle-title h3 {
        margin: 0 0 0.2rem;
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--text-main);
        letter-spacing: -0.02em;
    }

    .users-accordion-toggle-title p {
        margin: 0;
        color: var(--text-muted);
        font-size: 0.84rem;
        font-weight: 500;
    }

    .users-accordion-badge {
        padding: 0.4rem 0.8rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .users-accordion-meta {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        flex-shrink: 0;
    }

    .users-accordion-arrow {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: #eef2ff;
        color: var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.2s ease, background 0.2s ease;
    }

    .users-accordion-item.is-open .users-accordion-arrow {
        transform: rotate(180deg);
        background: rgba(99, 102, 241, 0.16);
    }

    .users-accordion-content {
        display: none;
        padding: 0 1.5rem 1.5rem;
    }

    .users-accordion-item.is-open .users-accordion-content {
        display: block;
    }

    .users-section-grid {
        display: grid;
        grid-template-columns: minmax(320px, 0.95fr) minmax(0, 1.35fr);
        gap: 1.5rem;
        align-items: start;
    }

    .users-form-card,
    .users-list-card {
        height: 100%;
    }

    .users-panel-title {
        margin: 0 0 1.8rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: var(--text-main);
    }

    .users-role-lock {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        margin-bottom: 1rem;
        padding: 0.5rem 0.85rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .users-list-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .users-list-header h3 {
        margin: 0 0 0.25rem;
        font-weight: 800;
        letter-spacing: -0.03em;
    }

    .users-list-header p {
        margin: 0;
        color: var(--text-muted);
        font-size: 0.84rem;
    }

    .users-count-chip {
        padding: 0.45rem 0.8rem;
        border-radius: 999px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: var(--text-main);
        font-size: 0.76rem;
        font-weight: 800;
        white-space: nowrap;
    }

    .users-fixed-role {
        background: #f8fafc;
        color: var(--text-main);
        font-weight: 700;
        cursor: not-allowed;
    }

    .users-bulk-section {
        display: none;
        background: #f8fafc;
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 1.5px dashed #cbd5e1;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
    }

    .users-bulk-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.5rem;
        align-items: stretch;
    }

    .users-bulk-panel h5 {
        margin: 0 0 0.45rem;
        font-size: 0.92rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .users-bulk-panel p {
        margin: 0 0 1.1rem;
        color: var(--text-muted);
        font-size: 0.84rem;
        line-height: 1.55;
    }

    .users-bulk-divider {
        width: 1px;
        background: #e2e8f0;
        justify-self: center;
    }

    @media (max-width: 1200px) {
        .users-section-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 900px) {
        .users-summary,
        .users-bulk-grid {
            grid-template-columns: 1fr;
        }

        .users-bulk-divider {
            display: none;
        }

        .users-list-header,
        .users-accordion-toggle {
            flex-direction: column;
            align-items: stretch;
        }

        .users-accordion-meta {
            justify-content: space-between;
        }
    }
</style>

<div class="users-page">
    <div class="users-summary">
        <div class="users-summary-card">
            <div>
                <p style="color: #d97706;">Admins</p>
                <h3><?= $adminCount ?></h3>
                <span>Owner and system-level accounts</span>
            </div>
            <div class="users-summary-icon" style="background: rgba(245, 158, 11, 0.12); color: #d97706;">
                <i class="fas fa-user-shield"></i>
            </div>
        </div>
        <div class="users-summary-card">
            <div>
                <p style="color: #4f46e5;">Staffs</p>
                <h3><?= $staffCount ?></h3>
                <span>Operational and shop-floor users</span>
            </div>
            <div class="users-summary-icon" style="background: rgba(99, 102, 241, 0.12); color: #4f46e5;">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    <div class="users-accordion">
        <div class="users-accordion-item <?= $activeSection === 'admin' ? 'is-open' : '' ?>" data-section="admin">
            <button type="button" class="users-accordion-toggle">
                <div class="users-accordion-toggle-title">
                    <span class="users-accordion-badge" style="background: rgba(245, 158, 11, 0.14); color: #b45309;">Admins</span>
                    <div>
                        <h3>Admin Users</h3>
                        <p>Provision and review only administrator accounts in this section.</p>
                    </div>
                </div>
                <div class="users-accordion-meta">
                    <span class="users-count-chip"><?= $adminCount ?> account<?= $adminCount === 1 ? '' : 's' ?></span>
                    <span class="users-accordion-arrow"><i class="fas fa-chevron-down"></i></span>
                </div>
            </button>

            <div class="users-accordion-content">
                <div class="users-section-grid">
                    <div class="card users-form-card">
                        <div class="users-role-lock" style="background: rgba(245, 158, 11, 0.12); color: #b45309;">
                            <i class="fas fa-lock"></i> Admin-only provisioning
                        </div>
                        <h3 class="users-panel-title">Add New Admin</h3>

                        <form action="<?= base_url('staff/store') ?>" method="post" class="users-form-validation no-confirm" data-fixed-role="admin" novalidate>
                            <?= csrf_field() ?>
                            <input type="hidden" name="role" value="admin">

                            <div class="form-group">
                                <label style="font-weight: 800; color: #1e293b;"><i class="fas fa-user-shield" style="margin-right: 5px; color: #d97706;"></i> Admin Full Name</label>
                                <input type="text" name="name" class="form-control js-user-name" placeholder="e.g. Logeshwaran S" value="<?= esc($adminNameValue) ?>" inputmode="text" autocomplete="off" maxlength="20" required>
                                <div class="field-error" data-error-for="name"></div>
                            </div>

                            <div class="form-group">
                                <label style="font-weight: 800; color: #1e293b;"><i class="fas fa-at" style="margin-right: 5px; color: #d97706;"></i> Email Address (Login ID)</label>
                                <input type="email" name="email" class="form-control js-user-email" placeholder="admin@shop.com" value="<?= esc($adminEmailValue) ?>" autocomplete="off" required>
                                <div class="field-error" data-error-for="email"></div>
                            </div>

                            <div class="form-group">
                                <label style="font-weight: 800; color: #1e293b;"><i class="fas fa-key" style="margin-right: 5px; color: #d97706;"></i> Initial Password</label>
                                <div style="position: relative;">
                                    <input type="password" name="password" id="admin-password" class="form-control js-user-password" placeholder="Password for admin access" autocomplete="new-password" required style="padding-right: 40px;">
                                    <i class="fas fa-eye" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted); cursor: pointer;" onclick="togglePassword('admin-password', this)"></i>
                                </div>
                                <div style="margin-top: 0.5rem; padding: 0.75rem; background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0;">
                                    <p style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Password must contain:</p>
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                                        <div style="display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-check" data-rule="uppercase" style="font-size: 0.75rem; color: #cbd5e1; transition: color 0.2s;"></i><span style="font-size: 0.75rem; color: var(--text-muted);">Uppercase (A-Z)</span></div>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-check" data-rule="lowercase" style="font-size: 0.75rem; color: #cbd5e1; transition: color 0.2s;"></i><span style="font-size: 0.75rem; color: var(--text-muted);">Lowercase (a-z)</span></div>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-check" data-rule="number" style="font-size: 0.75rem; color: #cbd5e1; transition: color 0.2s;"></i><span style="font-size: 0.75rem; color: var(--text-muted);">Number (0-9)</span></div>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-check" data-rule="special" style="font-size: 0.75rem; color: #cbd5e1; transition: color 0.2s;"></i><span style="font-size: 0.75rem; color: var(--text-muted);">Special (!@#$%)</span></div>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-check" data-rule="length" style="font-size: 0.75rem; color: #cbd5e1; transition: color 0.2s;"></i><span style="font-size: 0.75rem; color: var(--text-muted);">Min 8 characters</span></div>
                                    </div>
                                </div>
                                <div class="field-error" data-error-for="password"></div>
                            </div>

                            <div class="form-group" style="margin-bottom: 2.25rem;">
                                <label style="font-weight: 800; color: #1e293b;"><i class="fas fa-id-shield" style="margin-right: 5px; color: #d97706;"></i> Authorized Role</label>
                                <input type="text" class="form-control users-fixed-role" value="Admin" readonly>
                            </div>

                            <button type="submit" class="btn btn-primary" style="width: 100%; background: linear-gradient(135deg, #f59e0b, #fb7185); border: none;">Provision Admin</button>
                        </form>
                    </div>

                    <div class="card users-list-card">
                        <div class="users-list-header">
                            <div>
                                <h3>Admin Directory</h3>
                                <p>Only administrator accounts are listed here.</p>
                            </div>
                            <span class="users-count-chip"><?= $adminCount ?> admin<?= $adminCount === 1 ? '' : 's' ?></span>
                        </div>

                        <div class="table-container">
                            <table class="acc-table">
                                <thead>
                                    <tr>
                                        <th style="width:40px;"></th>
                                        <th>Admin</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?= $renderUserRows($admins, 'No admin accounts available yet.') ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="users-accordion-item <?= $activeSection === 'staff' ? 'is-open' : '' ?>" data-section="staff">
            <button type="button" class="users-accordion-toggle">
                <div class="users-accordion-toggle-title">
                    <span class="users-accordion-badge" style="background: rgba(99, 102, 241, 0.14); color: #4338ca;">Staffs</span>
                    <div>
                        <h3>Staff Users</h3>
                        <p>Provision and review only staff accounts in this section.</p>
                    </div>
                </div>
                <div class="users-accordion-meta">
                    <span class="users-count-chip"><?= $staffCount ?> account<?= $staffCount === 1 ? '' : 's' ?></span>
                    <span class="users-accordion-arrow"><i class="fas fa-chevron-down"></i></span>
                </div>
            </button>

            <div class="users-accordion-content">
                <div class="users-section-grid">
                    <div class="card users-form-card">
                        <div class="users-role-lock" style="background: rgba(99, 102, 241, 0.12); color: #4338ca;">
                            <i class="fas fa-user-gear"></i> Staff-only provisioning
                        </div>
                        <h3 class="users-panel-title">Add New Staff</h3>

                        <form action="<?= base_url('staff/store') ?>" method="post" class="users-form-validation no-confirm" data-fixed-role="staff" novalidate>
                            <?= csrf_field() ?>
                            <input type="hidden" name="role" value="staff">

                            <div class="form-group">
                                <label style="font-weight: 800; color: #1e293b;"><i class="fas fa-user-astronaut" style="margin-right: 5px; color: var(--primary);"></i> Staff Full Name</label>
                                <input type="text" name="name" class="form-control js-user-name" placeholder="e.g. Alex Johnson" value="<?= esc($staffNameValue) ?>" inputmode="text" autocomplete="off" maxlength="20" required>
                                <div class="field-error" data-error-for="name"></div>
                            </div>

                            <div class="form-group">
                                <label style="font-weight: 800; color: #1e293b;"><i class="fas fa-at" style="margin-right: 5px; color: var(--primary);"></i> Email Address (Login ID)</label>
                                <input type="email" name="email" class="form-control js-user-email" placeholder="staff@shop.com" value="<?= esc($staffEmailValue) ?>" autocomplete="off" required>
                                <div class="field-error" data-error-for="email"></div>
                            </div>

                            <div class="form-group">
                                <label style="font-weight: 800; color: #1e293b;"><i class="fas fa-key" style="margin-right: 5px; color: var(--primary);"></i> Initial Password</label>
                                <div style="position: relative;">
                                    <input type="password" name="password" id="staff-password" class="form-control js-user-password" placeholder="Password for staff access" autocomplete="new-password" required style="padding-right: 40px;">
                                    <i class="fas fa-eye" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: var(--text-muted); cursor: pointer;" onclick="togglePassword('staff-password', this)"></i>
                                </div>
                                <div style="margin-top: 0.5rem; padding: 0.75rem; background: #f8fafc; border-radius: 6px; border: 1px solid #e2e8f0;">
                                    <p style="font-size: 0.75rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Password must contain:</p>
                                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                                        <div style="display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-check" data-rule="uppercase" style="font-size: 0.75rem; color: #cbd5e1; transition: color 0.2s;"></i><span style="font-size: 0.75rem; color: var(--text-muted);">Uppercase (A-Z)</span></div>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-check" data-rule="lowercase" style="font-size: 0.75rem; color: #cbd5e1; transition: color 0.2s;"></i><span style="font-size: 0.75rem; color: var(--text-muted);">Lowercase (a-z)</span></div>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-check" data-rule="number" style="font-size: 0.75rem; color: #cbd5e1; transition: color 0.2s;"></i><span style="font-size: 0.75rem; color: var(--text-muted);">Number (0-9)</span></div>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-check" data-rule="special" style="font-size: 0.75rem; color: #cbd5e1; transition: color 0.2s;"></i><span style="font-size: 0.75rem; color: var(--text-muted);">Special (!@#$%)</span></div>
                                        <div style="display: flex; align-items: center; gap: 0.5rem;"><i class="fas fa-check" data-rule="length" style="font-size: 0.75rem; color: #cbd5e1; transition: color 0.2s;"></i><span style="font-size: 0.75rem; color: var(--text-muted);">Min 8 characters</span></div>
                                    </div>
                                </div>
                                <div class="field-error" data-error-for="password"></div>
                            </div>

                            <div class="form-group" style="margin-bottom: 2.25rem;">
                                <label style="font-weight: 800; color: #1e293b;"><i class="fas fa-id-shield" style="margin-right: 5px; color: var(--primary);"></i> Authorized Role</label>
                                <input type="text" class="form-control users-fixed-role" value="Staff" readonly>
                            </div>

                            <button type="submit" class="btn btn-primary" style="width: 100%;">Provision Staff</button>
                        </form>
                    </div>

                    <div class="card users-list-card">
                        <div class="users-list-header">
                            <div>
                                <h3>Staff Directory</h3>
                                <p>Only staff accounts are listed here.</p>
                            </div>
                            <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap; justify-content: flex-end;">
                                <span class="users-count-chip"><?= $staffCount ?> staff<?= $staffCount === 1 ? '' : 's' ?></span>
                                <button class="btn btn-outline-primary btn-sm" type="button" onclick="$('#staff-bulk-section').slideToggle()"><i class="fas fa-users-gear"></i> Bulk Staff Onboarding</button>
                            </div>
                        </div>

                        <div id="staff-bulk-section" class="users-bulk-section">
                            <div class="users-bulk-grid">
                                <div class="users-bulk-panel">
                                    <h5 style="color: var(--primary);">Step 1: Get Template</h5>
                                    <p>Download the CSV template prepared for staff imports. This uploader is intentionally limited to staff accounts.</p>
                                    <a href="<?= base_url('staff/download-template') ?>" class="btn btn-primary" style="background: #ffffff; color: var(--primary); border: 2px solid var(--primary); font-weight: 800; padding: 0.75rem 1.5rem; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; width: fit-content;">
                                        <i class="fas fa-download"></i> Download CSV Template
                                    </a>
                                </div>

                                <div class="users-bulk-divider"></div>

                                <div class="users-bulk-panel">
                                    <h5 style="color: var(--success);">Step 2: Upload Staff List</h5>
                                    <p>Select your completed CSV to create staff accounts in one pass. Any duplicate or invalid rows will be skipped.</p>
                                    <form action="<?= base_url('staff/import') ?>" method="post" enctype="multipart/form-data" style="margin: 0;">
                                        <?= csrf_field() ?>
                                        <div style="display: flex; gap: 12px; align-items: stretch; flex-wrap: wrap;">
                                            <div style="flex: 1; min-width: 220px;">
                                                <input type="file" name="csv_file" class="form-control" accept=".csv" required style="padding: 0.65rem 1rem; font-size: 0.85rem; border-radius: 12px; height: 100%; border: 1.5px solid #e2e8f0; background: #ffffff;">
                                            </div>
                                            <button type="submit" class="btn btn-success" style="font-weight: 800; padding: 0.75rem 1.5rem; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; white-space: nowrap; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.2);">
                                                <i class="fas fa-cloud-arrow-up"></i> Start Import
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="table-container">
                            <table class="acc-table">
                                <thead>
                                    <tr>
                                        <th style="width:40px;"></th>
                                        <th>Staff</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?= $renderUserRows($staffMembers, 'No staff accounts available yet.') ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const accordionItems = Array.from(document.querySelectorAll('.users-accordion-item'));

    accordionItems.forEach(function(item) {
        const toggleButton = item.querySelector('.users-accordion-toggle');

        if (!toggleButton) {
            return;
        }

        toggleButton.addEventListener('click', function() {
            const isOpen = item.classList.contains('is-open');

            accordionItems.forEach(function(otherItem) {
                otherItem.classList.remove('is-open');
            });

            if (!isOpen) {
                item.classList.add('is-open');
            }
        });
    });

    const sanitizeName = (value) => value
        .replace(/[^A-Za-z\s]/g, '')
        .replace(/\s{2,}/g, ' ')
        .replace(/^\s+/, '')
        .slice(0, 20);

    const sanitizeEmail = (value) => {
        const cleanedValue = value.replace(/\s+/g, '');
        const atIndex = cleanedValue.indexOf('@');

        if (atIndex === -1) {
            return cleanedValue;
        }

        const localPart = cleanedValue.slice(0, atIndex + 1);
        const domainPart = cleanedValue.slice(atIndex + 1)
            .replace(/[0-9]/g, '')
            .replace(/[^A-Za-z.-]/g, '');

        return localPart + domainPart;
    };

    document.querySelectorAll('.users-form-validation').forEach(function(form) {
        const nameInput = form.querySelector('.js-user-name');
        const emailInput = form.querySelector('.js-user-email');
        const passwordInput = form.querySelector('.js-user-password');

        if (!nameInput || !emailInput || !passwordInput) {
            return;
        }

        const fieldConfigs = [
            { element: nameInput, name: 'name' },
            { element: emailInput, name: 'email' },
            { element: passwordInput, name: 'password' }
        ];

        const getErrorElement = (fieldName) => form.querySelector('[data-error-for="' + fieldName + '"]');

        const setFieldState = (element, fieldName, errorMessage) => {
            const errorElement = getErrorElement(fieldName);
            element.classList.remove('is-valid', 'is-invalid');

            if (errorElement) {
                errorElement.textContent = errorMessage || '';
            }

            if (errorMessage) {
                element.classList.add('is-invalid');
                return false;
            }

            element.classList.add('is-valid');
            return true;
        };

        const validateField = (element, fieldName) => {
            const rawValue = element.value || '';
            const value = fieldName === 'password' ? rawValue : rawValue.trim();

            if (!value) {
                return setFieldState(element, fieldName, 'This field is required.');
            }

            if (fieldName === 'name') {
                if (!/^[A-Za-z\s]+$/.test(value)) {
                    return setFieldState(element, fieldName, 'Only alphabets and spaces are allowed.');
                }

                if (value.length < 3) {
                    return setFieldState(element, fieldName, 'Name must be at least 3 characters.');
                }

                return setFieldState(element, fieldName, '');
            }

            if (fieldName === 'email') {
                if (!/^[A-Za-z0-9._%+-]+@[A-Za-z.-]+\.[A-Za-z]{2,}$/.test(value)) {
                    return setFieldState(element, fieldName, 'Digits are not allowed after @.');
                }

                return setFieldState(element, fieldName, '');
            }

            if (fieldName === 'password') {
                const checks = {
                    uppercase: /[A-Z]/.test(value),
                    lowercase: /[a-z]/.test(value),
                    number: /[0-9]/.test(value),
                    special: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(value),
                    length: value.length >= 8
                };

                Object.keys(checks).forEach(function(ruleKey) {
                    const icon = form.querySelector('[data-rule="' + ruleKey + '"]');
                    if (!icon) {
                        return;
                    }

                    icon.style.color = checks[ruleKey] ? 'var(--success)' : '#cbd5e1';
                });

                if (!checks.uppercase || !checks.lowercase || !checks.number || !checks.special || !checks.length) {
                    const missing = [];

                    if (!checks.uppercase) missing.push('uppercase');
                    if (!checks.lowercase) missing.push('lowercase');
                    if (!checks.number) missing.push('number');
                    if (!checks.special) missing.push('special character');
                    if (!checks.length) missing.push('8+ characters');

                    return setFieldState(element, fieldName, 'Password must contain: ' + missing.join(', ') + '.');
                }

                return setFieldState(element, fieldName, '');
            }

            return true;
        };

        nameInput.addEventListener('input', function() {
            const sanitizedValue = sanitizeName(this.value);
            if (this.value !== sanitizedValue) {
                this.value = sanitizedValue;
            }

            if (this.dataset.touched === 'true') {
                validateField(this, 'name');
            }
        });

        emailInput.addEventListener('input', function() {
            const sanitizedValue = sanitizeEmail(this.value);
            if (this.value !== sanitizedValue) {
                this.value = sanitizedValue;
            }

            if (this.dataset.touched === 'true') {
                validateField(this, 'email');
            }
        });

        passwordInput.addEventListener('input', function() {
            if (this.dataset.touched === 'true') {
                validateField(this, 'password');
            }
        });

        fieldConfigs.forEach(function(fieldConfig) {
            fieldConfig.element.addEventListener('blur', function() {
                this.dataset.touched = 'true';
                validateField(this, fieldConfig.name);
            });
        });

        form.addEventListener('submit', function(event) {
            let firstInvalidField = null;

            fieldConfigs.forEach(function(fieldConfig) {
                fieldConfig.element.dataset.touched = 'true';
                const isValid = validateField(fieldConfig.element, fieldConfig.name);

                if (!isValid && !firstInvalidField) {
                    firstInvalidField = fieldConfig.element;
                }
            });

            if (firstInvalidField) {
                event.preventDefault();
                firstInvalidField.focus();

                if (typeof firstInvalidField.setSelectionRange === 'function') {
                    firstInvalidField.setSelectionRange(0, firstInvalidField.value.length);
                }
            }
        });
    });

    const initialFocus = document.querySelector('.users-accordion-item.is-open .js-user-name');

    if (initialFocus) {
        window.requestAnimationFrame(function() {
            initialFocus.focus();

            if (typeof initialFocus.setSelectionRange === 'function') {
                initialFocus.setSelectionRange(0, 0);
            }
        });
    }
});
</script>
<?= $this->endSection() ?>
