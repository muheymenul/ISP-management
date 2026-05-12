<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - NetWave ISP</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root{--primary:#0f62fe;--accent:#00d4ff;--dark:#050a14;--card:#0d1627;--border:rgba(255,255,255,0.08);}
        body{font-family:'DM Sans',sans-serif;background:var(--dark);color:#e0e8ff;}
        h1,h2,h3,h4,h5,h6{font-family:'Syne',sans-serif;}
        .navbar{background:rgba(5,10,20,.95);backdrop-filter:blur(20px);border-bottom:1px solid var(--border);padding:15px 0;}
        .navbar-brand{font-family:'Syne',sans-serif;font-weight:800;font-size:1.5rem;}
        .brand-wave{color:var(--accent);}
        .nav-link{color:#a0b0cc!important;font-weight:500;}
        .nav-link:hover{color:var(--accent)!important;}
        .btn-login{background:transparent;border:1px solid var(--accent);color:var(--accent)!important;border-radius:8px;padding:6px 20px;}
        .hero-small{padding:100px 0 50px;text-align:center;}
        .hero-small h1{font-size:2.5rem;font-weight:800;}
        .hero-small span{color:var(--accent);}
        .section{padding:40px 0 80px;}
        .info-card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:28px;margin-bottom:16px;}
        .info-icon{width:50px;height:50px;background:rgba(15,98,254,.1);border:1px solid rgba(15,98,254,.2);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;color:var(--primary);margin-bottom:14px;}
        label{color:#a0b0cc;font-size:.88rem;margin-bottom:5px;display:block;}
        .form-control,.form-select{background:rgba(255,255,255,.05);border:1px solid var(--border);color:#e0e8ff;border-radius:10px;padding:11px 14px;}
        .form-control:focus{background:rgba(255,255,255,.08);border-color:var(--primary);color:white;box-shadow:none;}
        .form-control::placeholder{color:#4a5a70;}
        .btn-send{width:100%;background:var(--primary);color:white;border:none;padding:13px;border-radius:10px;font-family:'Syne',sans-serif;font-weight:700;cursor:pointer;transition:all .3s;}
        .btn-send:hover{background:#0050d0;transform:translateY(-1px);}
        .success-box{background:rgba(0,196,138,.1);border:1px solid rgba(0,196,138,.3);color:#60ffa0;border-radius:10px;padding:14px;margin-bottom:20px;}
        footer{background:#020509;border-top:1px solid var(--border);padding:30px 0;text-align:center;color:#4a5a70;font-size:.85rem;}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="fas fa-wifi me-2" style="color:var(--accent)"></i>Net<span class="brand-wave">Wave</span></a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><i class="fas fa-bars" style="color:white"></i></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li><a class="nav-link" href="index.php">Home</a></li>
                <li><a class="nav-link" href="packages.php">Packages</a></li>
                <li><a class="nav-link" href="about.php">About</a></li>
                <li><a class="nav-link" href="contact.php" style="color:var(--accent)!important">Contact</a></li>
                <li><a class="nav-link btn-login" href="login.php">Login</a></li>
                <li><a class="nav-link" href="register.php" style="background:var(--primary);color:white!important;border-radius:8px;padding:6px 20px;">Register</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="hero-small">
    <div class="container">
        <h1>Contact <span>Us</span></h1>
        <p style="color:#6a80a0;margin-top:10px">We're here to help. Reach out anytime.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                    <h6>Phone</h6>
                    <p style="color:#6a80a0;font-size:.9rem">01800-000000<br>Mon–Sat: 8AM–8PM</p>
                </div>
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <h6>Email</h6>
                    <p style="color:#6a80a0;font-size:.9rem">support@netwave.com<br>sales@netwave.com</p>
                </div>
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <h6>Office</h6>
                    <p style="color:#6a80a0;font-size:.9rem">House 12, Road 4<br>Mirpur-1, Dhaka-1216</p>
                </div>
            </div>
            <div class="col-md-8">
                <div style="background:var(--card);border:1px solid var(--border);border-radius:16px;padding:35px">
                    <h5 class="mb-4">Send a Message</h5>
                    <?php if ($_SERVER['REQUEST_METHOD']==='POST'): ?>
                    <div class="success-box"><i class="fas fa-check-circle me-2"></i>Message received! We'll reply within 24 hours. (Demo – emails not actually sent)</div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-md-6"><label>Your Name</label><input type="text" name="name" class="form-control" placeholder="Full name" required></div>
                            <div class="col-md-6"><label>Email</label><input type="email" name="email" class="form-control" placeholder="your@email.com" required></div>
                            <div class="col-12"><label>Subject</label><input type="text" name="subject" class="form-control" placeholder="How can we help?" required></div>
                            <div class="col-12"><label>Message</label><textarea name="message" class="form-control" rows="5" placeholder="Write your message here..." required></textarea></div>
                            <div class="col-12"><button type="submit" class="btn-send"><i class="fas fa-paper-plane me-2"></i>Send Message</button></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<footer>&copy; 2025 NetWave ISP — University Demo Project</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
