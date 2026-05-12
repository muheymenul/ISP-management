<?php
$page_title = 'My Profile';
require_once '../config.php';

// Handle POST BEFORE including header (must set headers before any output)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isCustomer()) {
        redirect('../login.php');
    }
    
    $db  = getDB();
    $uid = (int)$_SESSION['user_id'];
    
    // Fetch customer data for this request
    $customer = $db->query(
        "SELECT c.*, p.name AS pkg_name, p.speed, p.price, p.description AS pkg_desc
           FROM customers c
           LEFT JOIN packages p ON c.package_id = p.id
          WHERE c.user_id = ".(int)$_SESSION['user_id']
    )->fetch_assoc();
    
    $phone   = trim($_POST['phone']   ?? '');
    $address = trim($_POST['address'] ?? '');
    $cid     = (int)($customer['id'] ?? 0);

    $stmt = $db->prepare("UPDATE customers SET phone=?, address=? WHERE id=?");
    $stmt->bind_param("ssi", $phone, $address, $cid);
    $stmt->execute();
    $db->close();
    header("Location: profile.php?success=" . urlencode("Profile updated successfully."));
    exit();
}

// NOW include header after POST is processed
require_once '_header.php';

$msg = null;
?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="data-card p-4 text-center">
            <div style="width:80px;height:80px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:800;color:white;margin:0 auto 15px;font-family:'Syne',sans-serif">
                <?= strtoupper(substr($_SESSION['user_name'],0,1)) ?>
            </div>
            <h5><?= htmlspecialchars($_SESSION['user_name']) ?></h5>
            <p style="color:var(--accent);font-size:.9rem"><?= $customer['customer_code'] ?? '' ?></p>
            <span class="badge-status badge-<?= $customer['status'] ?? 'inactive' ?>"><?= ucfirst($customer['status'] ?? '') ?></span>
            <hr style="border-color:var(--border);margin:18px 0">
            <div style="text-align:left;font-size:.85rem">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-dim">Package</span>
                    <span style="color:var(--accent)"><?= htmlspecialchars($customer['pkg_name'] ?? 'N/A') ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-dim">Speed</span>
                    <span><?= $customer['speed'] ?? 'N/A' ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-dim">Monthly Bill</span>
                    <span style="color:var(--success)">৳<?= number_format($customer['monthly_bill'] ?? 0,0) ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-dim">Joined</span>
                    <span><?= $customer['connection_date'] ?? 'N/A' ?></span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="data-card p-4">
            <h6 class="mb-4"><i class="fas fa-user-edit me-2 text-accent"></i>Profile Information</h6>
            <form method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label>Full Name</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($customer['name'] ?? '') ?>" disabled style="opacity:.6">
                    </div>
                    <div class="col-md-6">
                        <label>Email</label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($customer['email'] ?? '') ?>" disabled style="opacity:.6">
                    </div>
                    <div class="col-md-6">
                        <label>Phone (editable)</label>
                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($customer['phone'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label>NID Number</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($customer['nid'] ?? '') ?>" disabled style="opacity:.6">
                    </div>
                    <div class="col-12">
                        <label>Address (editable)</label>
                        <textarea name="address" class="form-control" rows="2" required><?= htmlspecialchars($customer['address'] ?? '') ?></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Update Profile</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '_footer.php'; ?>
