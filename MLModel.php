<?php
/**
 * MLModel.php — PT #3 (PHP 7.x compatible, fixed for InfinityFree)
 */
class MLModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // ── PREPROCESSING ──────────────────────────────────────
    public function preprocessData() {
        $stmt = $this->conn->query(
            "SELECT customer_name,
                    COUNT(*)        AS total_orders,
                    SUM(quantity)   AS total_quantity,
                    GROUP_CONCAT(product) AS products
             FROM orders
             GROUP BY customer_name"
        );
        $data = array();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $data[$row['customer_name']] = array(
                'total_orders'   => (int)$row['total_orders'],
                'total_quantity' => (int)$row['total_quantity'],
                'products'       => explode(',', $row['products']),
            );
        }
        return $data;
    }

    public function preprocessProductData() {
        $stmt = $this->conn->query(
            "SELECT product,
                    COUNT(*)       AS times_ordered,
                    SUM(quantity)  AS total_qty
             FROM orders
             GROUP BY product
             ORDER BY total_qty DESC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function preprocessStaffData() {
        try {
            $stmt = $this->conn->query(
                "SELECT u.username,
                        COUNT(o.id)      AS orders_processed,
                        SUM(o.quantity)  AS total_items
                 FROM orders o
                 JOIN users u ON o.user_id = u.id
                 GROUP BY u.username
                 ORDER BY orders_processed DESC"
            );
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return array();
        }
    }

    // ── TRAIN MODEL ─────────────────────────────────────────
    public function trainModel() {
        $data = $this->preprocessData();
        if (empty($data)) return array('mean' => 1, 'max' => 1);

        $orders = array();
        foreach ($data as $info) {
            $orders[] = $info['total_orders'];
        }
        return array(
            'mean' => array_sum($orders) / count($orders),
            'max'  => max($orders),
        );
    }

    // ── PREDICT (single customer) ────────────────────────────
    public function predict($orderCount, $mean) {
        if ($orderCount >= ceil($mean * 1.5)) {
            return 'Frequent Buyer';
        } elseif ($orderCount >= 2) {
            return 'Occasional Buyer';
        } else {
            return 'New Customer';
        }
    }

    // ── CUSTOMER CLASSIFICATION ──────────────────────────────
    public function classifyAllCustomers() {
        $data       = $this->preprocessData();
        $thresholds = $this->trainModel();
        $mean       = $thresholds['mean'];

        $results = array();
        foreach ($data as $name => $info) {
            $label = $this->predict($info['total_orders'], $mean);

            if ($label === 'Frequent Buyer') {
                $badge = 'success';
            } elseif ($label === 'Occasional Buyer') {
                $badge = 'warning';
            } else {
                $badge = 'secondary';
            }

            $results[] = array(
                'name'           => $name,
                'total_orders'   => $info['total_orders'],
                'total_quantity' => $info['total_quantity'],
                'label'          => $label,
                'badge'          => $badge,
            );
        }

        usort($results, function($a, $b) {
            return $b['total_orders'] - $a['total_orders'];
        });
        return $results;
    }

    // ── ORDER PREDICTION ─────────────────────────────────────
    public function predictReorder() {
        $data       = $this->preprocessData();
        $thresholds = $this->trainModel();
        $max        = max((int)$thresholds['max'], 1);

        $results = array();
        foreach ($data as $name => $info) {
            $ratio       = $info['total_orders'] / $max * 2.5;
            $score       = tanh($ratio);
            $probability = (int)round($score * 100);
            $willReorder = ($probability >= 60);

            $results[] = array(
                'name'        => $name,
                'orders'      => $info['total_orders'],
                'probability' => $probability,
                'prediction'  => $willReorder ? 'Likely to Reorder' : 'May Not Reorder',
                'icon'        => $willReorder ? '&#10003;' : '&#10007;',
                'bar_class'   => $willReorder ? 'success' : 'danger',
            );
        }

        usort($results, function($a, $b) {
            return $b['probability'] - $a['probability'];
        });
        return $results;
    }

    // ── PRODUCT RECOMMENDATION ───────────────────────────────
    public function recommendProducts() {
        $products = $this->preprocessProductData();
        if (empty($products)) return array();

        $maxQty = (int)$products[0]['total_qty'];
        if ($maxQty < 1) $maxQty = 1;

        foreach ($products as &$p) {
            $score = (int)round(((int)$p['total_qty'] / $maxQty) * 100);
            $p['score'] = $score;

            if ($score >= 70) {
                $p['bar_class']     = 'success';
                $p['recommend_tag'] = 'Top Pick';
                $p['tag_icon']      = '[STAR]';
            } elseif ($score >= 40) {
                $p['bar_class']     = 'warning';
                $p['recommend_tag'] = 'Popular';
                $p['tag_icon']      = '[POPULAR]';
            } else {
                $p['bar_class']     = 'danger';
                $p['recommend_tag'] = 'Emerging';
                $p['tag_icon']      = '[NEW]';
            }
        }
        return $products;
    }

    // ── CUSTOMER CLUSTERING ──────────────────────────────────
    public function clusterCustomers() {
        $data = $this->preprocessData();
        if (empty($data)) return array();

        $quantities = array();
        foreach ($data as $info) {
            $quantities[] = $info['total_quantity'];
        }
        $max = max($quantities);
        if ($max < 1) $max = 1;
        $avg           = array_sum($quantities) / count($quantities);
        $highThreshold = $avg + ($max - $avg) * 0.5;
        $lowThreshold  = $avg * 0.5;

        $clusters = array(
            'High Buyer'   => array(),
            'Medium Buyer' => array(),
            'Low Buyer'    => array(),
        );

        foreach ($data as $name => $info) {
            $qty = $info['total_quantity'];
            if ($qty >= $highThreshold) {
                $segment = 'High Buyer';
            } elseif ($qty >= $lowThreshold) {
                $segment = 'Medium Buyer';
            } else {
                $segment = 'Low Buyer';
            }
            $clusters[$segment][] = array(
                'name'           => $name,
                'total_quantity' => $qty,
                'total_orders'   => $info['total_orders'],
            );
        }
        return $clusters;
    }

    // ── STAFF INSIGHTS ───────────────────────────────────────
    public function staffInsights() {
        $staff = $this->preprocessStaffData();
        if (empty($staff)) return array();

        $maxOrders = (int)$staff[0]['orders_processed'];
        if ($maxOrders < 1) $maxOrders = 1;

        foreach ($staff as &$s) {
            $pct      = (int)round(((int)$s['orders_processed'] / $maxOrders) * 100);
            $s['pct'] = $pct;

            if ($pct >= 80) {
                $s['rank_class'] = 'success';
                $s['badge']      = 'Top Performer';
            } elseif ($pct >= 50) {
                $s['rank_class'] = 'warning';
                $s['badge']      = 'Active';
            } else {
                $s['rank_class'] = 'danger';
                $s['badge']      = 'Needs Boost';
            }
        }
        return $staff;
    }

    // ── SUMMARY STATS ────────────────────────────────────────
    public function getSummaryStats() {
        $totalOrders    = $this->conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
        $totalCustomers = $this->conn->query("SELECT COUNT(DISTINCT customer_name) FROM orders")->fetchColumn();
        $topProduct     = $this->conn->query(
            "SELECT product FROM orders GROUP BY product ORDER BY SUM(quantity) DESC LIMIT 1"
        )->fetchColumn();

        $frequentCount = 0;
        foreach ($this->classifyAllCustomers() as $c) {
            if ($c['label'] === 'Frequent Buyer') $frequentCount++;
        }

        return array(
            'total_orders'    => (int)$totalOrders,
            'total_customers' => (int)$totalCustomers,
            'top_product'     => $topProduct ? $topProduct : '---',
            'frequent_buyers' => $frequentCount,
        );
    }
}
?>
