<?php
require 'Database.php';
include 'auth.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

$db        = (new Database())->connect();
$orders    = $db->query("SELECT * FROM orders ORDER BY id DESC");
$customers = $db->query("SELECT * FROM customers ORDER BY id DESC");

$totalOrders    = $db->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalCustomers = $db->query("SELECT COUNT(DISTINCT customer_name) FROM orders")->fetchColumn();
$cancelledCount = $db->query("SELECT COUNT(*) FROM orders WHERE status = 'cancelled'")->fetchColumn() ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reports — SmartOrder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
        html, body {
            background: #0d0f1a !important;
            background-image: none !important;
            color: #e2e8f0;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .sys-navbar {
            background: rgba(12, 14, 26, 0.97) !important;
            background-image: none !important;
        }

        .page-wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1.5rem 4rem;
        }

        .reports-overline {
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #7c83ff;
            margin-bottom: 0.5rem;
        }

        .reports-title {
            font-size: 2.8rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.02em;
            margin: 0 0 0.4rem;
        }

        .reports-sub {
            color: #6b7280;
            font-size: 0.95rem;
            margin-bottom: 2rem;
        }

        .live-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            color: #34d399;
            background: rgba(52, 211, 153, 0.1);
            border: 1px solid rgba(52, 211, 153, 0.25);
            border-radius: 999px;
            padding: 4px 12px;
            float: right;
            margin-top: 0.5rem;
        }

        .live-badge::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #34d399;
            display: inline-block;
        }

        .stat-card {
            border-radius: 16px;
            padding: 1.6rem 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .stat-card-orders {
            background: linear-gradient(145deg, #1e1b4b, #312e81);
            border: 1px solid rgba(129, 140, 248, 0.15);
        }

        .stat-card-customers {
            background: linear-gradient(145deg, #064e3b, #065f46);
            border: 1px solid rgba(52, 211, 153, 0.15);
        }

        .stat-card-cancelled {
            background: linear-gradient(145deg, #431407, #7c2d12);
            border: 1px solid rgba(251, 146, 60, 0.15);
        }

        .stat-icon-wrap {
            font-size: 1.5rem;
            margin-bottom: 0.25rem;
        }

        .stat-number {
            font-size: 2.4rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.02em;
            line-height: 1;
        }

        .stat-label {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.55);
        }

        .section-card {
            background: #12151f;
            border: 1px solid #1e2235;
            border-radius: 16px;
            margin-bottom: 1.5rem;
            overflow: hidden;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid #1e2235;
        }

        .section-header-icon {
            font-size: 1.1rem;
        }

        .section-header-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #c7d2fe;
        }

        .styled-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }

        .styled-table thead tr {
            background: #0d0f1a !important;
        }

        .styled-table thead th {
            background: #0d0f1a !important;
            padding: 0.75rem 1.25rem;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #6b7280 !important;
            border-bottom: 1px solid #1e2235;
            white-space: nowrap;
        }

        .styled-table td {
            padding: 0.85rem 1.25rem;
            color: #cbd5e1;
            border-bottom: 1px solid #1a1d2e;
            vertical-align: middle;
        }

        .styled-table tbody tr:last-child td {
            border-bottom: none;
        }

        .styled-table tbody tr:hover td {
            background: #1a1d2e;
        }

        .id-badge {
            display: inline-block;
            background: #1e2235;
            color: #7c83ff;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 6px;
        }

        .btn-cancel {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.78rem;
            font-weight: 600;
            color: #f87171;
            background: rgba(248, 113, 113, 0.1);
            border: 1px solid rgba(248, 113, 113, 0.25);
            border-radius: 8px;
            padding: 5px 12px;
            text-decoration: none;
            transition: background 0.15s, border-color 0.15s;
        }

        .btn-cancel:hover {
            background: rgba(248, 113, 113, 0.2);
            border-color: rgba(248, 113, 113, 0.5);
            color: #f87171;
        }

        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #4b5563;
            font-size: 0.875rem;
        }
       .sys-navbar .brand span {
    background: linear-gradient(135deg, #667eea, #a78bfa) !important;
    -webkit-background-clip: text !important;
    -webkit-text-fill-color: transparent !important;
    background-clip: text !important;
}

.sys-navbar .nav-links a {
    color: rgba(255, 255, 255, 0.75) !important;
    -webkit-text-fill-color: rgba(255, 255, 255, 0.75) !important;
}

.sys-navbar .nav-links a:hover {
    color: white !important;
    -webkit-text-fill-color: white !important;
}

.sys-navbar .nav-links a.ml-link {
    color: #ffd369 !important;
    -webkit-text-fill-color: #ffd369 !important;
}

.sys-navbar .nav-links a.logout-link {
    color: #ff8080 !important;
    -webkit-text-fill-color: #ff8080 !important;
}
    </style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="page-wrap">

    <!-- HERO -->
    <div class="mb-4">
        <span class="live-badge">Live Data</span>
        <div class="reports-overline">Overview</div>
        <h1 class="reports-title">Reports</h1>
        <p class="reports-sub">Full view of all recorded orders and registered customers.</p>
    </div>

    <!-- STAT CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="stat-card stat-card-orders">
                <div class="stat-icon-wrap">📦</div>
                <div class="stat-number"><?php echo $totalOrders; ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="stat-card stat-card-customers">
                <div class="stat-icon-wrap">👥</div>
                <div class="stat-number"><?php echo $totalCustomers; ?></div>
                <div class="stat-label">Unique Customers</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="stat-card stat-card-cancelled">
                <div class="stat-icon-wrap">🚫</div>
                <div class="stat-number"><?php echo $cancelledCount; ?></div>
                <div class="stat-label">Cancelled Orders</div>
            </div>
        </div>
    </div>

    <!-- ORDERS TABLE -->
    <div class="section-card">
        <div class="section-header">
            <span class="section-header-icon">🧾</span>
            <span class="section-header-title">All Orders</span>
        </div>
        <div class="table-responsive">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Qty</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $hasOrders = false;
                    while ($row = $orders->fetch(PDO::FETCH_ASSOC)):
                        $hasOrders = true;
                    ?>
                    <tr>
                        <td><span class="id-badge">#<?php echo $row['id']; ?></span></td>
                        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['product']); ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                        <td>
                            <a href="cancel_order.php?id=<?php echo $row['id']; ?>"
                               class="btn-cancel"
                               onclick="return confirm('Cancel this order?')">
                                ✕ Cancel
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if (!$hasOrders): ?>
                    <tr><td colspan="5" class="empty-state">No orders found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- CUSTOMERS TABLE -->
    <div class="section-card">
        <div class="section-header">
            <span class="section-header-icon">👥</span>
            <span class="section-header-title">All Customers</span>
        </div>
        <div class="table-responsive">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $hasCustomers = false;
                    while ($row = $customers->fetch(PDO::FETCH_ASSOC)):
                        $hasCustomers = true;
                    ?>
                    <tr>
                        <td><span class="id-badge">#<?php echo $row['id']; ?></span></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td>
                            <a href="delete_customer.php?id=<?php echo $row['id']; ?>"
                               class="btn-cancel"
                               onclick="return confirm('Remove this customer?')">
                                ✕ Remove
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if (!$hasCustomers): ?>
                    <tr><td colspan="3" class="empty-state">No customers found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>