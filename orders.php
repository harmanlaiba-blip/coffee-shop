<?php
session_start();
include '../components/connection.php';

/* =========================
   LOGIN CHECK
========================= */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* =========================
   FETCH USER ORDERS WITH ITEMS
========================= */
$orderStmt = $conn->prepare("
    SELECT * FROM orders
    WHERE user_id = ?
    ORDER BY order_date DESC
");
$orderStmt->execute([$user_id]);
$orders = $orderStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Orders - Coffee Shop</title>
<link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">

<style>
body{
    font-family: Arial, sans-serif;
    margin:0;
    background:#fff8f0;
}

header{
    background:#6f4e37;
    color:white;
    padding:20px;
    text-align:center;
    font-size:22px;
}

.orders-box{
    max-width:800px;
    margin:30px auto;
    padding:20px;
}

.order-card{
    background:#c69c6d;
    color:white;
    padding:15px;
    border-radius:12px;
    margin-bottom:15px;
}

.order-card h4{
    margin:0 0 10px;
}

/* ===== Status Colors ===== */
.status{
    font-weight:bold;
    padding:3px 8px;
    border-radius:6px;
}

.pending{ background:#fff3cd; color:#856404; }
.confirmed{ background:#d1ecf1; color:#0c5460; }
.delivered{ background:#d4edda; color:#155724; }
.cancelled{ background:#f8d7da; color:#721c24; }

.order-meta{
    font-size:14px;
    margin-top:8px;
}

/* ===== Items Table ===== */
.items-table{
    width:100%;
    border-collapse: collapse;
    margin-top:10px;
    background: rgba(255,255,255,0.2);
    color:black;
    border-radius:6px;
    overflow:hidden;
}

.items-table th, .items-table td{
    padding:8px;
    border:1px solid #fff;
    text-align:left;
}

.items-table th{
    background: rgba(255,255,255,0.3);
}
</style>
</head>

<body>

<header>My Orders ☕</header>

<div class="orders-box">

<?php if (!empty($orders)): ?>
    <?php foreach ($orders as $order): ?>
        <div class="order-card">
            <h4>Order #<?php echo $order['order_id']; ?></h4>

            <p>
                Status:
                <span class="status <?php echo $order['status']; ?>">
                    <?php echo ucfirst($order['status']); ?>
                </span>
            </p>

            <p>Total Amount: $<?php echo $order['total_amount']; ?></p>
            <p>Delivery Time: <?php echo $order['delivery_time']; ?></p>
            <div class="order-meta">
                Ordered on: <?php echo $order['order_date']; ?>
            </div>

            <!-- ===== ORDER ITEMS ===== -->
            <?php
            $itemStmt = $conn->prepare("
                SELECT order_items.*, products.name
                FROM order_items
                JOIN products ON order_items.product_id = products.product_id
                WHERE order_items.order_id = ?
            ");
            $itemStmt->execute([$order['order_id']]);
            $items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <?php if (!empty($items)): ?>
                <table class="items-table">
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td>$<?php echo $item['price']; ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>$<?php echo $item['price'] * $item['quantity']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>

        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>You have not placed any orders yet.</p>
<?php endif; ?>

</div>

</body>
</html>
