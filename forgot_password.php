<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - NetWave ISP</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --primary:#0f62fe; --accent:#00d4ff; --dark:#050a14; --card:#0d1627; --border:rgba(255,255,255,0.08); }
        body { font-family:'DM Sans',sans-serif; background:var(--dark); color:#e0e8ff; min-height:100vh; display:flex; align-items:center; justify-content:center;
            background: radial-gradient(ellipse at 30% 50%, rgba(15,98,254,0.12) 0%, transparent 60%), #050a14; }
        h1,h2,h3,h4,h5,h6 { font-family:'Syne',sans-serif; }
        .card { background:var(--card); border:1px solid var(--border); border-radius:20px; padding:45px 40px; width:100%; max-width:420px; }
        .brand { font-family:'Syne',sans-serif; font-size:1.5rem; font-weight:800; text-align:center; margin-bottom:30px; }
        .brand i, .brand span { color:var(--accent); }
        label { color:#a0b0cc; font-size:.9rem; margin-bottom:6px; display:block; }
        .form-control { background:rgba(255,255,255,0.05); border:1px solid var(--border); color:#e0e8ff; border-radius:10px; padding:12px 15px; }
        .form-control:focus { background:rgba(255,255,255,0.08); border-color:var(--primary); color:white; box-shadow:none; }
        .form-control::placeholder { color:#4a5a70; }
        .btn-main { width:100%; background:var(--primary); color:white; border:none; padding:13px; border-radius:10px;
            font-family:'Syne',sans-serif; font-weight:700; cursor:pointer; transition:all .3s; margin-top:10px; }
        .btn-main:hover { background:#0050d0; transform:translateY(-1px); }
        .link-color { color:var(--accent); text-decoration:none; }
        .link-color:hover { text-decoration:underline; }
        .info-box { background:rgba(0,212,255,0.05); border:1px solid rgba(0,212,255,0.2); border-radius:10px; padding:15px; margin-bottom:20px; font-size:.85rem; color:#7a90b0; }
        .success-box { background:rgba(0,212,100,0.1); border:1px solid rgba(0,212,100,.3); color:#60ffa0; border-radius:10px; padding:15px; margin-bottom:20px; }
    </style>
</head>
<body>
<div class="card">
    <div class="brand"><i class="fas fa-wifi me-2"></i>Net<span>Wave</span></div>
    <h5 style="text-align:center;margin-bottom:5px;">Forgot Password</h5>
    <p style="text-align:center;color:#4a5a70;font-size:.9rem;margin-bottom:25px;">Reset your account password</p>

    <?php
    $sent = false;
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // In a real system you'd send email. For demo, just show success.
        $sent = true;
    }
    ?>

    <?php if ($sent): ?>
        <div class="success-box"><i class="fas fa-check-circle me-2"></i>
            If this email is registered, a reset link will be sent. (Demo: email sending not configured)</div>
        <p style="text-align:center;margin-top:20px;">
            <a href="login.php" class="link-color"><i class="fas fa-arrow-left me-1"></i>Back to Login</a>
        </p>
    <?php else: ?>
        <div class="info-box"><i class="fas fa-info-circle me-2" style="color:var(--accent)"></i>
            Enter your registered email. We'll send you a reset link. (Demo project – email not configured)</div>
        <form method="POST">
            <div class="mb-4">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <button type="submit" class="btn-main"><i class="fas fa-paper-plane me-2"></i>Send Reset Link</button>
        </form>
        <p style="text-align:center;color:#6a80a0;font-size:.9rem;margin-top:20px;">
            Remember password? <a href="login.php" class="link-color">Login here</a>
        </p>
    <?php endif; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
