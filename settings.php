<?php
$page_title = 'Settings';
require_once '_header.php';

$db = getDB();
$msg = '';

// Change admin password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_pass'])) {
    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password']     ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    $user = $db->query("SELECT password FROM users WHERE id=".(int)$_SESSION['user_id'])->fetch_assoc();
    if (!password_verify($current, $user['password'])) {
        $msg = ['type'=>'error','text'=>'Current password is incorrect.'];
    } elseif ($new !== $confirm) {
        $msg = ['type'=>'error','text'=>'New passwords do not match.'];
    } elseif (strlen($new) < 6) {
        $msg = ['type'=>'error','text'=>'Password must be at least 6 characters.'];
    } else {
        $hashed = password_hash($new, PASSWORD_DEFAULT);
        $db->query("UPDATE users SET password='$hashed' WHERE id=".(int)$_SESSION['user_id']);
        $msg = ['type'=>'success','text'=>'Password changed successfully.'];
    }
}
?>

<div class="row g-4">
    <!-- Admin Info Card -->
    <div class="col-md-4">
        <div class="data-card p-4 text-center">
            <div style="width:80px;height:80px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2rem;font-weight:800;color:white;margin:0 auto 15px;font-family:'Syne',sans-serif">
                <?= strtoupper(substr($_SESSION['user_name'],0,1)) ?>
            </div>
            <h5><?= htmlspecialchars($_SESSION['user_name']) ?></h5>
            <p style="color:var(--accent);font-size:.9rem"><?= htmlspecialchars($_SESSION['user_email']) ?></p>
            <span class="badge-status badge-active">Administrator</span>
            <hr style="border-color:var(--border);margin:20px 0">
            <div style="text-align:left;font-size:.88rem;color:var(--text-dim)">
                <p><i class="fas fa-sign-in-alt me-2"></i>Logged in as Admin</p>
                <p><i class="fas fa-shield-alt me-2"></i>Full Access</p>
            </div>
        </div>
    </div>

    <!-- Change Password -->
    <div class="col-md-8">
        <div class="data-card p-4">
            <h6 class="mb-4"><i class="fas fa-lock me-2 text-accent"></i>Change Password</h6>

            <?php if ($msg): ?>
                <div style="background:<?= $msg['type']==='success'?'rgba(0,196,138,.1)':'rgba(255,77,109,.1)' ?>;border:1px solid <?= $msg['type']==='success'?'rgba(0,196,138,.3)':'rgba(255,77,109,.3)' ?>;border-radius:10px;padding:12px 16px;margin-bottom:20px;color:<?= $msg['type']==='success'?'var(--success)':'var(--danger)' ?>">
                    <i class="fas fa-<?= $msg['type']==='success'?'check-circle':'exclamation-circle' ?> me-2"></i><?= htmlspecialchars($msg['text']) ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <input type="hidden" name="change_pass" value="1">
                <div class="row g-3">
                    <div class="col-12">
                        <label>Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label>New Password</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Min 6 chars" required>
                    </div>
                    <div class="col-md-6">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Update Password</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- System Info -->
        <div class="data-card p-4 mt-4">
            <h6 class="mb-4"><i class="fas fa-info-circle me-2 text-accent"></i>System Information</h6>
            <div class="row g-2" style="font-size:.88rem">
                <?php
                $rows = [
                    ['Project','NetWave ISP Management System'],
                    ['Type','University Demo Project'],
                    ['Backend','PHP (No Framework)'],
                    ['Frontend','HTML + Tailwind CSS + Bootstrap 5'],
                    ['Database','MySQL (isp_db)'],
                    ['PHP Version', phpversion()],
                    ['Server Time', date('d M Y H:i:s')],
                ];
                foreach ($rows as [$k,$v]):
                ?>
                <div class="col-12">
                    <div class="d-flex justify-content-between" style="padding:8px 0;border-bottom:1px solid var(--border)">
                        <span style="color:var(--text-dim)"><?= $k ?></span>
                        <span style="font-weight:500"><?= $v ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php $db->close(); require_once '_footer.php'; ?>
