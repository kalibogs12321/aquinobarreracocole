<?php
require 'Database.php';
include 'auth.php';
$db = (new Database())->connect();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$customers      = $db->query("SELECT * FROM customers ORDER BY id DESC");
$totalCustomers = $db->query("SELECT COUNT(*) FROM customers")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customers — SmartOrder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="page-wrap">

    <!-- HERO -->
    <div class="page-hero">
        <span class="hero-badge">👥 Customers</span>
        <h2>Customer Management</h2>
        <p>View and manage all registered customers in the system.</p>
    </div>

    <!-- STAT -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card" style="background:linear-gradient(135deg,#11998e,#38ef7d);color:white;">
                <div class="stat-icon">👥</div>
                <div class="stat-number"><?php echo $totalCustomers; ?></div>
                <div class="stat-label">Total Customers</div>
            </div>
        </div>
    </div>

    <!-- CUSTOMERS TABLE -->
    <div class="section-card">
        <div class="section-title">👥 All Customers</div>
        <div class="section-body p-0">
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
                        <?php while ($row = $customers->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td>
                                <a href="delete_customer.php?id=<?php echo $row['id']; ?>"
                                   class="btn-danger-custom"
                                   onclick="return confirm('Remove this customer?')">
                                    Remove
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
