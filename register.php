<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - NetWave ISP</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --primary:#0f62fe; --accent:#00d4ff; --dark:#050a14; --card:#0d1627; --border:rgba(255,255,255,0.08); }
        body { font-family:'DM Sans',sans-serif; background:var(--dark); color:#e0e8ff; min-height:100vh; }
        h1,h2,h3,h4,h5,h6 { font-family:'Syne',sans-serif; }
        .page-wrap { min-height:100vh; display:flex; align-items:center; justify-content:center; padding:40px 15px;
            background: radial-gradient(ellipse at 30% 50%, rgba(15,98,254,0.12) 0%, transparent 60%), var(--dark); }
        .reg-card { background:var(--card); border:1px solid var(--border); border-radius:20px; padding:40px; width:100%; max-width:580px; }
        .brand { font-family:'Syne',sans-serif; font-size:1.5rem; font-weight:800; text-align:center; margin-bottom:25px; }
        .brand i, .brand span { color:var(--accent); }
        label { color:#a0b0cc; font-size:.88rem; margin-bottom:5px; display:block; }
        .form-control, .form-select {
            background:rgba(255,255,255,0.05); border:1px solid var(--border);
            color:#e0e8ff; border-radius:10px; padding:11px 14px;
        }
        .form-control:focus, .form-select:focus { background:rgba(255,255,255,0.08); border-color:var(--primary); color:white; box-shadow:none; }
        .form-control::placeholder { color:#4a5a70; }
        .form-select option { background:#0d1627; }
        .btn-reg { width:100%; background:var(--primary); color:white; border:none; padding:13px; border-radius:10px;
            font-family:'Syne',sans-serif; font-weight:700; font-size:1rem; cursor:pointer; transition:all .3s; margin-top:10px; }
        .btn-reg:hover { background:#0050d0; transform:translateY(-1px); box-shadow:0 8px 25px rgba(15,98,254,.35); }
        .alert-error { background:rgba(255,50,50,0.1); border:1px solid rgba(255,50,50,.3); color:#ff8080; border-radius:10px; padding:12px 15px; margin-bottom:20px; font-size:.9rem; }
        .link-color { color:var(--accent); text-decoration:none; }
        .link-color:hover { text-decoration:underline; }
        .section-label { font-size:.75rem; text-transform:uppercase; letter-spacing:1px; color:#4a5a70; margin:20px 0 12px; border-bottom:1px solid var(--border); padding-bottom:8px; }
    </style>
</head>
<body>
<div class="page-wrap">
    <div class="reg-card">
        <div class="brand"><i class="fas fa-wifi me-2"></i>Net<span>Wave</span></div>
        <h5 style="text-align:center;margin-bottom:5px;">Create Account</h5>
        <p style="text-align:center;color:#4a5a70;font-size:.9rem;margin-bottom:25px;">Join NetWave today</p>

        <?php
        require_once 'config.php';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');
            $nid = trim($_POST['nid'] ?? '');
            $package_id = (int)($_POST['package_id'] ?? 0);
            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            if (!$name || !$email || !$phone || !$address || !$nid || !$package_id || !$password) {
                $error = 'Please fill in all required fields.';
            } elseif ($password !== $confirm) {
                $error = 'Passwords do not match.';
            } elseif (strlen($password) < 6) {
                $error = 'Password must be at least 6 characters.';
            } else {
                $db = getDB();
                // Check email unique
                $check = $db->prepare("SELECT id FROM users WHERE email = ?");
                $check->bind_param("s", $email);
                $check->execute();
                if ($check->get_result()->num_rows > 0) {
                    $error = 'This email is already registered.';
                } else {
                    // Get package price
                    $pkg = $db->prepare("SELECT price FROM packages WHERE id = ?");
                    $pkg->bind_param("i", $package_id);
                    $pkg->execute();
                    $pkg_data = $pkg->get_result()->fetch_assoc();
                    $monthly_bill = $pkg_data['price'] ?? 0;

                    // Create user
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $stmt = $db->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'customer')");
                    $stmt->bind_param("sss", $name, $email, $hashed);
                    $stmt->execute();
                    $user_id = $db->insert_id;

                    // Generate customer code
                    $code = 'ISP-' . (1000 + $user_id);

                    // Create customer
                    $c = $db->prepare("INSERT INTO customers (user_id, customer_code, name, phone, email, address, nid, package_id, monthly_bill, connection_date) VALUES (?,?,?,?,?,?,?,?,?,CURDATE())");
                    $c->bind_param("issssssis", $user_id, $code, $name, $phone, $email, $address, $nid, $package_id, $monthly_bill);
                    $c->execute();

                    $db->close();
                    redirect('login.php?registered=1');
                }
                $db->close();
            }
        }
        ?>

        <?php if ($error): ?>
            <div class="alert-error"><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="section-label">Personal Information</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label>Full Name *</label>
                    <input type="text" name="name" class="form-control" placeholder="Your full name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label>Phone Number *</label>
                    <input type="text" name="phone" class="form-control" placeholder="01XXXXXXXXX" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
                </div>
                <div class="col-12">
                    <label>Email Address *</label>
                    <input type="email" name="email" class="form-control" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>
                <div class="col-12">
                    <label>Home Address *</label>
                    <textarea name="address" class="form-control" placeholder="House, Road, Area, City" rows="2" required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                </div>
                <div class="col-md-6">
                    <label>NID Number *</label>
                    <input type="text" name="nid" class="form-control" placeholder="National ID number" value="<?= htmlspecialchars($_POST['nid'] ?? '') ?>" required>
                </div>
                <div class="col-md-6">
                    <label>Select Package *</label>
                    <?php
                    require_once 'config.php';
                    $db = getDB();
                    $pkgs = $db->query("SELECT id, name, speed, price FROM packages WHERE status='active' ORDER BY price ASC");
                    ?>
                    <select name="package_id" class="form-select" required>
                        <option value="">-- Choose a package --</option>
                        <?php while($p = $pkgs->fetch_assoc()): ?>
                        <option value="<?= $p['id'] ?>" <?= (($_POST['package_id'] ?? '') == $p['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($p['name']) ?> - <?= $p['speed'] ?> (৳<?= number_format($p['price'],0) ?>/mo)
                        </option>
                        <?php endwhile; $db->close(); ?>
                    </select>
                </div>
            </div>

            <div class="section-label">Account Security</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label>Password *</label>
                    <input type="password" name="password" class="form-control" placeholder="Min 6 characters" required>
                </div>
                <div class="col-md-6">
                    <label>Confirm Password *</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="Repeat password" required>
                </div>
            </div>

            <button type="submit" class="btn-reg"><i class="fas fa-user-plus me-2"></i>Create Account</button>
        </form>

        <p style="text-align:center;color:#6a80a0;font-size:.9rem;margin-top:20px;">
            Already have an account? <a href="login.php" class="link-color">Login here</a>
        </p>
        <p style="text-align:center;margin-top:10px;">
            <a href="index.php" class="link-color" style="font-size:.85rem;"><i class="fas fa-arrow-left me-1"></i>Back to Home</a>
        </p>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>