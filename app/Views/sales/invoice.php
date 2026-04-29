<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tax Invoice - <?= $invoice['sale_id'] ?></title>
    <style>
        body { font-family: 'Inter', sans-serif; color: #1e293b; line-height: 1.6; padding: 40px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #e2e8f0; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px; }
        .shop-name { font-size: 24px; font-weight: 900; color: #6366f1; margin: 0; }
        .invoice-title { font-size: 32px; font-weight: 800; color: #0f172a; margin: 0; text-transform: uppercase; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; margin-bottom: 40px; }
        .section-title { font-size: 12px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 10px; border-bottom: 1px solid #e2e8f0; padding-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 40px; }
        th { text-align: left; background: #f8fafc; padding: 12px; font-size: 13px; font-weight: 700; text-transform: uppercase; }
        td { padding: 12px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
        .totals { float: right; width: 300px; }
        .total-row { display: flex; justify-content: space-between; padding: 8px 0; }
        .grand-total { border-top: 2px solid #6366f1; margin-top: 10px; padding-top: 15px; font-size: 20px; font-weight: 800; color: #6366f1; }
        .footer { margin-top: 60px; text-align: center; font-size: 12px; color: #94a3b8; }
        .qr-section { margin-top: 40px; text-align: right; }
        @media print { .no-print { display: none; } body { padding: 0; } .invoice-box { border: none; box-shadow: none; } }
    </style>
</head>
<body>

<div class="no-print" style="max-width: 800px; margin: 0 auto 20px auto; text-align: right;">
    <button onclick="window.print()" style="padding: 10px 20px; background: #6366f1; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 700;">Print Invoice</button>
</div>

<div class="invoice-box">
    <div class="header">
        <div>
            <h1 class="shop-name"><?= $shop['shop_name'] ?></h1>
            <p style="font-size: 13px; margin: 5px 0;">
                <?= $shop['address'] ?><br>
                GSTIN: <strong><?= $shop['gst_in'] ?></strong><br>
                Phone: <?= $shop['phone'] ?>
            </p>
        </div>
        <div style="text-align: right;">
            <h2 class="invoice-title">Tax Invoice</h2>
            <p style="font-size: 14px; color: #64748b;">
                Invoice No: <strong><?= $invoice['invoice_no'] ?></strong><br>
                Date: <?= date('d M, Y', strtotime($invoice['invoice_date'])) ?>
            </p>
        </div>
    </div>

    <div class="grid">
        <div>
            <p class="section-title">Bill To</p>
            <p style="margin: 0; font-weight: 700; font-size: 16px;"><?= $customer['customer_name'] ?></p>
            <p style="margin: 5px 0; font-size: 13px;">
                <?= $customer['address'] ?><br>
                <?= $customer['state'] ?><br>
                Contact: <?= $customer['phone'] ?>
            </p>
        </div>
        <div style="text-align: right;">
            <p class="section-title">Payment Details</p>
            <p style="margin: 0; font-size: 14px;">Total Amount: ₹<?= number_format($invoice['grand_total'], 2) ?></p>
            <p style="margin: 5px 0; font-size: 14px;">Tax Inclusive (GST)</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>HSN</th>
                <th style="text-align: right;">Qty</th>
                <th style="text-align: right;">Unit Price</th>
                <th style="text-align: right;">GST %</th>
                <th style="text-align: right;">GST Amt</th>
                <th style="text-align: right;">Amount</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item): ?>
            <tr>
                <td style="font-weight: 700;"><?= $item['product_name'] ?></td>
                <td><?= $item['hsn_code'] ?></td>
                <td style="text-align: right;"><?= $item['quantity'] ?></td>
                <td style="text-align: right;">₹<?= number_format($item['unit_price'], 2) ?></td>
                <td style="text-align: right;"><?= $item['tax_rate'] ?>%</td>
                <td style="text-align: right;">₹<?= number_format($item['tax_amount'], 2) ?></td>
                <td style="text-align: right;">₹<?= number_format($item['total'], 2) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="overflow: auto;">
        <div class="qr-section" style="float: left;">
            <img src="<?= $invoice['qr_code'] ?>" alt="Verification QR" style="width: 100px; height: 100px;">
            <p style="font-size: 10px; color: #94a3b8; text-align: left; margin-top: 5px;">Scan to verify invoice</p>
        </div>
        
        <div class="totals">
            <div class="total-row">
                <span>Subtotal</span>
                <span>₹<?= number_format($invoice['grand_total'] - $invoice['total_tax'], 2) ?></span>
            </div>
            <?php if($invoice['cgst'] > 0): ?>
            <div class="total-row">
                <span>CGST</span>
                <span>₹<?= number_format($invoice['cgst'], 2) ?></span>
            </div>
            <div class="total-row">
                <span>SGST</span>
                <span>₹<?= number_format($invoice['sgst'], 2) ?></span>
            </div>
            <?php endif; ?>
            <?php if($invoice['igst'] > 0): ?>
            <div class="total-row">
                <span>IGST</span>
                <span>₹<?= number_format($invoice['igst'], 2) ?></span>
            </div>
            <?php endif; ?>
            <div class="total-row grand-total">
                <span>Grand Total</span>
                <span>₹<?= number_format($invoice['grand_total'], 2) ?></span>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>Thank you for shopping with <?= $shop['shop_name'] ?>!</p>
        <p style="margin-top: 10px; font-style: italic;">This is a computer generated invoice and does not require a signature.</p>
    </div>
</div>

<script>
    // window.print();
</script>
</body>
</html>
