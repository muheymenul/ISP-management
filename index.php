<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NetWave ISP - Fast & Reliable Internet</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0f62fe;
            --accent: #00d4ff;
            --dark: #050a14;
            --card-bg: #0d1627;
            --border: rgba(255,255,255,0.08);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--dark);
            color: #e0e8ff;
            overflow-x: hidden;
        }
        h1,h2,h3,h4,h5,h6 { font-family: 'Syne', sans-serif; }

        /* NAVBAR */
        .navbar {
            background: rgba(5,10,20,0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 15px 0;
        }
        .navbar-brand { font-family: 'Syne', sans-serif; font-weight: 800; font-size: 1.5rem; }
        .brand-wave { color: var(--accent); }
        .nav-link { color: #a0b0cc !important; font-weight: 500; transition: color 0.2s; }
        .nav-link:hover { color: var(--accent) !important; }
        .btn-login { background: transparent; border: 1px solid var(--accent); color: var(--accent) !important; border-radius: 8px; padding: 6px 20px; }
        .btn-login:hover { background: var(--accent); color: var(--dark) !important; }

        /* HERO */
        .hero {
            min-height: 90vh;
            background: radial-gradient(ellipse at 20% 50%, rgba(15,98,254,0.15) 0%, transparent 60%),
                        radial-gradient(ellipse at 80% 20%, rgba(0,212,255,0.1) 0%, transparent 50%),
                        var(--dark);
            display: flex;
            align-items: center;
            padding: 100px 0 60px;
        }
        .hero h1 { font-size: clamp(2.5rem, 6vw, 5rem); font-weight: 800; line-height: 1.1; }
        .hero h1 span { color: var(--accent); }
        .hero p { font-size: 1.15rem; color: #7a90b0; max-width: 500px; margin: 20px 0 35px; }
        .btn-primary-custom {
            background: var(--primary);
            color: white;
            border: none;
            padding: 14px 35px;
            border-radius: 10px;
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        .btn-primary-custom:hover { background: #0050d0; transform: translateY(-2px); color: white; box-shadow: 0 10px 30px rgba(15,98,254,0.3); }
        .btn-outline-custom {
            background: transparent;
            color: var(--accent);
            border: 1px solid var(--accent);
            padding: 14px 35px;
            border-radius: 10px;
            font-family: 'Syne', sans-serif;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            margin-left: 15px;
        }
        .btn-outline-custom:hover { background: var(--accent); color: var(--dark); }

        /* STATS BAR */
        .stats-bar {
            background: var(--card-bg);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 25px 0;
        }
        .stat-item { text-align: center; }
        .stat-number { font-family: 'Syne', sans-serif; font-size: 2rem; font-weight: 800; color: var(--accent); }
        .stat-label { color: #6a80a0; font-size: 0.85rem; }

        /* PACKAGES SECTION */
        .section { padding: 80px 0; }
        .section-title { font-size: 2.2rem; font-weight: 800; text-align: center; margin-bottom: 10px; }
        .section-sub { color: #6a80a0; text-align: center; margin-bottom: 50px; }

        .package-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 30px 25px;
            transition: all 0.3s;
            height: 100%;
            position: relative;
            overflow: hidden;
        }
        .package-card:hover { border-color: var(--primary); transform: translateY(-5px); box-shadow: 0 20px 40px rgba(15,98,254,0.15); }
        .package-card.featured { border-color: var(--accent); }
        .package-card.featured::before {
            content: 'POPULAR';
            position: absolute;
            top: 15px; right: -25px;
            background: var(--accent);
            color: var(--dark);
            font-size: 0.65rem;
            font-weight: 800;
            padding: 4px 30px;
            transform: rotate(45deg);
            font-family: 'Syne', sans-serif;
        }
        .speed-badge {
            background: rgba(0,212,255,0.1);
            color: var(--accent);
            border: 1px solid rgba(0,212,255,0.3);
            border-radius: 6px;
            padding: 4px 12px;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 15px;
        }
        .package-name { font-size: 1.3rem; font-weight: 700; margin-bottom: 5px; }
        .package-price { font-size: 2rem; font-weight: 800; color: white; }
        .package-price span { font-size: 0.9rem; color: #6a80a0; font-weight: 400; }
        .package-features { list-style: none; margin: 20px 0; padding: 0; }
        .package-features li { padding: 6px 0; color: #a0b0cc; font-size: 0.9rem; }
        .package-features li i { color: var(--accent); margin-right: 8px; }
        .btn-package {
            width: 100%;
            background: rgba(15,98,254,0.15);
            border: 1px solid var(--primary);
            color: white;
            padding: 10px;
            border-radius: 8px;
            text-decoration: none;
            display: block;
            text-align: center;
            transition: all 0.3s;
            font-weight: 600;
        }
        .btn-package:hover { background: var(--primary); color: white; }

        /* FEATURES */
        .features-section { background: var(--card-bg); }
        .feature-box {
            text-align: center;
            padding: 30px 20px;
        }
        .feature-icon {
            width: 70px; height: 70px;
            background: rgba(15,98,254,0.1);
            border: 1px solid rgba(15,98,254,0.3);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;
            color: var(--primary);
        }

        /* FOOTER */
        footer {
            background: #020509;
            border-top: 1px solid var(--border);
            padding: 40px 0 20px;
        }
        .footer-brand { font-family: 'Syne', sans-serif; font-size: 1.4rem; font-weight: 800; }
        .footer-links a { color: #6a80a0; text-decoration: none; display: block; margin-bottom: 8px; transition: color 0.2s; }
        .footer-links a:hover { color: var(--accent); }
        .footer-copy { color: #4a5a70; font-size: 0.85rem; border-top: 1px solid var(--border); padding-top: 20px; margin-top: 30px; }

        /* SPEED ANIMATION */
        .hero-visual {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .speed-ring {
            width: 300px; height: 300px;
            border-radius: 50%;
            border: 2px solid rgba(0,212,255,0.2);
            position: absolute;
            animation: pulse-ring 3s ease-out infinite;
        }
        .speed-ring:nth-child(2) { width: 220px; height: 220px; animation-delay: 1s; border-color: rgba(15,98,254,0.3); }
        .speed-ring:nth-child(3) { width: 140px; height: 140px; animation-delay: 2s; border-color: rgba(0,212,255,0.4); }
        @keyframes pulse-ring {
            0% { transform: scale(0.9); opacity: 1; }
            100% { transform: scale(1.1); opacity: 0; }
        }
        .center-icon {
            width: 80px; height: 80px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
            position: relative;
            z-index: 1;
            box-shadow: 0 0 50px rgba(0,212,255,0.4);
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-wifi me-2" style="color:var(--accent)"></i>Net<span class="brand-wave">Wave</span> ISP
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <i class="fas fa-bars" style="color:white"></i>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="packages.php">Packages</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                <li class="nav-item"><a class="nav-link btn-login" href="login.php">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="register.php" style="background:var(--primary);color:white!important;border-radius:8px;padding:6px 20px;">Register</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="badge mb-3" style="background:rgba(0,212,255,0.1);color:var(--accent);border:1px solid rgba(0,212,255,0.3);padding:8px 16px;border-radius:20px;font-size:0.85rem;">
                    <i class="fas fa-bolt me-2"></i>Bangladesh's #1 ISP
                </div>
                <h1>Internet That<br><span>Never Slows</span><br>You Down</h1>
                <p>Blazing fast fiber internet from 10 Mbps to 250 Mbps. Serving Dhaka with 99.9% uptime and 24/7 support.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="packages.php" class="btn-primary-custom">
                        <i class="fas fa-rocket me-2"></i>View Packages
                    </a>
                    <a href="register.php" class="btn-outline-custom">Get Connected</a>
                </div>
            </div>
            <div class="col-lg-6 d-flex justify-content-center mt-5 mt-lg-0">
                <div class="hero-visual">
                    <div class="speed-ring"></div>
                    <div class="speed-ring"></div>
                    <div class="speed-ring"></div>
                    <div class="center-icon">
                        <i class="fas fa-wifi"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATS BAR -->
<div class="stats-bar">
    <div class="container">
        <div class="row">
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number">5,000+</div><div class="stat-label">Happy Customers</div></div></div>
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number">250 Mbps</div><div class="stat-label">Max Speed</div></div></div>
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number">99.9%</div><div class="stat-label">Uptime Guarantee</div></div></div>
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number">24/7</div><div class="stat-label">Customer Support</div></div></div>
        </div>
    </div>
</div>

<!-- PACKAGES PREVIEW -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Choose Your <span style="color:var(--accent)">Speed</span></h2>
        <p class="section-sub">Flexible plans for home and business. No hidden fees.</p>
        <div class="row g-4">
            <div class="col-md-3">
                <div class="package-card">
                    <div class="speed-badge"><i class="fas fa-wifi me-1"></i>10 Mbps</div>
                    <div class="package-name">Basic</div>
                    <div class="package-price">৳400<span>/month</span></div>
                    <ul class="package-features">
                        <li><i class="fas fa-check"></i>Unlimited Data</li>
                        <li><i class="fas fa-check"></i>Stable Connection</li>
                        <li><i class="fas fa-check"></i>Email Support</li>
                    </ul>
                    <a href="register.php" class="btn-package">Get Started</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="package-card">
                    <div class="speed-badge"><i class="fas fa-wifi me-1"></i>50 Mbps</div>
                    <div class="package-name">Smart</div>
                    <div class="package-price">৳900<span>/month</span></div>
                    <ul class="package-features">
                        <li><i class="fas fa-check"></i>Unlimited Data</li>
                        <li><i class="fas fa-check"></i>HD Streaming</li>
                        <li><i class="fas fa-check"></i>Phone Support</li>
                    </ul>
                    <a href="register.php" class="btn-package">Get Started</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="package-card featured">
                    <div class="speed-badge"><i class="fas fa-wifi me-1"></i>100 Mbps</div>
                    <div class="package-name">Premium</div>
                    <div class="package-price">৳1400<span>/month</span></div>
                    <ul class="package-features">
                        <li><i class="fas fa-check"></i>Unlimited Data</li>
                        <li><i class="fas fa-check"></i>4K Streaming</li>
                        <li><i class="fas fa-check"></i>Priority Support</li>
                    </ul>
                    <a href="register.php" class="btn-package">Get Started</a>
                </div>
            </div>
            <div class="col-md-3">
                <div class="package-card">
                    <div class="speed-badge"><i class="fas fa-wifi me-1"></i>250 Mbps</div>
                    <div class="package-name">Gigabit</div>
                    <div class="package-price">৳2900<span>/month</span></div>
                    <ul class="package-features">
                        <li><i class="fas fa-check"></i>Unlimited Data</li>
                        <li><i class="fas fa-check"></i>Business Grade</li>
                        <li><i class="fas fa-check"></i>Dedicated Support</li>
                    </ul>
                    <a href="register.php" class="btn-package">Get Started</a>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="packages.php" class="btn-outline-custom">See All Packages →</a>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="section features-section">
    <div class="container">
        <h2 class="section-title">Why Choose <span style="color:var(--accent)">NetWave?</span></h2>
        <p class="section-sub">We deliver more than just internet.</p>
        <div class="row g-4">
            <div class="col-md-4"><div class="feature-box">
                <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                <h5>Blazing Fast Speed</h5>
                <p style="color:#6a80a0;font-size:.9rem;">Fiber-optic network delivering consistent speeds up to 250 Mbps for all your needs.</p>
            </div></div>
            <div class="col-md-4"><div class="feature-box">
                <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                <h5>99.9% Uptime</h5>
                <p style="color:#6a80a0;font-size:.9rem;">Reliable connection with redundant infrastructure so you're always online.</p>
            </div></div>
            <div class="col-md-4"><div class="feature-box">
                <div class="feature-icon"><i class="fas fa-headset"></i></div>
                <h5>24/7 Support</h5>
                <p style="color:#6a80a0;font-size:.9rem;">Our technical team is available round the clock to solve any issue quickly.</p>
            </div></div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="footer-brand mb-2"><i class="fas fa-wifi me-2" style="color:var(--accent)"></i>NetWave ISP</div>
                <p style="color:#4a5a70;font-size:.9rem;">Fast, reliable, affordable internet for every home and business in Dhaka.</p>
            </div>
            <div class="col-md-2 mb-4">
                <h6 style="font-family:'Syne',sans-serif;margin-bottom:15px;">Quick Links</h6>
                <div class="footer-links">
                    <a href="index.php">Home</a>
                    <a href="packages.php">Packages</a>
                    <a href="about.php">About Us</a>
                    <a href="contact.php">Contact</a>
                </div>
            </div>
            <div class="col-md-2 mb-4">
                <h6 style="font-family:'Syne',sans-serif;margin-bottom:15px;">Account</h6>
                <div class="footer-links">
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                    <a href="login.php">Admin Panel</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <h6 style="font-family:'Syne',sans-serif;margin-bottom:15px;">Contact</h6>
                <p style="color:#4a5a70;font-size:.9rem;"><i class="fas fa-map-marker-alt me-2" style="color:var(--accent)"></i>House 12, Mirpur, Dhaka-1216</p>
                <p style="color:#4a5a70;font-size:.9rem;"><i class="fas fa-phone me-2" style="color:var(--accent)"></i>01800-000000</p>
                <p style="color:#4a5a70;font-size:.9rem;"><i class="fas fa-envelope me-2" style="color:var(--accent)"></i>support@netwave.com</p>
            </div>
        </div>
        <div class="footer-copy text-center">
            &copy; 2025 NetWave ISP. University Demo Project.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
