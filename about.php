<?php
include 'auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About — SmartOrder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: #0c0e1a;
            font-family: 'DM Sans', sans-serif;
            color: #e2e8f0;
        }
        .sys-navbar .brand span {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            background: linear-gradient(135deg,#818cf8,#c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .sys-navbar .nav-links a { color: rgba(255,255,255,.5); font-size: .82rem; }
        .sys-navbar .nav-links a:hover { color: white; background: rgba(255,255,255,.06); }
        .sys-navbar .nav-links a.ml-link { color: #fbbf24; }
        .sys-navbar .nav-links a.logout-link { color: #f87171; }

        .about-wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 36px 20px 80px;
        }

        /* HEADER */
        .about-header {
            margin-bottom: 32px;
        }
        .eyebrow {
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #818cf8;
            margin-bottom: 6px;
        }
        .about-header h1 {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 2.4rem;
            color: #fff;
            margin: 0;
            line-height: 1;
        }
        .about-header p {
            margin: 8px 0 0;
            font-size: .88rem;
            color: rgba(255,255,255,.4);
        }

        /* PANELS */
        .panel {
            background: #13162a;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 16px;
            margin-bottom: 20px;
            overflow: hidden;
        }
        .panel-head {
            padding: 16px 22px;
            border-bottom: 1px solid rgba(255,255,255,.05);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .ph-icon {
            width: 32px; height: 32px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: .9rem;
            flex-shrink: 0;
        }
        .panel-head h3 {
            font-family: 'Syne', sans-serif;
            font-size: .95rem;
            font-weight: 700;
            margin: 0;
            color: #e2e8f0;
        }
        .panel-body { padding: 22px; }

        /* OVERVIEW TEXT */
        .overview-text {
            font-size: .93rem;
            color: rgba(255,255,255,.65);
            line-height: 1.8;
            margin: 0;
        }
        .overview-text strong { color: #c4b5fd; }

        /* FEATURE CARDS */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }
        @media(max-width: 768px) { .features-grid { grid-template-columns: 1fr 1fr; } }
        @media(max-width: 480px) { .features-grid { grid-template-columns: 1fr; } }

        .feature-card {
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 12px;
            padding: 18px;
            transition: transform .2s, border-color .2s, background .2s;
        }
        .feature-card:hover {
            transform: translateY(-3px);
            border-color: rgba(129,140,248,.3);
            background: rgba(129,140,248,.06);
        }
        .feature-icon {
            font-size: 1.6rem;
            margin-bottom: 10px;
            display: block;
        }
        .feature-card strong {
            font-family: 'Syne', sans-serif;
            font-size: .9rem;
            font-weight: 700;
            color: #e2e8f0;
            display: block;
            margin-bottom: 5px;
        }
        .feature-card p {
            font-size: .8rem;
            color: rgba(255,255,255,.45);
            margin: 0;
            line-height: 1.6;
        }

        /* PURPOSE */
        .purpose-box {
            background: rgba(129,140,248,.08);
            border-left: 3px solid #818cf8;
            border-radius: 0 10px 10px 0;
            padding: 14px 18px;
            margin-bottom: 16px;
            font-size: .88rem;
            color: rgba(255,255,255,.65);
            line-height: 1.75;
        }
        .tech-note {
            font-size: .82rem;
            color: rgba(255,255,255,.35);
            margin: 0;
            line-height: 1.7;
        }
        .tech-note strong { color: #a78bfa; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="about-wrap">

    <!-- HEADER -->
    <div class="about-header">
        <div class="eyebrow">ℹ️ About</div>
        <h1>About the System</h1>
        <p>Smart Order Management System — built for ITEL 203 Web Systems and Technologies.</p>
    </div>

    <!-- SYSTEM OVERVIEW -->
    <div class="panel">
        <div class="panel-head">
            <div class="ph-icon" style="background:rgba(129,140,248,.12);">📖</div>
            <h3>System Overview</h3>
        </div>
        <div class="panel-body">
            <p class="overview-text">
                This system is a <strong>Smart Order and Customer Management System</strong> designed
                to help small businesses efficiently manage customer information and track orders in real time.
                It combines standard CRUD operations with <strong>Machine Learning insights</strong>
                to provide data-driven decisions for business growth.
            </p>
        </div>
    </div>

    <!-- FEATURES -->
    <div class="panel">
        <div class="panel-head">
            <div class="ph-icon" style="background:rgba(52,211,153,.1);">⚙️</div>
            <h3>Features</h3>
        </div>
        <div class="panel-body">
            <div class="features-grid">
                <?php
                $features = [
                    ['📦', 'Order Management',    'Add, view, and cancel customer orders in real time.'],
                    ['👥', 'Customer Management', 'Track and manage all customer records easily.'],
                    ['📋', 'Reports',             'View complete order and customer reports with action controls.'],
                    ['🤖', 'ML Dashboard',        'AI-powered insights: classification, prediction, recommendation, clustering.'],
                    ['🔐', 'Authentication',      'Secure login and registration system for staff.'],
                    ['📊', 'Dashboard Overview',  'At-a-glance stats for orders, customers, and top products.'],
                ];
                foreach ($features as [$icon, $title, $desc]):
                ?>
                <div class="feature-card">
                    <span class="feature-icon"><?php echo $icon; ?></span>
                    <strong><?php echo $title; ?></strong>
                    <p><?php echo $desc; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- PURPOSE -->
    <div class="panel">
        <div class="panel-head">
            <div class="ph-icon" style="background:rgba(251,191,36,.1);">🎯</div>
            <h3>Purpose</h3>
        </div>
        <div class="panel-body">
            <div class="purpose-box">
                The goal of this system is to simplify business operations by organizing customer and order data,
                and to apply basic Machine Learning algorithms to generate intelligent insights —
                helping business owners make smarter, data-driven decisions.
            </div>
            <p class="tech-note">
                Built as <strong>PT #2 &amp; PT #3</strong> for ITEL 203 — Web Systems and Technologies.
                Technologies used: <strong>PHP (OOP)</strong>, <strong>MySQL</strong>,
                <strong>Bootstrap 5</strong>, <strong>PDO</strong>, and <strong>ML algorithms</strong>
                implemented without external libraries.
            </p>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>