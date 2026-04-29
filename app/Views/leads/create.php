<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div style="max-width: 800px; margin: 0 auto;">
    <div class="glass-panel card">
        <h3 style="margin-bottom: 2rem;">Add New Customer Lead</h3>
        
        <form action="<?= base_url('leads/store') ?>" method="post">
            <?= csrf_field() ?>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;"><i class="fas fa-user-astronaut" style="margin-right: 5px; color: var(--primary);"></i> Customer Name *</label>
                    <input type="text" name="customer_name" class="form-control" placeholder="e.g. John Doe" required maxlength="20" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '');">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;"><i class="fas fa-phone" style="margin-right: 5px; color: var(--primary);"></i> Phone Number *</label>
                    <div style="display: flex; gap: 0.5rem; position: relative;">
                        <input type="text" name="phone" id="phone-search" class="form-control" placeholder="e.g. 9876543210" value="<?= service('request')->getGet('phone') ?>" required maxlength="10">
                        <button type="button" id="btn-search-customer" class="btn btn-sm" style="background: var(--primary); color: white; padding: 0 1rem;"><i class="fas fa-magnifying-glass"></i></button>
                    </div>
                </div>
            </div>

            <script>
                document.getElementById('phone-search').addEventListener('input', function(e) {
                    let val = e.target.value.replace(/\D/g, '');
                    if (val.length > 10) val = val.substring(0, 10);
                    e.target.value = val;
                });
            </script>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;"><i class="fas fa-map-marker-alt" style="margin-right: 5px; color: var(--primary);"></i> Address</label>
                <textarea name="address" class="form-control" style="height: 100px;" placeholder="Full Address"></textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem;"><i class="fas fa-city" style="margin-right: 5px; color: var(--primary);"></i> State</label>
                <input type="text" name="state" class="form-control" placeholder="e.g. Maharashtra" value="Local">
            </div>




            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="<?= base_url('leads') ?>" class="btn" style="background: rgba(255, 255, 255, 0.05); color: white;">Cancel</a>
                <button type="submit" class="btn btn-primary">Save Lead</button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>
