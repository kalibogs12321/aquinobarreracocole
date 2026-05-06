<?php ini_set('display_errors', 1); error_reporting(E_ALL); ?>
<?php
require 'Database.php';
require 'MLModel.php';
include 'auth.php';

$db = (new Database())->connect();
$ml = new MLModel($db);

$stats      = $ml->getSummaryStats();
$customers  = $ml->classifyAllCustomers();
$reorders   = $ml->predictReorder();
$products   = $ml->recommendProducts();
$clusters   = $ml->clusterCustomers();
$staff      = $ml->staffInsights();
$thresholds = $ml->trainModel();

$clusterColors = [
    'High Buyer'   => '#065f46',
    'Medium Buyer' => '#92400e',
    'Low Buyer'    => '#7f1d1d',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ML Dashboard — SmartOrder</title>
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

        .ml-wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 36px 20px 80px;
        }

        /* HEADER */
        .ml-header {
            margin-bottom: 32px;
        }
        .eyebrow {
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #fbbf24;
            margin-bottom: 6px;
        }
        .ml-header h1 {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 2.4rem;
            color: #fff;
            margin: 0;
            line-height: 1;
        }
        .ml-header p {
            margin: 8px 0 0;
            font-size: .88rem;
            color: rgba(255,255,255,.4);
        }

        /* STAT TILES */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 28px;
        }
        @media(max-width: 768px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        @media(max-width: 480px) { .stats-grid { grid-template-columns: 1fr; } }

        .stat-tile {
            border-radius: 14px;
            padding: 20px 18px;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.08);
            transition: transform .2s;
        }
        .stat-tile:hover { transform: translateY(-3px); }
        .tile-glow {
            position: absolute;
            width: 100px; height: 100px;
            border-radius: 50%;
            top: -30px; right: -30px;
            opacity: .2;
            filter: blur(28px);
        }
        .tile-icon { font-size: 1.4rem; margin-bottom: 12px; display: block; }
        .tile-num {
            font-family: 'Syne', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            line-height: 1;
            color: white;
        }
        .tile-label {
            font-size: .68rem;
            font-weight: 600;
            color: rgba(255,255,255,.5);
            margin-top: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .t1 { background: linear-gradient(145deg,#1e1b4b,#312e81); }
        .t1 .tile-glow { background: #818cf8; }
        .t2 { background: linear-gradient(145deg,#064e3b,#065f46); }
        .t2 .tile-glow { background: #34d399; }
        .t3 { background: linear-gradient(145deg,#451a03,#92400e); }
        .t3 .tile-glow { background: #fbbf24; }
        .t4 { background: linear-gradient(145deg,#4a0012,#7f1d1d); }
        .t4 .tile-glow { background: #f87171; }
        .t4 .tile-num { font-size: 1.2rem; }

        /* PANELS */
        .panel {
            background: #13162a;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 16px;
            margin-bottom: 20px;
            overflow: hidden;
        }
        .panel-head {
            padding: 14px 22px;
            border-bottom: 1px solid rgba(255,255,255,.05);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .ph-icon {
            width: 30px; height: 30px;
            border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
            font-size: .85rem;
            flex-shrink: 0;
        }
        .panel-head h3 {
            font-family: 'Syne', sans-serif;
            font-size: .92rem;
            font-weight: 700;
            margin: 0;
            color: #e2e8f0;
        }
        .panel-body { padding: 20px 22px; }
        .panel-body.no-pad { padding: 0; }

        /* INSIGHT BOX */
        .insight-box {
            background: rgba(129,140,248,.07);
            border-left: 3px solid #818cf8;
            border-radius: 0 8px 8px 0;
            padding: 11px 15px;
            font-size: .83rem;
            color: rgba(255,255,255,.6);
            margin-bottom: 16px;
            line-height: 1.65;
        }
        .insight-box strong { color: #c4b5fd; }

        /* TABLES */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead th {
            background: rgba(255,255,255,.03);
            color: rgba(255,255,255,.35);
            font-size: .68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 10px 16px;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }
        .data-table thead th.center { text-align: center; }
        .data-table tbody td {
            padding: 12px 16px;
            font-size: .85rem;
            color: rgba(255,255,255,.65);
            border-bottom: 1px solid rgba(255,255,255,.04);
            vertical-align: middle;
        }
        .data-table tbody td.center { text-align: center; }
        .data-table tbody tr:last-child td { border-bottom: none; }
        .data-table tbody tr:hover td { background: rgba(129,140,248,.04); color: #fff; }
        .data-table strong { color: rgba(255,255,255,.85); }

        /* BADGES */
        .ml-badge {
            display: inline-block;
            border-radius: 6px;
            padding: 3px 10px;
            font-size: .72rem;
            font-weight: 700;
        }
        .badge-success { background: rgba(52,211,153,.15); color: #34d399; }
        .badge-warning { background: rgba(251,191,36,.15); color: #fbbf24; }
        .badge-secondary { background: rgba(148,163,184,.12); color: #94a3b8; }
        .badge-danger { background: rgba(248,113,113,.15); color: #f87171; }
        .badge-info { background: rgba(129,140,248,.15); color: #818cf8; }

        /* PROGRESS BARS */
        .prog-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .prog-bar-bg {
            flex: 1;
            height: 6px;
            background: rgba(255,255,255,.08);
            border-radius: 4px;
            overflow: hidden;
        }
        .prog-bar-fill {
            height: 100%;
            border-radius: 4px;
            transition: width .5s ease;
        }
        .prog-val {
            font-size: .78rem;
            font-weight: 700;
            color: rgba(255,255,255,.6);
            min-width: 36px;
            text-align: right;
        }

        /* PRODUCT CARDS */
        .product-card {
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 12px;
            padding: 16px;
            transition: border-color .2s, background .2s;
        }
        .product-card:hover {
            border-color: rgba(129,140,248,.25);
            background: rgba(129,140,248,.05);
        }
        .product-card h5 {
            font-family: 'Syne', sans-serif;
            font-size: .9rem;
            font-weight: 700;
            color: #e2e8f0;
            margin: 0 0 6px;
        }

        /* CLUSTER CARDS */
        .cluster-card {
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 12px;
            overflow: hidden;
        }
        .cluster-head {
            padding: 10px 14px;
            font-family: 'Syne', sans-serif;
            font-size: .82rem;
            font-weight: 700;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .cluster-count {
            background: rgba(255,255,255,.15);
            border-radius: 20px;
            padding: 2px 9px;
            font-size: .72rem;
        }
        .cluster-list { padding: 8px; }
        .cluster-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 7px 8px;
            border-radius: 7px;
            font-size: .82rem;
            color: rgba(255,255,255,.65);
            border-bottom: 1px solid rgba(255,255,255,.04);
        }
        .cluster-item:last-child { border-bottom: none; }
        .cluster-item:hover { background: rgba(255,255,255,.04); }
        .unit-chip {
            background: rgba(255,255,255,.08);
            color: rgba(255,255,255,.5);
            border-radius: 5px;
            padding: 2px 8px;
            font-size: .72rem;
        }

        /* EMPTY / ALERT */
        .empty-state {
            text-align: center;
            padding: 30px;
            color: rgba(255,255,255,.3);
            font-size: .85rem;
        }
        .alert-info-dark {
            background: rgba(129,140,248,.08);
            border: 1px solid rgba(129,140,248,.2);
            border-radius: 10px;
            padding: 12px 16px;
            font-size: .85rem;
            color: rgba(255,255,255,.6);
            margin-top: 14px;
        }
        .alert-info-dark strong { color: #a78bfa; }

        /* HOW IT WORKS */
        .how-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }
        @media(max-width: 640px) { .how-grid { grid-template-columns: repeat(2, 1fr); } }
        .how-step {
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 10px;
            padding: 14px 12px;
            text-align: center;
        }
        .how-step .step-icon { font-size: 1.4rem; margin-bottom: 8px; display: block; }
        .how-step strong {
            font-family: 'Syne', sans-serif;
            font-size: .82rem;
            color: #e2e8f0;
            display: block;
            margin-bottom: 4px;
        }
        .how-step p {
            font-size: .75rem;
            color: rgba(255,255,255,.35);
            margin: 0;
            line-height: 1.5;
        }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="ml-wrap">

    <!-- HEADER -->
    <div class="ml-header">
        <div class="eyebrow">🤖 Machine Learning</div>
        <h1>Smart Analytics Dashboard</h1>
        <p>AI-powered insights from your order data — Classification • Prediction • Recommendation • Clustering</p>
    </div>

    <!-- STAT TILES -->
    <div class="stats-grid">
        <div class="stat-tile t1">
            <div class="tile-glow"></div>
            <span class="tile-icon">📦</span>
            <div class="tile-num"><?php echo $stats['total_orders']; ?></div>
            <div class="tile-label">Total Orders</div>
        </div>
        <div class="stat-tile t2">
            <div class="tile-glow"></div>
            <span class="tile-icon">👥</span>
            <div class="tile-num"><?php echo $stats['total_customers']; ?></div>
            <div class="tile-label">Unique Customers</div>
        </div>
        <div class="stat-tile t3">
            <div class="tile-glow"></div>
            <span class="tile-icon">⭐</span>
            <div class="tile-num"><?php echo $stats['frequent_buyers']; ?></div>
            <div class="tile-label">Frequent Buyers</div>
        </div>
        <div class="stat-tile t4">
            <div class="tile-glow"></div>
            <span class="tile-icon">🏆</span>
            <div class="tile-num"><?php echo htmlspecialchars($stats['top_product']); ?></div>
            <div class="tile-label">Top Product</div>
        </div>
    </div>

    <!-- FEATURE 1: CUSTOMER CLASSIFICATION -->
    <div class="panel">
        <div class="panel-head">
            <div class="ph-icon" style="background:rgba(129,140,248,.12);">🏷️</div>
            <h3>Feature 1: Customer Classification</h3>
        </div>
        <div class="panel-body">
            <div class="insight-box">
                <strong>Algorithm:</strong> Rule-Based Classifier using dataset mean as threshold.
                Mean = <strong><?php echo round($thresholds['mean'], 2); ?></strong> orders. Labels:
                <span class="ml-badge badge-success">Frequent Buyer</span>
                <span class="ml-badge badge-warning">Occasional Buyer</span>
                <span class="ml-badge badge-secondary">New Customer</span>
            </div>
            <?php if (empty($customers)): ?>
                <div class="empty-state">📭 No order data found. Add some orders first!</div>
            <?php else: ?>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Customer Name</th>
                            <th class="center">Total Orders</th>
                            <th class="center">Total Qty</th>
                            <th class="center">ML Classification</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $i => $c): ?>
                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td><strong><?php echo htmlspecialchars($c['name']); ?></strong></td>
                            <td class="center"><?php echo $c['total_orders']; ?></td>
                            <td class="center"><?php echo $c['total_quantity']; ?></td>
                            <td class="center">
                                <?php
                                $badgeClass = match($c['badge']) {
                                    'success'   => 'badge-success',
                                    'warning'   => 'badge-warning',
                                    default     => 'badge-secondary'
                                };
                                ?>
                                <span class="ml-badge <?php echo $badgeClass; ?>">
                                    <?php echo $c['label']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- FEATURE 2: ORDER PREDICTION -->
    <div class="panel">
        <div class="panel-head">
            <div class="ph-icon" style="background:rgba(52,211,153,.1);">🔮</div>
            <h3>Feature 2: Order Prediction (Will They Reorder?)</h3>
        </div>
        <div class="panel-body">
            <div class="insight-box">
                <strong>Algorithm:</strong> Sigmoid scoring via tanh() function.
                Converts order frequency into a 0–100% reorder probability.
                Customers scoring ≥ 60% are predicted to reorder.
            </div>
            <?php if (empty($reorders)): ?>
                <div class="empty-state">📭 No data to predict yet.</div>
            <?php else: ?>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Customer</th>
                            <th class="center">Orders</th>
                            <th>Reorder Probability</th>
                            <th class="center">Prediction</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reorders as $i => $r):
                            $barColor = match($r['bar_class']) {
                                'success' => '#34d399',
                                'warning' => '#fbbf24',
                                default   => '#f87171'
                            };
                            $badgeClass = match($r['bar_class']) {
                                'success' => 'badge-success',
                                'warning' => 'badge-warning',
                                default   => 'badge-danger'
                            };
                        ?>
                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td><strong><?php echo htmlspecialchars($r['name']); ?></strong></td>
                            <td class="center"><?php echo $r['orders']; ?></td>
                            <td>
                                <div class="prog-wrap">
                                    <div class="prog-bar-bg">
                                        <div class="prog-bar-fill"
                                             style="width:<?php echo $r['probability']; ?>%;background:<?php echo $barColor; ?>;"></div>
                                    </div>
                                    <span class="prog-val"><?php echo $r['probability']; ?>%</span>
                                </div>
                            </td>
                            <td class="center">
                                <span class="ml-badge <?php echo $badgeClass; ?>">
                                    <?php echo $r['icon']; ?> <?php echo $r['prediction']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- FEATURE 3: PRODUCT RECOMMENDATION -->
    <div class="panel">
        <div class="panel-head">
            <div class="ph-icon" style="background:rgba(251,191,36,.1);">💡</div>
            <h3>Feature 3: Product Recommendation</h3>
        </div>
        <div class="panel-body">
            <div class="insight-box">
                <strong>Algorithm:</strong> Popularity-Based Collaborative Filtering.
                Products ranked by total quantity sold vs. top-selling item.
            </div>
            <?php if (empty($products)): ?>
                <div class="empty-state">📭 No product data found.</div>
            <?php else: ?>
            <div class="row g-3">
                <?php foreach ($products as $p):
                    $barColor = match($p['bar_class']) {
                        'success' => '#34d399',
                        'warning' => '#fbbf24',
                        default   => '#f87171'
                    };
                    $badgeClass = match($p['bar_class']) {
                        'success' => 'badge-success',
                        'warning' => 'badge-warning',
                        default   => 'badge-danger'
                    };
                ?>
                <div class="col-md-6">
                    <div class="product-card">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5><?php echo htmlspecialchars($p['product']); ?></h5>
                            <span class="ml-badge <?php echo $badgeClass; ?>">
                                <?php echo $p['tag_icon']; ?> <?php echo $p['recommend_tag']; ?>
                            </span>
                        </div>
                        <div style="font-size:.78rem;color:rgba(255,255,255,.4);margin-bottom:10px;">
                            Ordered <?php echo $p['times_ordered']; ?> times &bull;
                            <?php echo $p['total_qty']; ?> units sold
                        </div>
                        <div class="prog-wrap">
                            <div class="prog-bar-bg">
                                <div class="prog-bar-fill"
                                     style="width:<?php echo $p['score']; ?>%;background:<?php echo $barColor; ?>;"></div>
                            </div>
                            <span class="prog-val"><?php echo $p['score']; ?>%</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="alert-info-dark">
                <strong>ML Recommendation:</strong> Feature
                <strong><?php echo htmlspecialchars($products[0]['product']); ?></strong>
                first — it drives the most sales.
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- FEATURE 4: CUSTOMER CLUSTERING -->
    <div class="panel">
        <div class="panel-head">
            <div class="ph-icon" style="background:rgba(248,113,113,.1);">🧩</div>
            <h3>Feature 4: Customer Clustering (K-Means Style)</h3>
        </div>
        <div class="panel-body">
            <div class="insight-box">
                <strong>Algorithm:</strong> 3-Segment K-Means inspired clustering on total quantity.
                Centroid-based split: High / Medium / Low Buyer.
            </div>
            <?php
            $clusterTotal = 0;
            foreach ($clusters as $members) { $clusterTotal += count($members); }
            ?>
            <?php if ($clusterTotal === 0): ?>
                <div class="empty-state">📭 No data to cluster yet.</div>
            <?php else: ?>
            <div class="row g-3">
                <?php
                $clusterStyles = [
                    'High Buyer'   => ['bg' => 'linear-gradient(135deg,#064e3b,#065f46)', 'badge' => 'badge-success'],
                    'Medium Buyer' => ['bg' => 'linear-gradient(135deg,#451a03,#92400e)', 'badge' => 'badge-warning'],
                    'Low Buyer'    => ['bg' => 'linear-gradient(135deg,#4a0012,#7f1d1d)', 'badge' => 'badge-danger'],
                ];
                foreach ($clusters as $segment => $members):
                    $style = $clusterStyles[$segment] ?? ['bg' => '#1e2235', 'badge' => 'badge-secondary'];
                ?>
                <div class="col-md-4">
                    <div class="cluster-card">
                        <div class="cluster-head" style="background:<?php echo $style['bg']; ?>;">
                            <span><?php echo $segment; ?></span>
                            <span class="cluster-count"><?php echo count($members); ?></span>
                        </div>
                        <div class="cluster-list">
                            <?php if (empty($members)): ?>
                                <div style="padding:12px;font-size:.8rem;color:rgba(255,255,255,.3);text-align:center;">No customers</div>
                            <?php else: ?>
                                <?php foreach ($members as $m): ?>
                                <div class="cluster-item">
                                    <span><?php echo htmlspecialchars($m['name']); ?></span>
                                    <span class="unit-chip"><?php echo $m['total_quantity']; ?> units</span>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="alert-info-dark" style="margin-top:14px;">
                <strong>Business Insight:</strong>
                Reward <strong>High Buyers</strong>, upsell to <strong>Medium Buyers</strong>,
                re-engage <strong>Low Buyers</strong> with promotions.
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- FEATURE 5: STAFF INSIGHTS -->
    <?php if (!empty($staff)): ?>
    <div class="panel">
        <div class="panel-head">
            <div class="ph-icon" style="background:rgba(52,211,153,.1);">👨‍💼</div>
            <h3>Feature 5: Staff Performance Insight</h3>
        </div>
        <div class="panel-body">
            <div class="insight-box">
                <strong>Algorithm:</strong> Ranking by orders processed relative to top performer.
            </div>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Staff</th>
                            <th class="center">Orders</th>
                            <th class="center">Items</th>
                            <th>Performance</th>
                            <th class="center">Badge</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($staff as $i => $s):
                            $barColor = match($s['rank_class']) {
                                'success' => '#34d399',
                                'warning' => '#fbbf24',
                                default   => '#f87171'
                            };
                            $badgeClass = match($s['rank_class']) {
                                'success' => 'badge-success',
                                'warning' => 'badge-warning',
                                default   => 'badge-danger'
                            };
                        ?>
                        <tr>
                            <td>
                                <?php
                                if ($i === 0) echo '🥇';
                                elseif ($i === 1) echo '🥈';
                                elseif ($i === 2) echo '🥉';
                                else echo $i + 1;
                                ?>
                            </td>
                            <td><strong><?php echo htmlspecialchars($s['username']); ?></strong></td>
                            <td class="center"><?php echo $s['orders_processed']; ?></td>
                            <td class="center"><?php echo $s['total_items']; ?></td>
                            <td>
                                <div class="prog-wrap">
                                    <div class="prog-bar-bg">
                                        <div class="prog-bar-fill"
                                             style="width:<?php echo $s['pct']; ?>%;background:<?php echo $barColor; ?>;"></div>
                                    </div>
                                    <span class="prog-val"><?php echo $s['pct']; ?>%</span>
                                </div>
                            </td>
                            <td class="center">
                                <span class="ml-badge <?php echo $badgeClass; ?>">
                                    <?php echo $s['badge']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- HOW IT WORKS -->
    <div class="panel">
        <div class="panel-head">
            <div class="ph-icon" style="background:rgba(129,140,248,.12);">⚙️</div>
            <h3>How This ML Works</h3>
        </div>
        <div class="panel-body">
            <div class="how-grid">
                <div class="how-step">
                    <span class="step-icon">📥</span>
                    <strong>1. Data Input</strong>
                    <p>From MySQL orders &amp; customers tables</p>
                </div>
                <div class="how-step">
                    <span class="step-icon">⚙️</span>
                    <strong>2. Preprocessing</strong>
                    <p>preprocessData() aggregates records</p>
                </div>
                <div class="how-step">
                    <span class="step-icon">🧠</span>
                    <strong>3. ML Processing</strong>
                    <p>trainModel() + predict() run algorithms</p>
                </div>
                <div class="how-step">
                    <span class="step-icon">📊</span>
                    <strong>4. Output</strong>
                    <p>Results shown as tables, badges &amp; bars</p>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>