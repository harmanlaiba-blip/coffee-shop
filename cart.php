<?php
session_start();
include '../components/connection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ==============================
// Remove item from cart
// ==============================
if (isset($_GET['remove'])) {
    $cart_id = $_GET['remove'];

    $deleteStmt = $conn->prepare("DELETE FROM cart WHERE cart_id=? AND user_id=?");
    $deleteStmt->execute([$cart_id, $user_id]);

    $success_msg = "Item removed from cart!";
}

// ==============================
// Fetch cart items
// ==============================
$cartStmt = $conn->prepare("
    SELECT c.cart_id, c.quantity, p.product_id, p.name, p.price, p.image
    FROM cart c
    JOIN products p ON c.product_id = p.product_id
    WHERE c.user_id = ?
");
$cartStmt->execute([$user_id]);
$cartItems = $cartStmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total
$total = 0;
foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Your Cart - Coffee Shop</title>
<link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">

<style>
body {
    font-family: Arial,sans-serif;
    margin:0;
    background:#fff8f0;
}
header {
    background:#6f4e37;
    color:white;
    padding:20px;
    text-align:center;
    font-size:22px;
}
.cart-wrapper {
    max-width:900px;
    margin:20px auto;
    padding:20px;
    background:#c69c6d;
    border-radius:12px;
    color:white;
}
table {
    width:100%;
    border-collapse:collapse;
}
th, td {
    padding:12px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,0.3);
}
img {
    width:80px;
    height:60px;
    object-fit:cover;
    border-radius:6px;
}
button {
    padding:6px 12px;
    background:#6f4e37;
    border:none;
    border-radius:5px;
    color:white;
    cursor:pointer;
}
button:hover {
    background:#5a3d2b;
}
.back-btn {
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
    padding:8px 12px;
    background:white;
    color:#c69c6d;
    border-radius:6px;
}
.back-btn:hover {
    background:#f2e0c9;
}
.total {
    text-align:right;
    font-weight:bold;
    margin-top:20px;
    font-size:18px;
}

/* ===== Top Links: Home + Feedback ===== */
.top-links {
    position: fixed;
    top: 20px;
    right: 20px;
    display: flex;
    gap: 10px;
}

.top-links a {
    background: #c69c6d;
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
}

.top-links a:hover {
    background: #b38e5f;
}
</style>
</head>

<body>

<header>Your Shopping Cart ☕</header>

<?php if (isset($success_msg)) : ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script>
swal("Success!", "<?php echo $success_msg; ?>", "success");
</script>
<?php endif; ?>

<!-- ===== Top Links ===== -->
<div class="top-links">
    <a href="home.php"><i class='bx bx-home'></i> Home</a>
    <a href="feedback.php"><i class='bx bx-message-square-detail'></i> Feedback</a>
</div>

<div class="cart-wrapper">

<?php if (!empty($cartItems)) : ?>
    <table>
        <tr>
            <th>Product</th>
            <th>Name</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th>Action</th>
        </tr>

        <?php foreach ($cartItems as $item) :
            $subtotal = $item['price'] * $item['quantity'];
        ?>
        <tr>
            <td><img src="../image/<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"></td>
            <td><?php echo htmlspecialchars($item['name']); ?></td>
            <td>$<?php echo $item['price']; ?></td>
            <td><?php echo $item['quantity']; ?></td>
            <td>$<?php echo $subtotal; ?></td>
            <td>
                <a href="cart.php?remove=<?php echo $item['cart_id']; ?>"><button>Remove</button></a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="total">Total: $<?php echo $total; ?></div>

    <a href="checkout.php" class="back-btn"><i class='bx bx-credit-card'></i> Proceed to Checkout</a>
    <a href="home.php" class="back-btn"><i class='bx bx-arrow-back'></i> Continue Shopping</a>

<?php else: ?>
    <p>Your cart is empty ☹️</p>
    <a href="home.php" class="back-btn"><i class='bx bx-arrow-back'></i> Go to Products</a>
<?php endif; ?>

</div>

</body>
</html>
