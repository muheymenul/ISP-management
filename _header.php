<?php
// Customer portal header - included in all customer pages
require_once '../config.php';
if (!isCustomer()) {
    redirect('../login.php');
}

// Load customer profile
$db_h = getDB();
$customer = $db_h->query(
    "SELECT c.*, p.name AS pkg_name, p.speed, p.price, p.description AS pkg_desc
       FROM customers c
       LEFT JOIN packages p ON c.package_id = p.id
      WHERE c.user_id = ".(int)$_SESSION['user_id']
)->fetch_assoc();
$db_h->close();

$current_page = basename($_SERVER['PHP_SELF']);
function cIsActive($page) { global $current_page; return $current_page === $page ? 'active' : ''; }
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'My Account' ?> - NetWave ISP</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:#0f62fe; --accent:#00d4ff;
            --sidebar-bg:#07111f; --sidebar-w:240px; --topbar-h:62px;
            --bg:#050d1a; --card:#0a1628; --card2:#0d1e35;
            --border:rgba(255,255,255,0.07); --text:#c8d8f0; --text-dim:#6a80a0;
            --success:#00c48a; --warning:#ffaa00; --danger:#ff4d6d;
        }
        [data-theme="light"] {
            --bg:#f0f4ff; --card:#fff; --card2:#f5f8ff;
            --sidebar-bg:#1a2b4a; --border:rgba(0,0,0,0.08);
            --text:#1a2b4a; --text-dim:#5a6a80;
        }
        * { margin:0;padding:0;box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:var(--bg); color:var(--text); display:flex; min-height:100vh; }
        h1,h2,h3,h4,h5,h6 { font-family:'Syne',sans-serif; }

        .sidebar { width:var(--sidebar-w); background:var(--sidebar-bg); border-right:1px solid var(--border); height:100vh; position:fixed; top:0;left:0; overflow-y:auto; z-index:100; transition:transform .3s; }
        .sidebar-brand { padding:20px; border-bottom:1px solid var(--border); font-family:'Syne',sans-serif; font-size:1.2rem; font-weight:800; }
        .sidebar-brand i,.sidebar-brand span { color:var(--accent); }
        .cust-badge { font-size:.6rem; background:rgba(0,196,138,.15); color:var(--success); border:1px solid rgba(0,196,138,.3); border-radius:4px; padding:2px 7px; margin-left:7px; font-weight:700; letter-spacing:.5px; }
        .nav-section { padding:14px 18px 4px; font-size:.62rem; text-transform:uppercase; letter-spacing:1.5px; color:var(--text-dim); font-weight:600; }
        .sidebar-link { display:flex; align-items:center; gap:11px; padding:10px 18px; color:var(--text-dim); text-decoration:none; font-size:.88rem; font-weight:500; transition:all .2s; border-left:3px solid transparent; }
        .sidebar-link:hover { color:white; background:rgba(255,255,255,.04); }
        .sidebar-link.active { color:white; background:rgba(15,98,254,.12); border-left-color:var(--primary); }
        .sidebar-link i { width:17px; text-align:center; font-size:.88rem; }

        .main-content { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; min-height:100vh; }
        .topbar { height:var(--topbar-h); background:var(--card); border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; padding:0 24px; position:sticky; top:0; z-index:99; }
        .topbar-title { font-family:'Syne',sans-serif; font-size:1rem; font-weight:700; }
        .theme-toggle { background:rgba(255,255,255,.05); border:1px solid var(--border); color:var(--text); width:36px; height:36px; border-radius:9px; display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all .2s; font-size:.85rem; }
        .theme-toggle:hover { background:rgba(255,255,255,.1); }
        .user-chip { display:flex; align-items:center; gap:9px; background:rgba(255,255,255,.04); border:1px solid var(--border); border-radius:9px; padding:5px 12px; }
        .user-avatar { width:30px; height:30px; background:linear-gradient(135deg,var(--primary),var(--accent)); border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:.75rem; font-weight:700; color:white; }

        .content-area { padding:26px; flex:1; }
        .data-card { background:var(--card); border:1px solid var(--border); border-radius:16px; overflow:hidden; }
        .data-card-header { padding:16px 20px; border-bottom:1px solid var(--border); display:flex; align-items:center; justify-content:space-between; }
        .data-card-header h6 { font-family:'Syne',sans-serif; font-weight:700; margin:0; font-size:.95rem; }
        .stat-card { background:var(--card); border:1px solid var(--border); border-radius:16px; padding:20px; }
        .stat-icon { width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.2rem; margin-bottom:14px; }
        .stat-value { font-family:'Syne',sans-serif; font-size:1.7rem; font-weight:800; }
        .stat-label { color:var(--text-dim); font-size:.82rem; margin-top:3px; }

        .table { color:var(--text); margin:0; }
        .table th { color:var(--text-dim); font-size:.72rem; text-transform:uppercase; letter-spacing:.8px; border-color:var(--border); font-weight:600; padding:13px 20px; }
        .table td { border-color:var(--border); padding:12px 20px; font-size:.86rem; vertical-align:middle; }
        .table tbody tr:hover { background:rgba(255,255,255,.02); }

        .badge-status { padding:4px 11px; border-radius:6px; font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.5px; }
        .badge-active  { background:rgba(0,196,138,.12);  color:var(--success); border:1px solid rgba(0,196,138,.25); }
        .badge-inactive{ background:rgba(255,77,109,.12);  color:var(--danger);  border:1px solid rgba(255,77,109,.25); }
        .badge-paid    { background:rgba(0,196,138,.12);  color:var(--success); border:1px solid rgba(0,196,138,.25); }
        .badge-unpaid  { background:rgba(255,170,0,.12);  color:var(--warning); border:1px solid rgba(255,170,0,.25); }
        .badge-overdue { background:rgba(255,77,109,.12);  color:var(--danger);  border:1px solid rgba(255,77,109,.25); }
        .badge-pending     { background:rgba(255,170,0,.12); color:var(--warning); border:1px solid rgba(255,170,0,.25); }
        .badge-in_progress { background:rgba(0,212,255,.12); color:var(--accent);  border:1px solid rgba(0,212,255,.25); }
        .badge-solved      { background:rgba(0,196,138,.12); color:var(--success); border:1px solid rgba(0,196,138,.25); }

        .form-control,.form-select { background:rgba(255,255,255,.05); border:1px solid var(--border); color:var(--text); border-radius:10px; padding:10px 14px; }
        .form-control:focus,.form-select:focus { background:rgba(255,255,255,.08); border-color:var(--primary); color:white; box-shadow:none; }
        .form-control::placeholder { color:var(--text-dim); }
        .form-select option { background:#0d1628; }
        [data-theme="light"] .form-control,[data-theme="light"] .form-select { background:white; color:#1a2b4a; }
        [data-theme="light"] .form-select option { background:white; }
        [data-theme="light"] .form-control::placeholder { color:#9aaabb; }

        .btn-primary { background:var(--primary); border:none; border-radius:9px; font-weight:600; }
        .btn-primary:hover { background:#0050d0; }
        .btn-outline-light { border-color:var(--border); color:var(--text-dim); }
        .btn-outline-light:hover { background:rgba(255,255,255,.05); color:var(--text); }

        .modal-content { background:var(--card); border:1px solid var(--border); border-radius:16px; }
        .modal-header,.modal-footer { border-color:var(--border); }
        .modal-title { font-family:'Syne',sans-serif; }
        .btn-close { filter:invert(1) opacity(.5); }
        [data-theme="light"] .btn-close { filter:none; }

        .toast-container { position:fixed; top:18px; right:18px; z-index:9999; }
        .text-accent { color:var(--accent); }
        .text-dim { color:var(--text-dim); }
        label { color:var(--text-dim); font-size:.86rem; margin-bottom:5px; display:block; }

        .sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.7); z-index:99; }
        @media(max-width:991px) {
            .sidebar { transform:translateX(-100%); }
            .sidebar.open { transform:translateX(0); }
            .main-content { margin-left:0; }
            .sidebar-overlay.show { display:block; }
        }
    </style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-wifi me-2"></i>Net<span>Wave</span>
        <span class="cust-badge">MY ACCOUNT</span>
    </div>

    <!-- Mini customer card -->
    <div style="padding:16px 18px;border-bottom:1px solid var(--border)">
        <div style="font-weight:600;font-size:.9rem"><?= htmlspecialchars($_SESSION['user_name']) ?></div>
        <div style="font-size:.75rem;color:var(--accent)"><?= htmlspecialchars($customer['customer_code'] ?? 'N/A') ?></div>
        <div style="font-size:.75rem;color:var(--text-dim);margin-top:2px"><?= htmlspecialchars($customer['pkg_name'] ?? 'No Package') ?> • <?= $customer['speed'] ?? '' ?></div>
    </div>

    <div class="nav-section">Menu</div>
    <a href="dashboard.php"  class="sidebar-link <?= cIsActive('dashboard.php')  ?>"><i class="fas fa-th-large"></i> Dashboard</a>
    <a href="profile.php"    class="sidebar-link <?= cIsActive('profile.php')    ?>"><i class="fas fa-user"></i> My Profile</a>
    <a href="package.php"    class="sidebar-link <?= cIsActive('package.php')    ?>"><i class="fas fa-cube"></i> My Package</a>
    <a href="billing.php"    class="sidebar-link <?= cIsActive('billing.php')    ?>"><i class="fas fa-file-invoice-dollar"></i> Billing History</a>
    <a href="tickets.php"    class="sidebar-link <?= cIsActive('tickets.php')    ?>"><i class="fas fa-ticket-alt"></i> My Tickets</a>

    <div class="nav-section">Account</div>
    <a href="../logout.php" class="sidebar-link" style="color:#ff6b80"><i class="fas fa-sign-out-alt"></i> Logout</a>
</aside>

<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="theme-toggle d-lg-none" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
            <div class="topbar-title"><?= $page_title ?? 'My Account' ?></div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <button class="theme-toggle" onclick="toggleTheme()"><i class="fas fa-moon" id="themeIcon"></i></button>
            <div class="user-chip">
                <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'],0,1)) ?></div>
                <div>
                    <div style="font-size:.85rem;font-weight:600"><?= htmlspecialchars($_SESSION['user_name']) ?></div>
                    <div style="font-size:.7rem;color:var(--text-dim)">Customer</div>
                </div>
            </div>
            <a href="../logout.php" class="theme-toggle text-decoration-none" title="Logout">
                <i class="fas fa-sign-out-alt" style="color:#ff6b80"></i>
            </a>
        </div>
    </div>

    <div class="toast-container" id="toastContainer"></div>
    <div class="content-area">
