<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Verification - <?= $sale['invoice_no'] ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #6366f1; --bg: #f8fafc; --card: #ffffff; --text: #1e293b; --muted: #64748b; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text); margin: 0; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; }
        .verify-card { background: var(--card); border-radius: 24px; padding: 30px; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); text-align: center; }
        .success-icon { width: 60px; height: 60px; background: #dcfce7; color: #166534; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto; font-size: 24px; }
        h2 { margin: 0; font-weight: 800; font-size: 1.5rem; }
        .invoice-id { color: var(--primary); font-weight: 700; margin-top: 5px; }
        .details-grid { text-align: left; margin-top: 30px; border-top: 1px dashed #e2e8f0; padding-top: 20px; }
        .item-row { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; padding: 10px; border-radius: 12px; background: #f1f5f9; }
        .item-img { width: 60px; height: 60px; border-radius: 8px; object-fit: cover; background: #fff; }
        .item-info { flex: 1; }
        .item-name { font-weight: 700; font-size: 0.95rem; display: block; }
        .item-meta { font-size: 0.8rem; color: var(--muted); }
        .price { font-weight: 700; color: var(--primary); }
        .shop-info { margin-top: 30px; font-size: 0.85rem; color: var(--muted); }
    </style>
</head>
<body>

<div class="container">
    <div class="verify-card">
        <div class="success-icon"><i class="fas fa-check-circle"></i></div>
        <h2>Verified Invoice</h2>
        <div class="invoice-id"><?= $sale['invoice_no'] ?></div>
        
        <div class="details-grid">
            <p style="font-weight: 600; margin-bottom: 15px; font-size: 0.9rem; text-transform: uppercase; color: var(--muted);">Purchased Items</p>
            
            <?php foreach($items as $item): ?>
            <div class="item-row">
                <?php if(!empty($item['product_image'])): ?>
                    <img src="<?= base_url('uploads/products/'.$item['product_image']) ?>" class="item-img">
                <?php else: ?>
                    <div class="item-img" style="display:flex; align-items:center; justify-content:center; color:#cbd5e1;"><i class="fas fa-box"></i></div>
                <?php endif; ?>
                <div class="item-info">
                    <span class="item-name"><?= $item['product_name'] ?></span>
                    <span class="item-meta">Qty: <?= $item['quantity'] ?> | Price: ₹<?= number_format($item['unit_price'], 2) ?></span>
                </div>
                <div class="price">
                    ₹<?= number_format($item['total'], 2) ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #f1f5f9; text-align: left;">
            <div style="font-size: 0.8rem; color: var(--muted);">CUSTOMER</div>
            <div style="font-weight: 700;"><?= $customer['customer_name'] ?></div>
            <div style="font-size: 0.8rem; color: var(--muted); margin-top: 5px;">DATE</div>
            <div style="font-weight: 700;"><?= date('d M, Y', strtotime($invoice['invoice_date'])) ?></div>
        </div>

        <div class="shop-info">
            Issued by <strong><?= $shop['shop_name'] ?></strong><br>
            <?= $shop['address'] ?>
        </div>
    </div>
</div>

</body>
</html>
