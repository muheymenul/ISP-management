<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - NetWave ISP</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fff; color: #333; margin: 0; padding: 20px; }
        .invoice { max-width: 700px; margin: 0 auto; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden; }
        .inv-header { background: #0f62fe; color: white; padding: 30px; display: flex; justify-content: space-between; align-items: flex-start; }
        .brand { font-size: 1.5rem; font-weight: 800; }
        .brand small { display: block; font-size: .8rem; font-weight: 400; opacity: .8; }
        .inv-title { font-size: 1.2rem; font-weight: 700; text-align: right; }
        .inv-num { font-size: .85rem; opacity: .8; }
        .inv-body { padding: 30px; }
        .info-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px; }
        .info-box h6 { color: #888; font-size: .75rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
        .info-box p { margin: 3px 0; font-size: .9rem; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        thead { background: #f5f7ff; }
        th { text-align: left; padding: 12px 15px; font-size: .8rem; text-transform: uppercase; color: #666; }
        td { padding: 12px 15px; border-bottom: 1px solid #f0f0f0; font-size: .9rem; }
        .total-row td { font-weight: 700; font-size: 1rem; }
        .status-paid { background: #e6fff4; color: #00a86b; padding: 4px 12px; border-radius: 6px; font-size: .8rem; font-weight: 700; }
        .status-unpaid { background: #fff8e6; color: #e07b00; padding: 4px 12px; border-radius: 6px; font-size: .8rem; font-weight: 700; }
        .inv-footer { background: #f5f7ff; padding: 20px 30px; text-align: center; font-size: .85rem; color: #666; border-top: 1px solid #e0e0e0; }
        .print-btn { text-align: center; margin: 20px 0; }
        .print-btn button { background: #0f62fe; color: white; border: none; padding: 10px 30px; border-radius: 8px; cursor: pointer; font-size: .9rem; }
        @media print { .print-btn { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
<?php
require_once '../config.php';
$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$bill = $db->query("SELECT b.*, c.name, c.customer_code, c.phone, c.email, c.address, p.name as pkg_name, p.speed FROM bills b JOIN customers c ON b.customer_id=c.id LEFT JOIN packages p ON c.package_id=p.id WHERE b.id=$id")->fetch_assoc();
if (!$bill) { echo "<p>Invoice not found.</p>"; exit(); }
?>

<div class="print-btn"><button onclick="window.print()">🖨 Print Invoice</button> <button onclick="window.close()" style="background:#666;margin-left:10px">Close</button></div>

<div class="invoice">
    <div class="inv-header">
        <div>
            <div class="brand">📡 NetWave ISP<small>Dhaka, Bangladesh • 01800-000000</small></div>
        </div>
        <div class="text-right">
            <div class="inv-title">INVOICE</div>
            <div class="inv-num">#INV-<?= str_pad($bill['id'], 5, '0', STR_PAD_LEFT) ?></div>
            <div class="inv-num">Generated: <?= date('d M Y') ?></div>
        </div>
    </div>

    <div class="inv-body">
        <div class="info-row">
            <div class="info-box">
                <h6>Bill To</h6>
                <p><strong><?= htmlspecialchars($bill['name']) ?></strong></p>
                <p>ID: <?= $bill['customer_code'] ?></p>
                <p><?= htmlspecialchars($bill['phone']) ?></p>
                <p><?= htmlspecialchars($bill['email']) ?></p>
                <p><?= htmlspecialchars($bill['address']) ?></p>
            </div>
            <div class="info-box">
                <h6>Invoice Details</h6>
                <p>Month: <strong><?= $bill['bill_month'] ?></strong></p>
                <p>Due Date: <?= $bill['due_date'] ?></p>
                <p>Package: <?= htmlspecialchars($bill['pkg_name']) ?></p>
                <p>Speed: <?= $bill['speed'] ?></p>
                <p>Status: <span class="status-<?= $bill['status'] ?>"><?= ucfirst($bill['status']) ?></span></p>
            </div>
        </div>

        <table>
            <thead><tr><th>Description</th><th>Period</th><th>Amount</th></tr></thead>
            <tbody>
                <tr>
                    <td><?= htmlspecialchars($bill['pkg_name']) ?> Internet Package (<?= $bill['speed'] ?>)</td>
                    <td><?= $bill['bill_month'] ?></td>
                    <td>৳<?= number_format($bill['amount'], 2) ?></td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align:right;color:#666">Service Tax (0%)</td>
                    <td>৳0.00</td>
                </tr>
                <tr class="total-row" style="background:#f5f7ff">
                    <td colspan="2" style="text-align:right">Total Due</td>
                    <td style="color:#0f62fe">৳<?= number_format($bill['amount'], 2) ?></td>
                </tr>
            </tbody>
        </table>

        <?php if($bill['status'] === 'paid'): ?>
        <div style="text-align:center;padding:20px 0;color:#00a86b;font-weight:700;font-size:1.1rem">
            ✅ PAID ON <?= $bill['paid_date'] ?>
        </div>
        <?php endif; ?>
    </div>

    <div class="inv-footer">
        Thank you for choosing NetWave ISP! | support@netwave.com | 01800-000000
        <br><small>This is a computer-generated invoice. University Demo Project.</small>
    </div>
</div>
<?php $db->close(); ?>
</body>
</html>
