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
   FETCH CART ITEMS
========================= */
$cartStmt = $conn->prepare("
    SELECT cart.*, products.name, products.price 
    FROM cart 
    JOIN products ON cart.product_id = products.product_id
    WHERE cart.user_id = ?
");
$cartStmt->execute([$user_id]);
$cartItems = $cartStmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($cartItems)) {
    header("Location: cart.php");
    exit;
}

/* =========================
   CALCULATE TOTAL
========================= */
$total_amount = 0;
foreach ($cartItems as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

/* =========================
   PLACE ORDER
========================= */
if (isset($_POST['place_order'])) {

    /* 1️⃣ Insert into ORDERS table */
    $insertOrder = $conn->prepare("
        INSERT INTO orders (user_id, total_amount, status, delivery_time)
        VALUES (?, ?, ?, ?)
    ");
    $insertOrder->execute([
        $user_id,
        $total_amount,
        'pending',
        '30 minutes'
    ]);

    /* 2️⃣ Get new order_id */
    $order_id = $conn->lastInsertId();

    /* 3️⃣ Insert items into ORDER_ITEMS */
    foreach ($cartItems as $item) {
        $insertItems = $conn->prepare("
            INSERT INTO order_items (order_id, product_id, price, quantity)
            VALUES (?, ?, ?, ?)
        ");
        $insertItems->execute([
            $order_id,
            $item['product_id'],
            $item['price'],
            $item['quantity']
        ]);
    }

    /* 4️⃣ Clear cart */
    $clearCart = $conn->prepare("DELETE FROM cart WHERE user_id=?");
    $clearCart->execute([$user_id]);

    /* 5️⃣ Redirect to order history */
    header("Location: orders.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout - Coffee Shop</title>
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

.checkout-box{
    max-width:600px;
    margin:30px auto;
    background:#c69c6d;
    padding:20px;
    border-radius:12px;
    color:white;
}

.item{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
    background:rgba(255,255,255,0.2);
    padding:10px;
    border-radius:6px;
}

.total{
    font-size:18px;
    margin-top:15px;
    font-weight:bold;
}

button{
    width:100%;
    padding:12px;
    margin-top:20px;
    background:#6f4e37;
    border:none;
    border-radius:8px;
    color:white;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#5a3d2b;
}
</style>
</head>

<body>

<header>Checkout ☕</header>

<div class="checkout-box">

<h3>Your Order</h3>

<?php foreach ($cartItems as $item): ?>
    <div class="item">
        <span>
            <?php echo htmlspecialchars($item['name']); ?>
            (x<?php echo $item['quantity']; ?>)
        </span>
        <span>
            $<?php echo $item['price'] * $item['quantity']; ?>
        </span>
    </div>
<?php endforeach; ?>

<div class="total">
    Total: $<?php echo $total_amount; ?>
</div>

<form method="post">
    <button type="submit" name="place_order">
        Place Order
    </button>
</form>

</div>

</body>
</html>
