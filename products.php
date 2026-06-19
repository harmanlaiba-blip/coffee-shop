<?php
// connection and session start
include '../components/connection.php';
session_start();

// check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// =====================
// Add product to cart
// =====================
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];

    // if product already in cart, increase quantity
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += 1;
    } else {
        $_SESSION['cart'][$product_id] = 1;
    }

    $success_msg[] = "Product added to cart!";
}

// =====================
// Fetch products from database
// =====================
$stmt = $conn->prepare("SELECT * FROM products ORDER BY product_id DESC");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Shop - Products</title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="../admin/admin_style.css?v=<?php echo time(); ?>">

    <!-- SweetAlert -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['user_name']; ?> ☕</h2>

<p>
    <a href="cart.php">🛒 View Cart (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a> |
    <a href="logout.php">Logout</a>
</p>

<hr>

<div class="products-container">

    <?php foreach ($products as $product): ?>
        <div class="product-card">
            <h3><?php echo $product['name']; ?></h3>
            <p><?php echo $product['description']; ?></p>
            <p><b>Price: Rs <?php echo $product['price']; ?></b></p>

            <?php if ($product['image'] != ""): ?>
                <img src="../img/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" width="150">
            <?php endif; ?>

            <form method="post">
                <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                <button type="submit" name="add_to_cart" class="btn">Add to Cart</button>
            </form>
        </div>
    <?php endforeach; ?>

</div>

<!-- Show alerts -->
<?php include '../components/alert.php'; ?>

</body>
</html>
