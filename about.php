<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - NetWave ISP</title>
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
        .section{padding:50px 0 80px;}
        .feature-box{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:28px;height:100%;}
        .feature-icon{width:60px;height:60px;background:rgba(15,98,254,.1);border:1px solid rgba(15,98,254,.2);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:var(--primary);margin-bottom:18px;}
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
                <li><a class="nav-link" href="about.php" style="color:var(--accent)!important">About</a></li>
                <li><a class="nav-link" href="contact.php">Contact</a></li>
                <li><a class="nav-link btn-login" href="login.php">Login</a></li>
                <li><a class="nav-link" href="register.php" style="background:var(--primary);color:white!important;border-radius:8px;padding:6px 20px;">Register</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="hero-small">
    <div class="container">
        <h1>About <span>NetWave</span></h1>
        <p style="color:#6a80a0;margin-top:10px;max-width:600px;margin-left:auto;margin-right:auto">Providing fast, reliable internet to homes and businesses across Dhaka since 2018.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-history"></i></div>
                    <h5>Our Story</h5>
                    <p style="color:#6a80a0;font-size:.9rem;line-height:1.7">NetWave started in 2018 with a mission to bring affordable, high-speed internet to every household in Dhaka. We began with just 50 customers and have grown to serve thousands across the city. Our fiber-optic network now covers Mirpur, Mohammadpur, Uttara, Gulshan, Dhanmondi, and beyond.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="feature-box">
                    <div class="feature-icon"><i class="fas fa-bullseye"></i></div>
                    <h5>Our Mission</h5>
                    <p style="color:#6a80a0;font-size:.9rem;line-height:1.7">We believe fast internet is a necessity, not a luxury. Our mission is to provide consistent, high-speed connectivity with transparent pricing and excellent customer service. We are committed to expanding our network coverage and continuously upgrading our infrastructure for the best experience.</p>
                </div>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-3"><div class="feature-box text-center">
                <div class="feature-icon mx-auto"><i class="fas fa-users"></i></div>
                <h3 style="color:var(--accent)">5,000+</h3>
                <p style="color:#6a80a0;font-size:.9rem">Happy customers across Dhaka</p>
            </div></div>
            <div class="col-md-3"><div class="feature-box text-center">
                <div class="feature-icon mx-auto"><i class="fas fa-map-marked-alt"></i></div>
                <h3 style="color:var(--accent)">10+</h3>
                <p style="color:#6a80a0;font-size:.9rem">Areas covered in Dhaka city</p>
            </div></div>
            <div class="col-md-3"><div class="feature-box text-center">
                <div class="feature-icon mx-auto"><i class="fas fa-user-tie"></i></div>
                <h3 style="color:var(--accent)">50+</h3>
                <p style="color:#6a80a0;font-size:.9rem">Skilled technical staff</p>
            </div></div>
            <div class="col-md-3"><div class="feature-box text-center">
                <div class="feature-icon mx-auto"><i class="fas fa-calendar-alt"></i></div>
                <h3 style="color:var(--accent)">7 Years</h3>
                <p style="color:#6a80a0;font-size:.9rem">Of reliable service since 2018</p>
            </div></div>
        </div>
    </div>
</section>

<footer>&copy; 2025 NetWave ISP — University Demo Project</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
