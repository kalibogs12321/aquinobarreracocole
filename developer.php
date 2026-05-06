<?php include 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Developers — SmartOrder</title>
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

        .dev-wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 36px 20px 80px;
        }

        /* HEADER */
        .dev-header {
            margin-bottom: 36px;
        }
        .eyebrow {
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #818cf8;
            margin-bottom: 6px;
        }
        .dev-header h1 {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 2.4rem;
            color: #fff;
            margin: 0;
            line-height: 1;
        }
        .dev-header p {
            margin: 8px 0 0;
            font-size: .88rem;
            color: rgba(255,255,255,.4);
        }

        /* DEV CARDS GRID */
        .dev-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 28px;
        }
        @media(max-width: 768px) { .dev-grid { grid-template-columns: 1fr; max-width: 380px; margin-left: auto; margin-right: auto; } }

        .dev-card {
            background: #13162a;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 16px;
            overflow: hidden;
            transition: transform .25s, box-shadow .25s, border-color .25s;
        }
        .dev-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0,0,0,.5);
            border-color: rgba(129,140,248,.3);
        }

        /* PHOTO AREA — fixed height, no overflow */
        .dev-photo-wrap {
            width: 100%;
            height: 240px;
            overflow: hidden;
            position: relative;
            background: #1a1d35;
        }
        .dev-photo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
            display: block;
            transition: transform .4s ease;
        }
        .dev-card:hover .dev-photo-wrap img {
            transform: scale(1.04);
        }
        .dev-photo-wrap .photo-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, transparent 50%, rgba(12,14,26,0.85) 100%);
        }

        /* CARD BODY */
        .dev-info {
            padding: 18px 20px 22px;
        }
        .dev-info h5 {
            font-family: 'Syne', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: #fff;
            margin: 0 0 8px;
        }
        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(129,140,248,.12);
            border: 1px solid rgba(129,140,248,.2);
            color: #a78bfa;
            border-radius: 20px;
            padding: 3px 12px;
            font-size: .72rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .dev-info p {
            font-size: .82rem;
            color: rgba(255,255,255,.45);
            margin: 0;
            line-height: 1.65;
        }

        /* PANEL */
        .panel {
            background: #13162a;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 16px;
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

        /* TECH STACK */
        .tech-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 10px;
        }
        @media(max-width: 768px) { .tech-grid { grid-template-columns: repeat(3, 1fr); } }
        @media(max-width: 480px) { .tech-grid { grid-template-columns: repeat(2, 1fr); } }

        .tech-chip {
            border-radius: 10px;
            padding: 12px 8px;
            text-align: center;
            font-size: .78rem;
            font-weight: 700;
            font-family: 'Syne', sans-serif;
            color: white;
            letter-spacing: .3px;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="dev-wrap">

    <!-- HEADER -->
    <div class="dev-header">
        <div class="eyebrow">👨‍💻 Team</div>
        <h1>Meet the Developers</h1>
        <p>The team behind the Smart Order Management System — ITEL 203.</p>
    </div>

    <!-- DEVELOPER CARDS -->
    <div class="dev-grid">

        <div class="dev-card">
            <div class="dev-photo-wrap">
                <img src="images/gab.jpg" alt="Gabrielle Christian Aquino">
                <div class="photo-overlay"></div>
            </div>
            <div class="dev-info">
                <h5>Gabrielle Christian Aquino</h5>
                <div class="role-badge">🎨 Front-end Developer</div>
                <p>Focused on UI design, layout, and user experience improvements across all pages.</p>
            </div>
        </div>

        <div class="dev-card">
            <div class="dev-photo-wrap">
                <img src="images/jm.jpg" alt="John Michael Barrera">
                <div class="photo-overlay"></div>
            </div>
            <div class="dev-info">
                <h5>John Michael Barrera</h5>
                <div class="role-badge">⚙️ Full-stack Developer</div>
                <p>Responsible for system architecture, backend logic, and database integration.</p>
            </div>
        </div>

        <div class="dev-card">
            <div class="dev-photo-wrap">
                <img src="images/jerwin.jpg" alt="Jerwin Cocole">
                <div class="photo-overlay"></div>
            </div>
            <div class="dev-info">
                <h5>Jerwin Cocole</h5>
                <div class="role-badge">🧪 System Tester</div>
                <p>Handles testing, debugging, and ensuring system reliability across all features.</p>
            </div>
        </div>

    </div>

    <!-- TECH STACK -->
    <div class="panel">
        <div class="panel-head">
            <div class="ph-icon" style="background:rgba(129,140,248,.12);">🛠️</div>
            <h3>Technologies Used</h3>
        </div>
        <div class="panel-body">
            <div class="tech-grid">
                <?php
                $techs = [
                    ['PHP OOP',       'linear-gradient(135deg,#667eea,#764ba2)'],
                    ['MySQL / PDO',   'linear-gradient(135deg,#11998e,#38ef7d)'],
                    ['Bootstrap 5',   'linear-gradient(135deg,#a78bfa,#7c3aed)'],
                    ['ML Algorithms', 'linear-gradient(135deg,#f7971e,#ffd200)'],
                    ['InfinityFree',  'linear-gradient(135deg,#f953c6,#b91d73)'],
                    ['GitHub',        'linear-gradient(135deg,#2c3e50,#4a5568)'],
                ];
                foreach ($techs as [$name, $bg]):
                ?>
                <div class="tech-chip" style="background:<?php echo $bg; ?>;">
                    <?php echo $name; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>