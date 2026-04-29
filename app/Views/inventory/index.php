<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
    $stockThreshold = 5;
    $productLowStockCount = count(array_filter($products, static fn($p) => (int) ($p['stock'] ?? 0) < $stockThreshold));
    $rawLowStockCount = count(array_filter($raw_materials, static fn($r) => (int) ($r['stock'] ?? 0) < $stockThreshold));
    $totalRawStock = array_sum(array_map(static fn($r) => (int) ($r['stock'] ?? 0), $raw_materials));
    $stockColor = $productLowStockCount === 0 ? 'var(--success)' : 'var(--danger)';
    $rawStockColor = $rawLowStockCount === 0 ? '#0f766e' : '#d97706';
?>

<!-- 📦 SaaS KPI Section -->
<!-- 📦 SaaS KPI Section -->
<div class="kpi-grid">
    <div class="card kpi-card" id="kpi-products" onclick="$('#btn-products').click()" style="background: #ffffff !important; padding: 1.5rem !important; border-radius: 16px; border-left: 5px solid var(--primary) !important; cursor: pointer;">
        <div>
            <p class="kpi-title" style="color: var(--primary); font-weight: 800;">Catalog Size</p>
            <h3 class="kpi-value" style="color: var(--text-main);"><?= count($products) ?></h3>
            <p class="kpi-trend up" style="color: var(--success);"><i class="fas fa-layer-group"></i> Active products</p>
        </div>
        <div class="kpi-icon" style="background: rgba(99, 102, 241, 0.1); color: var(--primary);">
            <i class="fas fa-mobile-screen-button"></i>
        </div>
    </div>

    <div class="card kpi-card" id="kpi-raw" onclick="$('#btn-raw').click()" style="background: #ffffff !important; padding: 1.5rem !important; border-radius: 16px; border-left: 5px solid #8b5cf6 !important; display: none; cursor: pointer;">
        <div>
            <p class="kpi-title" style="color: #7c3aed; font-weight: 800;">Raw Materials</p>
            <h3 class="kpi-value" style="color: var(--text-main);"><?= count($raw_materials) ?></h3>
            <p class="kpi-trend up" style="color: var(--success);"><i class="fas fa-toolbox"></i> Component stock</p>
        </div>
        <div class="kpi-icon" style="background: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
            <i class="fas fa-microchip"></i>
        </div>
    </div>

    <div class="card kpi-card" id="kpi-raw-stock" onclick="$('#btn-raw').click()" style="background: #ffffff !important; padding: 1.5rem !important; border-radius: 16px; border-left: 5px solid <?= $rawStockColor ?> !important; display: none; cursor: pointer;">
        <div>
            <p class="kpi-title" style="color: <?= $rawStockColor ?>; font-weight: 800;">Stock Level</p>
            <h3 class="kpi-value" style="color: var(--text-main);"><?= number_format($totalRawStock) ?></h3>
            <?php if ($rawLowStockCount === 0): ?>
                <p class="kpi-trend up" style="color: <?= $rawStockColor ?>;"><i class="fas fa-warehouse"></i> Total units available</p>
            <?php else: ?>
                <p class="kpi-trend down" style="color: <?= $rawStockColor ?>;"><i class="fas fa-triangle-exclamation"></i> <?= $rawLowStockCount ?> materials below threshold</p>
            <?php endif; ?>
        </div>
        <div class="kpi-icon" style="background: <?= $rawLowStockCount === 0 ? 'rgba(15, 118, 110, 0.1)' : 'rgba(217, 119, 6, 0.1)' ?>; color: <?= $rawStockColor ?>;">
            <i class="fas <?= $rawLowStockCount === 0 ? 'fa-warehouse' : 'fa-gauge-high' ?>"></i>
        </div>
    </div>

    <div class="card kpi-card" id="kpi-health" onclick="$('#btn-products').click()" style="background: #ffffff !important; padding: 1.5rem !important; border-radius: 16px; border-left: 5px solid <?= $stockColor ?> !important; cursor: pointer;">
        <div>
            <p class="kpi-title" style="color: <?= $stockColor ?>; font-weight: 800;">Stock Health</p>
            <?php if ($productLowStockCount === 0): ?>
                <h3 class="kpi-value" style="color: var(--text-main);">Optimal</h3>
                <p class="kpi-trend up" style="color: var(--success);"><i class="fas fa-check-circle"></i> Monitoring active</p>
            <?php else: ?>
                <h3 class="kpi-value" style="color: var(--text-main);">Critical</h3>
                <p class="kpi-trend down" style="color: var(--danger);"><i class="fas fa-exclamation-circle"></i> <?= $productLowStockCount ?> items low stock</p>
            <?php endif; ?>
        </div>
        <div class="kpi-icon" style="background: <?= $productLowStockCount === 0 ? 'rgba(16, 185, 129, 0.1)' : 'rgba(239, 68, 68, 0.1)' ?>; color: <?= $stockColor ?>;">
            <i class="fas <?= $productLowStockCount === 0 ? 'fa-chart-pie' : 'fa-exclamation-triangle' ?>"></i>
        </div>
    </div>
