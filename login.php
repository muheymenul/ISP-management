<?php
// ── must be FIRST — before any HTML output ──
require_once 'config.php';

$error   = '';
$success = '';

if (isset($_GET['registered'])) $success = 'Registration successful! Please login.';
if (isset($_GET['logout']))     $success = 'You have been logged out.';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password =      $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $db   = getDB();
        $stmt = $db->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? AND status = 'active'");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']    = $user['id'];
            $_SESSION['user_name']  = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['role']       = $user['role'];

            redirect($user['role'] === 'admin' ? 'admin/dashboard.php' : 'customer/dashboard.php');
        } else {
            $error = 'Invalid email or password.';
        }
        $db->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - NetWave ISP</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --primary:#0f62fe; --accent:#00d4ff; --dark:#050a14; --card:#0d1627; --border:rgba(255,255,255,0.08); }
        body { font-family:'DM Sans',sans-serif; background:var(--dark); color:#e0e8ff; min-height:100vh; display:flex; align-items:center; }
        h1,h2,h3,h4,h5,h6 { font-family:'Syne',sans-serif; }
        .login-wrapper { width:100%; min-height:100vh; display:flex; align-items:center; justify-content:center;
            background: radial-gradient(ellipse at 30% 50%, rgba(15,98,254,0.12) 0%, transparent 60%),
                        radial-gradient(ellipse at 70% 20%, rgba(0,212,255,0.08) 0%, transparent 50%), var(--dark); }
        .login-card { background:var(--card); border:1px solid var(--border); border-radius:20px; padding:45px 40px; width:100%; max-width:420px; }
        .brand { font-family:'Syne',sans-serif; font-size:1.5rem; font-weight:800; text-align:center; margin-bottom:30px; }
        .brand i { color:var(--accent); }
        .brand span { color:var(--accent); }
        label { color:#a0b0cc; font-size:0.9rem; margin-bottom:6px; display:block; }
        .form-control {
            background: rgba(255,255,255,0.05);
            border: 1px solid var(--border);
            color: #e0e8ff;
            border-radius: 10px;
            padding: 12px 15px;
        }
        .form-control:focus { background:rgba(255,255,255,0.08); border-color:var(--primary); color:white; box-shadow:none; outline:none; }
        .form-control::placeholder { color:#4a5a70; }
        .btn-login {
            width:100%; background:var(--primary); color:white; border:none;
            padding:13px; border-radius:10px; font-family:'Syne',sans-serif;
            font-weight:700; font-size:1rem; cursor:pointer; transition:all 0.3s; margin-top:10px;
        }
        .btn-login:hover { background:#0050d0; transform:translateY(-1px); box-shadow:0 8px 25px rgba(15,98,254,0.35); }
        .divider { text-align:center; color:#4a5a70; font-size:.85rem; margin:20px 0; position:relative; }
        .divider::before, .divider::after { content:''; position:absolute; top:50%; width:40%; height:1px; background:var(--border); }
        .divider::before { left:0; }
        .divider::after { right:0; }
        .link-color { color:var(--accent); text-decoration:none; }
        .link-color:hover { text-decoration:underline; }
        .alert-error { background:rgba(255,50,50,0.1); border:1px solid rgba(255,50,50,0.3); color:#ff8080; border-radius:10px; padding:12px 15px; margin-bottom:20px; font-size:.9rem; }
        .alert-success { background:rgba(0,212,100,0.1); border:1px solid rgba(0,212,100,0.3); color:#60ffa0; border-radius:10px; padding:12px 15px; margin-bottom:20px; font-size:.9rem; }
        .demo-creds { background:rgba(0,212,255,0.05); border:1px solid rgba(0,212,255,0.2); border-radius:10px; padding:15px; margin-bottom:20px; font-size:.85rem; color:#7a90b0; }
        .demo-creds strong { color:var(--accent); }
        .input-icon { position:relative; }
        .input-icon i { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#4a5a70; }
        .input-icon .form-control { padding-left:40px; }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="brand"><i class="fas fa-wifi me-2"></i>Net<span>Wave</span></div>
        <h5 style="text-align:center;margin-bottom:5px;">Welcome Back</h5>
        <p style="text-align:center;color:#4a5a70;font-size:.9rem;margin-bottom:25px;">Sign in to your account</p>



        <?php if ($error): ?>
            <div class="alert-error"><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="alert-success"><i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <!-- Demo credentials helper -->
        <div class="demo-creds">
            <strong>Demo Login:</strong><br>
            Admin: <strong>admin@isp.com</strong> / <strong>password</strong><br>
            Customer: <strong>rahim@gmail.com</strong> / <strong>password</strong>
        </div>

        <form method="POST">
            <div class="mb-3">
                <label>Email Address</label>
                <div class="input-icon">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <div class="input-icon">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="mb-0 d-flex align-items-center gap-2" style="cursor:pointer;">
                    <input type="checkbox" style="accent-color:var(--primary)"> Remember me
                </label>
                <a href="forgot_password.php" class="link-color" style="font-size:.85rem;">Forgot password?</a>
            </div>
            <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt me-2"></i>Login</button>
        </form>

        <div class="divider">OR</div>
        <p style="text-align:center;color:#6a80a0;font-size:.9rem;">
            Don't have an account? <a href="register.php" class="link-color">Register here</a>
        </p>
        <p style="text-align:center;margin-top:20px;">
            <a href="index.php" class="link-color" style="font-size:.85rem;"><i class="fas fa-arrow-left me-1"></i>Back to Home</a>
        </p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>