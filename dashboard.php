<?php
require 'Database.php';
include 'auth.php';
$db = (new Database())->connect();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$orders    = $db->query("SELECT * FROM orders ORDER BY id DESC");
$customers = $db->query("SELECT * FROM customers ORDER BY id DESC");

$totalOrders    = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalCustomers = $db->query("SELECT COUNT(DISTINCT customer_name) FROM orders")->fetchColumn();
$topProduct     = $db->query("SELECT product FROM orders GROUP BY product ORDER BY SUM(quantity) DESC LIMIT 1")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — SmartOrder</title>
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
            font-size: 1.15rem;
            background: linear-gradient(135deg,#818cf8,#c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .sys-navbar .nav-links a {
            font-size: .82rem;
            font-weight: 500;
            color: rgba(255,255,255,.5);
        }
        .sys-navbar .nav-links a:hover { color: white; background: rgba(255,255,255,.06); }
        .sys-navbar .nav-links a.ml-link { color: #fbbf24; border-color: rgba(251,191,36,.25); }
        .sys-navbar .nav-links a.logout-link { color: #f87171; }

        .dash-wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 36px 20px 80px;
        }
        .dash-header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-bottom: 32px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .dash-header .eyebrow {
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #818cf8;
            margin-bottom: 6px;
        }
        .dash-header h1 {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 2.4rem;
            color: #fff;
            margin: 0;
            line-height: 1;
        }
        .dash-header p {
            margin: 8px 0 0;
            font-size: .88rem;
            color: rgba(255,255,255,.4);
        }
        .live-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            background: rgba(52,211,153,.08);
            border: 1px solid rgba(52,211,153,.2);
            border-radius: 20px;
            padding: 6px 14px;
            font-size: .75rem;
            font-weight: 600;
            color: #34d399;
        }
        .live-dot {
            width: 7px; height: 7px;
            background: #34d399;
            border-radius: 50%;
            animation: blink 2s infinite;
        }
        @keyframes blink {
            0%,100% { opacity:1; } 50% { opacity:.3; }
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 16px;
            margin-bottom: 28px;
        }
        @media(max-width:640px){ .stats-grid { grid-template-columns:1fr; } }

        .stat-tile {
            border-radius: 16px;
            padding: 24px 22px;
            position: relative;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
            border: 1px solid rgba(255,255,255,.08);
        }
        .stat-tile:hover { transform: translateY(-4px); box-shadow: 0 20px 40px rgba(0,0,0,.5); }
        .tile-glow {
            position: absolute;
            width: 130px; height: 130px;
            border-radius: 50%;
            top: -40px; right: -40px;
            opacity: .2;
            filter: blur(35px);
        }
        .tile-icon { font-size: 1.5rem; margin-bottom: 16px; display: block; }
        .tile-num {
            font-family: 'Syne', sans-serif;
            font-size: 2.6rem;
            font-weight: 800;
            line-height: 1;
            color: white;
        }
        .tile-label {
            font-size: .72rem;
            font-weight: 600;
            color: rgba(255,255,255,.55);
            margin-top: 6px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }
        .tile-orders   { background: linear-gradient(145deg,#1e1b4b,#312e81); }
        .tile-orders .tile-glow { background: #818cf8; }
        .tile-customers { background: linear-gradient(145deg,#064e3b,#065f46); }
        .tile-customers .tile-glow { background: #34d399; }
        .tile-top { background: linear-gradient(145deg,#451a03,#92400e); }
        .tile-top .tile-glow { background: #fbbf24; }
        .tile-top .tile-num { font-size: 1.6rem; }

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
        .panel-body { padding: 20px 22px; }
        .panel-body.no-pad { padding: 0; }

        .order-form-grid {
            display: grid;
            grid-template-columns: 2fr 2fr 1fr auto;
            gap: 12px;
            align-items: end;
        }
        @media(max-width:768px){ .order-form-grid { grid-template-columns: 1fr 1fr; } }
        @media(max-width:500px){ .order-form-grid { grid-template-columns: 1fr; } }

        .field-group label {
            display: block;
            font-size: .7rem;
            font-weight: 600;
            color: rgba(255,255,255,.4);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 7px;
        }
        .field-group input,
        .field-group select {
            width: 100%;
            background: rgba(255,255,255,.05);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 10px;
            padding: 11px 14px;
            color: #e2e8f0;
            font-family: 'DM Sans', sans-serif;
            font-size: .88rem;
            outline: none;
            transition: border-color .2s, background .2s;
            -webkit-appearance: none;
        }
        .field-group input::placeholder { color: rgba(255,255,255,.22); }
        .field-group input:focus,
        .field-group select:focus {
            border-color: #818cf8;
            background: rgba(129,140,248,.07);
        }
        .field-group select option { background: #1e2235; color: #e2e8f0; }

        .btn-add {
            background: linear-gradient(135deg,#818cf8,#a78bfa);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 11px 22px;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: .88rem;
            cursor: pointer;
            white-space: nowrap;
            transition: opacity .2s, transform .15s;
            letter-spacing: .3px;
        }
        .btn-add:hover { opacity: .88; transform: translateY(-1px); }

        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead th {
            background: rgba(255,255,255,.03);
            color: rgba(255,255,255,.35);
            font-size: .7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 12px 20px;
            text-align: left;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }
        .data-table tbody td {
            padding: 14px 20px;
            font-size: .87rem;
            color: rgba(255,255,255,.7);
            border-bottom: 1px solid rgba(255,255,255,.04);
            vertical-align: middle;
        }
        .data-table tbody tr:last-child td { border-bottom: none; }
        .data-table tbody tr:hover td { background: rgba(129,140,248,.04); color: #fff; }

        .id-chip {
            display: inline-block;
            background: rgba(129,140,248,.15);
            color: #818cf8;
            border-radius: 6px;
            padding: 2px 9px;
            font-size: .78rem;
            font-weight: 700;
            font-family: 'Syne', sans-serif;
        }
        .product-tag {
            display: inline-block;
            background: rgba(52,211,153,.1);
            color: #34d399;
            border-radius: 6px;
            padding: 3px 10px;
            font-size: .78rem;
            font-weight: 500;
        }
        .qty-badge {
            display: inline-block;
            background: rgba(251,191,36,.1);
            color: #fbbf24;
            border-radius: 6px;
            padding: 3px 10px;
            font-size: .78rem;
            font-weight: 600;
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: rgba(255,255,255,.25);
            font-size: .88rem;
        }
        .empty-state .empty-icon { font-size: 2rem; margin-bottom: 8px; display: block; opacity: .35; }
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="dash-wrap">

    <div class="dash-header">
        <div>
            <div class="eyebrow">Overview</div>
            <h1>Dashboard</h1>
            <p>Manage orders and customers for your business in one place.</p>
        </div>
        <div class="live-badge">
            <span class="live-dot"></span> Live Data
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-tile tile-orders">
            <div class="tile-glow"></div>
            <span class="tile-icon">📦</span>
            <div class="tile-num"><?php echo $totalOrders; ?></div>
            <div class="tile-label">Total Orders</div>
        </div>
        <div class="stat-tile tile-customers">
            <div class="tile-glow"></div>
            <span class="tile-icon">👥</span>
            <div class="tile-num"><?php echo $totalCustomers; ?></div>
            <div class="tile-label">Unique Customers</div>
        </div>
        <div class="stat-tile tile-top">
            <div class="tile-glow"></div>
            <span class="tile-icon">🏆</span>
            <div class="tile-num"><?php echo $topProduct ? htmlspecialchars($topProduct) : '—'; ?></div>
            <div class="tile-label">Top Product</div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div class="ph-icon" style="background:rgba(129,140,248,.12);">➕</div>
            <h3>Add New Order</h3>
        </div>
        <div class="panel-body">
            <form action="add_order.php" method="POST">
                <div class="order-form-grid">
                    <div class="field-group">
                        <label>Customer Name</label>
                        <input type="text" name="customer_name" placeholder="Enter customer name" required>
                    </div>
                    <div class="field-group">
                        <label>Product</label>
                        <select name="product" required>
                            <option value="">Select product…</option>
                            <option>Burger</option>
                            <option>Pizza</option>
                            <option>Milk Tea</option>
                            <option>Fries</option>
                        </select>
                    </div>
                    <div class="field-group">
                        <label>Quantity</label>
                        <input type="number" name="quantity" placeholder="Qty" min="1" required>
                    </div>
                    <div>
                        <button type="submit" class="btn-add">Add Order</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div class="ph-icon" style="background:rgba(52,211,153,.1);">🧾</div>
            <h3>Recent Orders</h3>
        </div>
        <div class="panel-body no-pad">
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Customer</th><th>Product</th><th>Quantity</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $orderRows = $orders->fetchAll(PDO::FETCH_ASSOC);
                        if (empty($orderRows)): ?>
                        <tr><td colspan="4">
                            <div class="empty-state">
                                <span class="empty-icon">📭</span>
                                No orders yet — add your first order above.
                            </div>
                        </td></tr>
                        <?php else: foreach ($orderRows as $row): ?>
                        <tr>
                            <td><span class="id-chip">#<?php echo $row['id']; ?></span></td>
                            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                            <td><span class="product-tag"><?php echo htmlspecialchars($row['product']); ?></span></td>
                            <td><span class="qty-badge">×<?php echo $row['quantity']; ?></span></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head">
            <div class="ph-icon" style="background:rgba(251,191,36,.1);">👥</div>
            <h3>Customers</h3>
        </div>
        <div class="panel-body no-pad">
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr><th>ID</th><th>Name</th></tr>
                    </thead>
                    <tbody>
                        <?php
                        $customerRows = $customers->fetchAll(PDO::FETCH_ASSOC);
                        if (empty($customerRows)): ?>
                        <tr><td colspan="2">
                            <div class="empty-state">
                                <span class="empty-icon">👤</span>
                                No customers found yet.
                            </div>
                        </td></tr>
                        <?php else: foreach ($customerRows as $row): ?>
                        <tr>
                            <td><span class="id-chip">#<?php echo $row['id']; ?></span></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                        </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>