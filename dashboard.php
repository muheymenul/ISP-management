<?php
$page_title = 'My Dashboard';
require_once '_header.php';

$db  = getDB();
$cid = (int)($customer['id'] ?? 0);

$paid_bills   = $db->query("SELECT COUNT(*) c FROM bills WHERE customer_id=$cid AND status='paid'")->fetch_assoc()['c'];
$unpaid_bills = $db->query("SELECT COUNT(*) c FROM bills WHERE customer_id=$cid AND status='unpaid'")->fetch_assoc()['c'];
$total_paid   = $db->query("SELECT SUM(amount) s FROM bills WHERE customer_id=$cid AND status='paid'")->fetch_assoc()['s'] ?? 0;
$open_tickets = $db->query("SELECT COUNT(*) c FROM tickets WHERE customer_id=$cid AND status!='solved'")->fetch_assoc()['c'];

$recent_bills  = $db->query("SELECT * FROM bills WHERE customer_id=$cid ORDER BY id DESC LIMIT 5");
$recent_tickets= $db->query("SELECT * FROM tickets WHERE customer_id=$cid ORDER BY id DESC LIMIT 3");
?>

<!-- WELCOME BANNER -->
<div style="background:linear-gradient(135deg,rgba(15,98,254,.2),rgba(0,212,255,.1));border:1px solid rgba(15,98,254,.3);border-radius:16px;padding:22px 26px;margin-bottom:26px">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 style="margin-bottom:4px">Welcome back, <?= htmlspecialchars(explode(' ',$_SESSION['user_name'])[0]) ?>! 👋</h4>
            <p style="color:var(--text-dim);margin:0;font-size:.9rem">
                Customer ID: <span style="color:var(--accent);font-weight:600"><?= $customer['customer_code'] ?? 'N/A' ?></span>
                &nbsp;•&nbsp; Status: <span class="badge-status badge-<?= $customer['status'] ?? 'inactive' ?>"><?= ucfirst($customer['status'] ?? 'N/A') ?></span>
            </p>
        </div>
        <div style="text-align:right">
            <div style="font-size:.8rem;color:var(--text-dim)">Current Package</div>
            <div style="font-family:'Syne',sans-serif;font-weight:800;font-size:1.1rem;color:var(--accent)"><?= htmlspecialchars($customer['pkg_name'] ?? 'N/A') ?></div>
            <div style="font-size:.85rem;color:var(--text-dim)"><?= $customer['speed'] ?? '' ?></div>
        </div>
    </div>
</div>

<!-- STAT CARDS -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="stat-card">
        <div class="stat-icon" style="background:rgba(0,196,138,.15);color:var(--success)"><i class="fas fa-check-circle"></i></div>
        <div class="stat-value"><?= $paid_bills ?></div>
        <div class="stat-label">Bills Paid</div>
    </div></div>
    <div class="col-6 col-md-3"><div class="stat-card">
        <div class="stat-icon" style="background:rgba(255,170,0,.15);color:var(--warning)"><i class="fas fa-clock"></i></div>
        <div class="stat-value"><?= $unpaid_bills ?></div>
        <div class="stat-label">Unpaid Bills</div>
    </div></div>
    <div class="col-6 col-md-3"><div class="stat-card">
        <div class="stat-icon" style="background:rgba(15,98,254,.15);color:var(--primary)"><i class="fas fa-taka-sign"></i></div>
        <div class="stat-value" style="font-size:1.3rem">৳<?= number_format($total_paid,0) ?></div>
        <div class="stat-label">Total Paid</div>
    </div></div>
    <div class="col-6 col-md-3"><div class="stat-card">
        <div class="stat-icon" style="background:rgba(255,77,109,.15);color:var(--danger)"><i class="fas fa-ticket-alt"></i></div>
        <div class="stat-value"><?= $open_tickets ?></div>
        <div class="stat-label">Open Tickets</div>
    </div></div>
</div>

<div class="row g-4">
    <!-- Recent Bills -->
    <div class="col-md-7">
        <div class="data-card">
            <div class="data-card-header">
                <h6><i class="fas fa-file-invoice me-2 text-accent"></i>Recent Bills</h6>
                <a href="billing.php" class="btn btn-sm btn-outline-light">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Month</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php while ($b = $recent_bills->fetch_assoc()): ?>
                        <tr>
                            <td><?= $b['bill_month'] ?></td>
                            <td style="font-weight:600">৳<?= number_format($b['amount'],0) ?></td>
                            <td><span class="badge-status badge-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Package + Tickets -->
    <div class="col-md-5">
        <!-- Package Box -->
        <div class="data-card p-4 mb-4">
            <h6 class="mb-3"><i class="fas fa-cube me-2 text-accent"></i>My Package</h6>
            <div style="background:linear-gradient(135deg,rgba(15,98,254,.15),rgba(0,212,255,.05));border:1px solid rgba(15,98,254,.2);border-radius:12px;padding:18px;text-align:center">
                <div style="font-family:'Syne',sans-serif;font-size:1.2rem;font-weight:800"><?= htmlspecialchars($customer['pkg_name'] ?? 'N/A') ?></div>
                <div style="color:var(--accent);font-size:1.4rem;font-weight:800;margin:8px 0"><?= $customer['speed'] ?? '' ?></div>
                <div style="font-size:1.5rem;font-weight:800">৳<?= number_format($customer['monthly_bill'] ?? 0,0) ?><span style="font-size:.85rem;font-weight:400;color:var(--text-dim)">/month</span></div>
            </div>
            <a href="package.php" class="btn btn-outline-light w-100 mt-3 btn-sm">Package Details</a>
        </div>

        <!-- Recent Tickets -->
        <div class="data-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0"><i class="fas fa-ticket-alt me-2 text-accent"></i>My Tickets</h6>
                <a href="tickets.php" class="btn btn-sm btn-outline-light">View All</a>
            </div>
            <?php while ($t = $recent_tickets->fetch_assoc()): ?>
            <div style="padding:10px;border-bottom:1px solid var(--border)">
                <div style="font-size:.85rem;font-weight:600"><?= htmlspecialchars(substr($t['subject'],0,45)) ?>...</div>
                <div class="d-flex justify-content-between mt-1">
                    <span style="font-size:.75rem;color:var(--text-dim)"><?= date('d M',strtotime($t['created_at'])) ?></span>
                    <span class="badge-status badge-<?= $t['status'] ?>"><?= ucwords(str_replace('_',' ',$t['status'])) ?></span>
                </div>
            </div>
            <?php endwhile; ?>
            <a href="tickets.php#new" class="btn btn-primary w-100 mt-3 btn-sm"><i class="fas fa-plus me-1"></i>Submit New Ticket</a>
        </div>
    </div>
</div>

<?php $db->close(); require_once '_footer.php'; ?>
