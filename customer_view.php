<?php
$page_title = 'Customer Profile';
require_once '_header.php';

$db = getDB();
$id = (int)($_GET['id'] ?? 0);
$customer = $db->query("SELECT c.*, p.name as pkg_name, p.speed, p.price FROM customers c LEFT JOIN packages p ON c.package_id=p.id WHERE c.id=$id")->fetch_assoc();
if (!$customer) { echo "<div class='alert alert-danger'>Customer not found.</div>"; require_once '_footer.php'; exit(); }

$bills = $db->query("SELECT * FROM bills WHERE customer_id=$id ORDER BY id DESC");
$tickets = $db->query("SELECT * FROM tickets WHERE customer_id=$id ORDER BY id DESC");
?>

<div class="d-flex gap-2 mb-4">
    <a href="customers.php" class="btn btn-outline-light btn-sm"><i class="fas fa-arrow-left me-2"></i>Back</a>
</div>

<div class="row g-4">
    <!-- Profile Card -->
    <div class="col-md-4">
        <div class="data-card p-4 text-center">
            <div style="width:80px;height:80px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:800;color:white;margin:0 auto 15px;font-family:'Syne',sans-serif">
                <?= strtoupper(substr($customer['name'], 0, 1)) ?>
            </div>
            <h5><?= htmlspecialchars($customer['name']) ?></h5>
            <p style="color:var(--accent);font-size:.9rem"><?= $customer['customer_code'] ?></p>
            <span class="badge-status badge-<?= $customer['status'] ?>"><?= ucfirst($customer['status']) ?></span>
            <hr style="border-color:var(--border);margin:20px 0">
            <div style="text-align:left">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-dim"><i class="fas fa-phone me-2"></i>Phone</span>
                    <span><?= htmlspecialchars($customer['phone']) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-dim"><i class="fas fa-envelope me-2"></i>Email</span>
                    <span style="font-size:.85rem"><?= htmlspecialchars($customer['email']) ?></span>
                </div>
                <div class="mb-2">
                    <span class="text-dim d-block mb-1"><i class="fas fa-map-marker-alt me-2"></i>Address</span>
                    <span style="font-size:.85rem"><?= htmlspecialchars($customer['address']) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-dim"><i class="fas fa-id-card me-2"></i>NID</span>
                    <span><?= htmlspecialchars($customer['nid']) ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-dim"><i class="fas fa-calendar me-2"></i>Joined</span>
                    <span><?= $customer['connection_date'] ?></span>
                </div>
            </div>
        </div>
        <!-- Package Card -->
        <div class="data-card p-4 mt-4">
            <h6 class="mb-3"><i class="fas fa-cube me-2 text-accent"></i>Current Package</h6>
            <div style="background:rgba(15,98,254,.1);border:1px solid rgba(15,98,254,.2);border-radius:12px;padding:16px">
                <div style="font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700"><?= htmlspecialchars($customer['pkg_name'] ?? 'N/A') ?></div>
                <div style="color:var(--accent);font-size:.9rem"><?= $customer['speed'] ?></div>
                <div style="font-size:1.5rem;font-weight:800;margin-top:8px">৳<?= number_format($customer['monthly_bill'], 0) ?><span style="font-size:.9rem;font-weight:400;color:var(--text-dim)">/month</span></div>
            </div>
        </div>
    </div>

    <!-- Right Column -->
    <div class="col-md-8">
        <!-- Bills -->
        <div class="data-card mb-4">
            <div class="data-card-header">
                <h6><i class="fas fa-file-invoice-dollar me-2 text-accent"></i>Billing History</h6>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Month</th><th>Amount</th><th>Due Date</th><th>Paid Date</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php while($b = $bills->fetch_assoc()): ?>
                        <tr>
                            <td><?= $b['bill_month'] ?></td>
                            <td style="color:var(--success);font-weight:600">৳<?= number_format($b['amount'],0) ?></td>
                            <td><?= $b['due_date'] ?></td>
                            <td><?= $b['paid_date'] ?? '-' ?></td>
                            <td><span class="badge-status badge-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Tickets -->
        <div class="data-card">
            <div class="data-card-header">
                <h6><i class="fas fa-ticket-alt me-2 text-accent"></i>Support Tickets</h6>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Subject</th><th>Date</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php while($t = $tickets->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($t['subject']) ?></td>
                            <td><?= date('d M Y', strtotime($t['created_at'])) ?></td>
                            <td><span class="badge-status badge-<?= $t['status'] ?>"><?= ucwords(str_replace('_',' ',$t['status'])) ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php $db->close(); require_once '_footer.php'; ?>