</div>

<div class="card" style="margin-top: 1rem;">
    <div id="inventory-toggle-container" style="display: none; gap: 2rem; margin-bottom: 2rem; border-bottom: 2px solid var(--border-color); padding-bottom: 0.5rem;">
        <h4 id="btn-products" style="cursor: pointer; color: var(--primary); font-weight: 700; border-bottom: 2px solid var(--primary); margin-bottom: -0.7rem; padding-bottom: 0.6rem;">Finished Products</h4>
        <h4 id="btn-raw" style="cursor: pointer; color: var(--text-muted); font-weight: 700; padding-bottom: 0.6rem;">Raw Materials</h4>
    </div>



    <!-- Products Table -->
    <div id="products-table">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; gap: 1rem;">
            <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0;">Inventory of retail-ready electronics and mobile devices</p>
            <div style="display: flex; align-items: center; gap: 0.75rem; flex-shrink: 0;">
                <div style="position: relative;">
                    <input type="text" id="product-search" placeholder="Search records..." class="form-control" style="padding: 0.5rem 0.75rem; font-size: 0.85rem; width: 180px;">
                    <span id="product-search-clear" class="search-clear" style="display: none; position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #cbd5e1; font-size: 1.1rem; transition: color 0.2s;"><i class="fas fa-times"></i></span>
                </div>
                <button class="btn btn-primary btn-sm" onclick="createProduct()"><i class="fas fa-plus"></i> Add Product</button>
            </div>
        </div>

        <div class="table-container" style="margin-top: 0.5rem;">
            <table class="datatable">
                <thead>
                    <tr>
                        <th><i class="fas fa-box-open" style="margin-right: 5px; color: var(--primary);"></i> Product Details</th>
                        <th><i class="fas fa-barcode" style="margin-right: 5px; color: var(--primary);"></i> HSN Code</th>
                        <th><i class="fas fa-tags" style="margin-right: 5px; color: var(--primary);"></i> Sale Price</th>
                        <th><i class="fas fa-cubes" style="margin-right: 5px; color: var(--primary);"></i> Available Stock</th>
                        <th><i class="fas fa-spinner" style="margin-right: 5px; color: var(--primary);"></i> Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($products as $p): ?>
                    <tr class="<?= $p['stock'] < 5 ? 'low-stock-row' : '' ?>">
                        <td>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <?php if(!empty($p['image'])): ?>
                                    <img src="<?= base_url('uploads/products/'.$p['image']) ?>" 
                                         style="width: 40px; height: 40px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border-color); cursor: pointer; transition: 0.2s;" 
                                         onclick="previewImage('<?= base_url('uploads/products/'.$p['image']) ?>', '<?= htmlspecialchars($p['name'], ENT_QUOTES) ?>')"
                                         onmouseover="this.style.transform='scale(1.1)'" 
                                         onmouseout="this.style.transform='scale(1)'">
                                <?php else: ?>
                                    <div style="width: 40px; height: 40px; border-radius: 8px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; color: #cbd5e1;"><i class="fas fa-box"></i></div>
                                <?php endif; ?>
                                <div style="font-weight: 700;"><?= $p['name'] ?></div>
                            </div>
                        </td>
                        <td><?= $p['hsn_code'] ?></td>
                        <td><div style="font-weight: 600;">₹<?= number_format($p['price'], 2) ?></div></td>
                        <td style="font-weight: 700;"><?= $p['stock'] ?></td>
                        <td>
                            <?php if($p['stock'] < 5): ?>
                                <span class="badge" style="background: #fee2e2; color: #991b1b; font-weight: 700;">LOW</span>
                            <?php else: ?>
                                <span class="badge" style="background: #dcfce7; color: #166534; font-weight: 700;">GOOD</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button class="btn-action-edit" onclick='editProduct(<?= json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                <i class="fas fa-pen"></i> Edit
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Raw Materials Table -->
    <div id="raw-table" style="display: none;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; gap: 1rem;">
            <p style="color: var(--text-muted); font-size: 0.85rem; margin: 0;">Warehouse stock for service and packaging components</p>
            <div style="display: flex; align-items: center; gap: 0.75rem; flex-shrink: 0;">
                <div style="position: relative;">
                    <input type="text" id="material-search" placeholder="Search records..." class="form-control" style="padding: 0.5rem 0.75rem; font-size: 0.85rem; width: 180px;">
                    <span id="material-search-clear" class="search-clear" style="display: none; position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #cbd5e1; font-size: 1.1rem; transition: color 0.2s;"><i class="fas fa-times"></i></span>
                </div>
                <button class="btn btn-primary btn-sm" onclick="$('#materialModal').show()"><i class="fas fa-plus"></i> Add Material</button>
            </div>
        </div>
        <div class="table-container" style="margin-top: 0.5rem;">
            <table class="datatable">
                <thead>
                    <tr>
                        <th><i class="fas fa-layer-group" style="margin-right: 5px; color: var(--primary);"></i> Material Name</th>
                        <th><i class="fas fa-boxes-stacked" style="margin-right: 5px; color: var(--primary);"></i> Current Quantity</th>
                        <th><i class="fas fa-calendar-check" style="margin-right: 5px; color: var(--primary);"></i> Last Verified</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($raw_materials as $r): ?>
                    <tr class="<?= $r['stock'] < 5 ? 'low-stock-row' : '' ?>">
                        <td style="font-weight: 600;"><?= $r['name'] ?></td>
                        <td style="font-weight: 700;"><?= $r['stock'] ?></td>
                        <td style="color: var(--text-muted);"><?= date('d M, Y', strtotime($r['updated_at'])) ?></td>
                        <td>
                            <button class="btn-action-edit" onclick='editMaterial(<?= json_encode($r, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                <i class="fas fa-sync-alt"></i> Update
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Overlay Styling -->
<style>
    .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(8px); }
    .low-stock-row { background: #fff5f5 !important; }
    .low-stock-row:hover { background: #fee2e2 !important; }
</style>

<!-- MODAL: ADD/EDIT PRODUCT -->
<div id="productModal" class="modal">
    <div class="card" style="max-width: 500px; margin: 5% auto; padding: 2.5rem; max-height: 90vh; overflow-y: auto;">
        <h3 id="product-modal-title" style="margin-bottom: 2rem; font-weight: 800;">Catalog New Product</h3>
        <form action="<?= base_url('inventory/product/store') ?>" id="product-form" method="post" class="no-confirm">
            <?= csrf_field() ?>
            <input type="hidden" name="id" id="prod_id" value="">
            
            <div class="form-group" style="text-align: center; margin-bottom: 1.5rem;">
                <div style="width: 120px; height: 120px; background: #f8fafc; border-radius: 12px; margin: 0 auto 10px auto; overflow: hidden; position: relative; border: 2px dashed #cbd5e1;">
                    <img id="product-img-preview" src="" style="width: 100%; height: 100%; object-fit: cover; display: none;">
                    <i class="fas fa-camera" id="product-img-icon" style="font-size: 2.5rem; color: #cbd5e1; line-height: 120px;"></i>
                </div>
                <label class="btn btn-sm" style="background: #e2e8f0; color: #475569; cursor: pointer; font-weight: 600;">
                    <i class="fas fa-upload"></i> Choose Photo
                    <input type="file" id="product_upload" accept="image/*" style="display: none;">
                </label>
                <input type="hidden" name="image_base64" id="image_base64">
            </div>

            <div class="form-group">
                <label><i class="fas fa-mobile-alt" style="margin-right: 5px; color: var(--primary);"></i> Product Model Name</label>
                <input type="text" name="name" id="prod_name" class="form-control" placeholder="e.g. iPhone 15" required>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label><i class="fas fa-barcode" style="margin-right: 5px; color: var(--primary);"></i> HSN Code</label>
                    <input type="text" name="hsn_code" id="prod_hsn" class="form-control" placeholder="8517">
                </div>
                <div class="form-group">
                    <label><i class="fas fa-cubes" style="margin-right: 5px; color: var(--primary);"></i> Initial Stock</label>
                    <input type="number" name="stock" id="prod_stock" class="form-control" value="0" required>
                </div>
            </div>
            <div class="form-group" style="margin-bottom: 2rem;">
                <label><i class="fas fa-tags" style="margin-right: 5px; color: var(--primary);"></i> Unit Retail Price (₹)</label>
                <input type="number" name="price" id="prod_price" class="form-control" placeholder="79900" required>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="button" class="btn" style="flex: 1; background: #f1f5f9;" onclick="$('#productModal').hide()">Cancel</button>
                <button type="submit" class="btn btn-primary" style="flex: 2;">Save Product</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: ADD MATERIAL -->
<div id="materialModal" class="modal">
    <div class="card" style="max-width: 500px; margin: 10% auto; padding: 2.5rem;">
        <h3 id="material-modal-title" style="margin-bottom: 2rem; font-weight: 800;">Register Raw Material</h3>
        <form action="<?= base_url('inventory/material/store') ?>" id="material-form" method="post" class="no-confirm">
            <?= csrf_field() ?>
            <div class="form-group">
                <label><i class="fas fa-layer-group" style="margin-right: 5px; color: var(--primary);"></i> Material/Part Name</label>
                <input type="text" name="name" id="mat_name" class="form-control" placeholder="e.g. Type-C Charger" required>
            </div>
            <div class="form-group" style="margin-bottom: 2rem;">
                <label><i class="fas fa-toolbox" style="margin-right: 5px; color: var(--primary);"></i> Opening Stock Quantity</label>
                <input type="number" name="stock" id="mat_stock" class="form-control" value="0" required>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="button" class="btn" style="flex: 1; background: #f1f5f9;" onclick="$('#materialModal').hide()">Cancel</button>
                <button type="submit" class="btn btn-primary" style="flex: 2;">Save Material</button>
            </div>
        </form>
    </div>
</div>

<!-- Cropper Modal -->
<div id="cropperModal" style="display:none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(15, 23, 42, 0.7); backdrop-filter: blur(8px);">
    <div style="background-color: #fefefe; margin: 5% auto; padding: 20px; border-radius: 20px; width: 450px; max-width: 90%;">
        <h3 style="margin-top: 0; display: flex; justify-content: space-between; align-items: center;">Crop Image <span class="close-crop" style="cursor: pointer;">&times;</span></h3>
        <div style="width: 100%; height: 350px; background: #eee; margin-bottom: 20px;"><img id="image-to-crop" style="max-width: 100%;"></div>
        <div style="display: flex; justify-content: flex-end; gap: 10px;">
            <button type="button" class="btn btn-cancel-crop" style="background: #f1f5f9;">Cancel</button>
            <button type="button" id="crop-btn" class="btn btn-primary">Crop & Apply</button>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
    $(document).ready(function() {
        // Handle view switching based on URL parameter
        const urlParams = new URLSearchParams(window.location.search);
        const type = urlParams.get('type');

        if (type === 'raw') {
            $('#products-table').hide(); 
            $('#raw-table').show();
            $('#kpi-products').hide();
            $('#kpi-health').hide();
            $('#kpi-raw').show();
            $('#kpi-raw-stock').show();
            $('.top-header h3').text('Raw Materials Inventory');
        } else {
            $('#products-table').show(); 
            $('#raw-table').hide();
            $('#kpi-products').show();
            $('#kpi-health').show();
            $('#kpi-raw').hide();
            $('#kpi-raw-stock').hide();
            $('.top-header h3').text('Finished Products Inventory');
        }

        $('#btn-products').click(function() {
            $('#products-table').show(); $('#raw-table').hide();
            $('#kpi-products').show();
            $('#kpi-health').show();
            $('#kpi-raw').hide();
            $('#kpi-raw-stock').hide();
            $('.top-header h3').text('Finished Products Inventory');
            $(this).css({'color': 'var(--primary)', 'border-bottom': '2px solid var(--primary)'});
            $('#btn-raw').css({'color': 'var(--text-muted)', 'border-bottom': 'none'});
        });
        $('#btn-raw').click(function() {
            $('#products-table').hide(); $('#raw-table').show();
            $('#kpi-products').hide();
            $('#kpi-health').hide();
            $('#kpi-raw').show();
            $('#kpi-raw-stock').show();
            $('.top-header h3').text('Raw Materials Inventory');
            $(this).css({'color': 'var(--primary)', 'border-bottom': '2px solid var(--primary)'});
            $('#btn-products').css({'color': 'var(--text-muted)', 'border-bottom': 'none'});
        });
    });

    // Search functionality for products
    $('#product-search').on('keyup', function() {
        let table = $('#products-table table.datatable').DataTable();
        table.search($(this).val()).draw();
        
        // Show/hide clear button
        if($(this).val().length > 0) {
            $('#product-search-clear').show();
        } else {
            $('#product-search-clear').hide();
        }
    });

    // Clear product search
    $('#product-search-clear').on('click', function() {
        $('#product-search').val('').focus();
        let table = $('#products-table table.datatable').DataTable();
        table.search('').draw();
        $(this).hide();
    });

    // Search functionality for materials
    $('#material-search').on('keyup', function() {
        let table = $('#raw-table table.datatable').DataTable();
        table.search($(this).val()).draw();
        
        // Show/hide clear button
        if($(this).val().length > 0) {
            $('#material-search-clear').show();
        } else {
            $('#material-search-clear').hide();
        }
    });

    // Clear material search
    $('#material-search-clear').on('click', function() {
        $('#material-search').val('').focus();
        let table = $('#raw-table table.datatable').DataTable();
        table.search('').draw();
        $(this).hide();
    });

    // Hover effect for clear button
    $('.search-clear').hover(
        function() { $(this).css('color', '#64748b'); },
        function() { $(this).css('color', '#cbd5e1'); }
    );
    
    $(document).keydown(function(e) { if (e.keyCode == 27) { $(".modal").hide(); $('#cropperModal').hide(); } });

    let cropper;
    const imageToCrop = document.getElementById('image-to-crop');
    const cropperModal = $('#cropperModal');

    $('#product_upload').on('change', function(e) {
        const files = e.target.files;
        if (files && files.length > 0) {
            const reader = new FileReader();
            reader.onload = function(event) {
                imageToCrop.src = event.target.result;
                cropperModal.show();
                if (cropper) cropper.destroy();
                cropper = new Cropper(imageToCrop, {
                    aspectRatio: 1, viewMode: 2, autoCropArea: 1
                });
            };
            reader.readAsDataURL(files[0]);
        }
    });

    $('.close-crop, .btn-cancel-crop').on('click', function() {
        cropperModal.hide();
        $('#product_upload').val('');
    });

    $('#crop-btn').on('click', function() {
        if (!cropper) return;
        const canvas = cropper.getCroppedCanvas({ width: 400, height: 400 });
        const base64Image = canvas.toDataURL('image/jpeg');
        $('#product-img-preview').attr('src', base64Image).show();
        $('#product-img-icon').hide();
        $('#image_base64').val(base64Image);
        cropperModal.hide();
    });

    function createProduct() {
        $('#product-form').attr('action', "<?= base_url('inventory/product/store') ?>");
        $('#product-modal-title').text('Catalog New Product');
        $('#prod_id').val('');
        $('#prod_name').val('');
        $('#prod_hsn').val('');
        $('#prod_stock').val('0');
        $('#prod_price').val('');
        $('#image_base64').val('');
        $('#product-img-preview').hide().attr('src', '');
        $('#product-img-icon').show();
        $('#productModal').show();
    }

    function editProduct(product) {
        $('#product-form').attr('action', "<?= base_url('inventory/product/update') ?>/" + product.id);
        $('#product-modal-title').text('Update Product Details');
        $('#prod_id').val(product.id);
        $('#prod_name').val(product.name);
        $('#prod_hsn').val(product.hsn_code);
        $('#prod_stock').val(product.stock);
        $('#prod_price').val(product.price);
        $('#image_base64').val('');
        
        if (product.image) {
            $('#product-img-preview').show().attr('src', "<?= base_url('uploads/products') ?>/" + product.image);
            $('#product-img-icon').hide();
        } else {
            $('#product-img-preview').hide().attr('src', '');
            $('#product-img-icon').show();
        }
        
        $('#productModal').show();
    }

    function createMaterial() {
        $('#material-form').attr('action', "<?= base_url('inventory/material/store') ?>");
        $('#material-modal-title').text('Register Raw Material');
        $('#mat_name').val('');
        $('#mat_stock').val('0');
        $('#materialModal').show();
    }

    function editMaterial(material) {
        $('#material-form').attr('action', "<?= base_url('inventory/material/update') ?>/" + material.id);
        $('#material-modal-title').text('Update Material Stock');
        $('#mat_name').val(material.name);
        $('#mat_stock').val(material.stock);
        $('#materialModal').show();
    }

    function previewImage(url, title) {
        Swal.fire({
            title: title,
            imageUrl: url,
            imageAlt: title,
            imageWidth: 400,
            showConfirmButton: false,
            showCloseButton: true,
            padding: '2em',
            backdrop: `rgba(0,0,0,0.8)`
        });
    }
</script>
<?= $this->endSection() ?>
