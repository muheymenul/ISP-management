<?php
$page_title = 'Billing History';
require_once '_header.php';

$db  = getDB();
$cid = (int)($customer['id'] ?? 0);

$total_paid   = $db->query("SELECT SUM(amount) s FROM bills WHERE customer_id=$cid AND status='paid'")->fetch_assoc()['s'] ?? 0;
$total_due    = $db->query("SELECT SUM(amount) s FROM bills WHERE customer_id=$cid AND status!='paid'")->fetch_assoc()['s'] ?? 0;
$bills        = $db->query("SELECT * FROM bills WHERE customer_id=$cid ORDER BY id DESC");
?>

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-4"><div class="stat-card">
        <div class="stat-icon" style="background:rgba(0,196,138,.15);color:var(--success)"><i class="fas fa-check-circle"></i></div>
        <div class="stat-value" style="color:var(--success)">৳<?= number_format($total_paid,0) ?></div>
        <div class="stat-label">Total Paid</div>
    </div></div>
    <div class="col-md-4"><div class="stat-card">
        <div class="stat-icon" style="background:rgba(255,170,0,.15);color:var(--warning)"><i class="fas fa-clock"></i></div>
        <div class="stat-value" style="color:var(--warning)">৳<?= number_format($total_due,0) ?></div>
        <div class="stat-label">Outstanding Amount</div>
    </div></div>
    <div class="col-md-4"><div class="stat-card">
        <div class="stat-icon" style="background:rgba(15,98,254,.15);color:var(--primary)"><i class="fas fa-cube"></i></div>
        <div class="stat-value">৳<?= number_format($customer['monthly_bill'] ?? 0,0) ?></div>
        <div class="stat-label">Monthly Charge</div>
    </div></div>
</div>

<div class="data-card">
    <div class="data-card-header">
        <h6><i class="fas fa-file-invoice-dollar me-2 text-accent"></i>All Bills</h6>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Month</th><th>Amount</th><th>Due Date</th><th>Paid Date</th><th>Status</th><th>Invoice</th></tr></thead>
            <tbody>
            <?php while ($b = $bills->fetch_assoc()): ?>
                <tr>
                    <td><?= $b['bill_month'] ?></td>
                    <td style="font-weight:600">৳<?= number_format($b['amount'],0) ?></td>
                    <td><?= $b['due_date'] ?></td>
                    <td><?= $b['paid_date'] ?? '<span style="color:var(--text-dim)">-</span>' ?></td>
                    <td><span class="badge-status badge-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
                    <td>
                        <?php if ($b['status'] === 'paid'): ?>
                        <a href="../admin/invoice.php?id=<?= $b['id'] ?>" target="_blank" class="btn btn-sm btn-outline-light"><i class="fas fa-print me-1"></i>Print</a>
                        <?php else: ?>
                        <span style="font-size:.8rem;color:var(--text-dim)">Not paid</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $db->close(); require_once '_footer.php'; ?>
