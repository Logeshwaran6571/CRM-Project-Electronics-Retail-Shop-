<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<style>
    @keyframes floatSticker {
        0% { transform: translateY(0px) rotate(0deg); box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15); }
        50% { transform: translateY(-15px) rotate(1.5deg); box-shadow: 0 25px 40px rgba(0, 0, 0, 0.1); }
        100% { transform: translateY(0px) rotate(0deg); box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15); }
    }
    
    .sticker-wrapper {
        border-radius: 24px;
        background: linear-gradient(135deg, #ffffff, #f8fafc);
        padding: 3rem 2rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        position: relative;
        overflow: hidden;
        animation: floatSticker 5s ease-in-out infinite;
        color: #1e293b;
        border: 1px solid rgba(0, 0, 0, 0.05);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
    }
    
    /* White corner folds to make it look like a physical sticker peeled slightly */
    .sticker-wrapper::before {
        content: '';
        position: absolute;
        top: -15px;
        right: -15px;
        width: 50px;
        height: 50px;
        background: var(--bg-main);
        transform: rotate(45deg);
        z-index: 2;
    }
    .sticker-wrapper::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 25px;
        height: 25px;
        background: rgba(255,255,255,0.4);
        border-bottom-left-radius: 8px;
        box-shadow: -2px 2px 6px rgba(0,0,0,0.3);
        z-index: 2;
        backdrop-filter: blur(4px);
    }

    .sticker-bg-element {
        position: absolute;
        font-size: 20rem;
        color: rgba(99, 102, 241, 0.04);
        transform: rotate(-15deg);
        z-index: 0;
        bottom: -50px;
        left: -30px;
        pointer-events: none;
    }
    
    .settings-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 2.5rem;
        width: 100%;
        margin: 0;
        align-items: stretch;
    }
    @media(min-width: 900px) {
        .settings-grid {
            grid-template-columns: 1.2fr 0.8fr;
        }
    }
</style>

<div class="settings-grid">
    <div class="card" style="display: flex; flex-direction: column; justify-content: center;">
        <h3 style="margin-bottom: 2rem; font-weight: 800; letter-spacing: -0.5px;">Shop Configuration & GST Details</h3>



        <form action="<?= base_url('settings/update') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label><i class="fas fa-store" style="margin-right: 5px; color: var(--primary);"></i> Registered Shop Name</label>
                <input type="text" name="shop_name" class="form-control" value="<?= $shop['shop_name'] ?>" required>
            </div>

            <div class="form-group">
                <label><i class="fas fa-map-location-dot" style="margin-right: 5px; color: var(--primary);"></i> Business Address (For Invoices)</label>
                <textarea name="address" class="form-control" style="height: 100px; resize: none;"><?= $shop['address'] ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label><i class="fas fa-phone-flip" style="margin-right: 5px; color: var(--primary);"></i> Official Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="<?= $shop['phone'] ?>" maxlength="10" oninput="this.value = this.value.replace(/\D/g, '').substring(0, 10);">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-city" style="margin-right: 5px; color: var(--primary);"></i> State (for Taxation Logic)</label>
                    <input type="text" name="state" class="form-control" value="<?= $shop['state'] ?>">
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 2.5rem;">
                <label><i class="fas fa-id-card" style="margin-right: 5px; color: var(--primary);"></i> GSTIN Number</label>
                <input type="text" name="gst_in" class="form-control" value="<?= $shop['gst_in'] ?>" placeholder="e.g. 22AAAAA0000A1Z5">
            </div>

            <div style="display: flex; justify-content: flex-end;">
                <button type="submit" class="btn btn-primary" style="padding: 1rem 3rem;">Save Business Profile</button>
            </div>
        </form>
    </div>

    <!-- RIGHT LOGO STICKER CONTAINER -->
    <div class="sticker-wrapper">
        <i class="fas fa-microchip sticker-bg-element"></i>
        
        <div style="z-index: 1; display: flex; flex-direction: column; align-items: center; width: 100%;">
            <div style="width: 80px; height: 80px; border-radius: 20px; background: rgba(99, 102, 241, 0.1); border: 2px solid rgba(99, 102, 241, 0.2); display: flex; align-items: center; justify-content: center; margin-bottom: 2rem; box-shadow: 0 10px 25px rgba(99, 102, 241, 0.15);">
                <i class="fas fa-store" style="font-size: 3rem; color: #6366f1;"></i>
            </div>
            
            <h2 style="font-weight: 900; font-size: 2.2rem; line-height: 1.1; margin-bottom: 0.5rem; letter-spacing: -1px; color: #0f172a; text-shadow: 0 2px 4px rgba(0,0,0,0.05);">LOGESHWARAN</h2>
            <div style="width: 50px; height: 4px; background: #6366f1; border-radius: 2px; margin-bottom: 1rem;"></div>
            <h3 style="font-weight: 700; font-size: 1rem; color: #64748b; margin-bottom: 4rem; letter-spacing: 2px; text-align: center;">ELECTRONICS & MOBILES</h3>
            
            <div style="display: flex; gap: 1rem; width: 100%; justify-content: space-between; background: rgba(255, 255, 255, 0.8); padding: 1.5rem; border-radius: 16px; border: 1px solid rgba(0, 0, 0, 0.05); box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);">
                <div style="text-align: center; flex: 1;">
                    <i class="fas fa-mobile-screen-button" style="font-size: 1.5rem; margin-bottom: 0.5rem; color: #64748b;"></i>
                    <div style="font-size: 0.7rem; font-weight: 800; color: #475569; text-transform: uppercase;">Smartphones</div>
                </div>
                <div style="width: 1px; background: rgba(0, 0, 0, 0.06);"></div>
                <div style="text-align: center; flex: 1;">
                    <i class="fas fa-laptop" style="font-size: 1.5rem; margin-bottom: 0.5rem; color: #64748b;"></i>
                    <div style="font-size: 0.7rem; font-weight: 800; color: #475569; text-transform: uppercase;">Computing</div>
                </div>
                <div style="width: 1px; background: rgba(0, 0, 0, 0.06);"></div>
                <div style="text-align: center; flex: 1;">
                    <i class="fas fa-headphones" style="font-size: 1.5rem; margin-bottom: 0.5rem; color: #64748b;"></i>
                    <div style="font-size: 0.7rem; font-weight: 800; color: #475569; text-transform: uppercase;">Accessories</div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
