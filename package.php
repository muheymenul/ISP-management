<?php
$page_title = 'My Package';
require_once '_header.php';

$db = getDB();
$all_packages = $db->query("SELECT * FROM packages WHERE status='active' ORDER BY price ASC");
?>

<!-- Current Package Banner -->
<div style="background:linear-gradient(135deg,rgba(15,98,254,.2),rgba(0,212,255,.08));border:1px solid rgba(15,98,254,.3);border-radius:16px;padding:26px;margin-bottom:28px">
    <div class="row align-items-center">
        <div class="col-md-7">
            <div style="font-size:.75rem;color:var(--text-dim);text-transform:uppercase;letter-spacing:1px;margin-bottom:6px">Your Current Plan</div>
            <h3><?= htmlspecialchars($customer['pkg_name'] ?? 'No Package') ?></h3>
            <div style="color:var(--accent);font-size:1.5rem;font-weight:800;margin:6px 0"><?= $customer['speed'] ?? '' ?></div>
            <p style="color:var(--text-dim);font-size:.9rem"><?= htmlspecialchars($customer['pkg_desc'] ?? '') ?></p>
        </div>
        <div class="col-md-5 text-md-end">
            <div style="font-size:.8rem;color:var(--text-dim)">Monthly Charge</div>
            <div style="font-family:'Syne',sans-serif;font-size:2.5rem;font-weight:800">৳<?= number_format($customer['monthly_bill'] ?? 0,0) ?></div>
            <div style="font-size:.85rem;color:var(--text-dim)">Connected since: <?= $customer['connection_date'] ?? 'N/A' ?></div>
        </div>
    </div>
</div>

<!-- All packages -->
<h6 class="mb-3" style="font-family:'Syne',sans-serif"><i class="fas fa-cube me-2 text-accent"></i>All Available Packages</h6>
<div class="row g-4">
<?php while ($p = $all_packages->fetch_assoc()):
    $is_current = ($p['id'] == $customer['package_id']);
?>
<div class="col-md-4 col-lg-3">
    <div class="data-card p-4" style="border-color:<?= $is_current ? 'var(--accent)' : 'var(--border)' ?>;<?= $is_current ? 'background:rgba(0,212,255,.04)' : '' ?>">
        <?php if ($is_current): ?>
        <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:1px;color:var(--accent);font-weight:700;margin-bottom:8px">✓ YOUR PLAN</div>
        <?php endif; ?>
        <div style="background:rgba(0,212,255,.1);color:var(--accent);border:1px solid rgba(0,212,255,.2);border-radius:6px;padding:3px 10px;font-size:.8rem;font-weight:600;display:inline-block;margin-bottom:10px"><?= htmlspecialchars($p['speed']) ?></div>
        <div style="font-family:'Syne',sans-serif;font-size:1.1rem;font-weight:700;margin-bottom:4px"><?= htmlspecialchars($p['name']) ?></div>
        <div style="font-size:1.6rem;font-weight:800">৳<?= number_format($p['price'],0) ?><span style="font-size:.82rem;font-weight:400;color:var(--text-dim)">/mo</span></div>
        <p style="color:var(--text-dim);font-size:.82rem;margin:10px 0"><?= htmlspecialchars($p['description']) ?></p>
        <?php if (!$is_current): ?>
        <div style="background:rgba(0,212,255,.05);border:1px solid rgba(0,212,255,.15);border-radius:8px;padding:10px;font-size:.8rem;color:var(--text-dim);text-align:center">
            <i class="fas fa-phone me-1"></i>Call 01800-000000 to upgrade
        </div>
        <?php else: ?>
        <div style="background:rgba(0,196,138,.08);border:1px solid rgba(0,196,138,.2);border-radius:8px;padding:10px;font-size:.8rem;color:var(--success);text-align:center">
            <i class="fas fa-check-circle me-1"></i>Currently active
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endwhile; ?>
</div>

<?php $db->close(); require_once '_footer.php'; ?>
