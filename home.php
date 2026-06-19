<?php
session_start();
include '../components/connection.php';

// 🔒 Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ===== Fetch products =====
$productStmt = $conn->prepare("SELECT * FROM products");
$productStmt->execute();
$products = $productStmt->fetchAll(PDO::FETCH_ASSOC);

// ===== Add product to cart =====
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];

    // Check if product exists in cart
    $checkCart = $conn->prepare("SELECT * FROM cart WHERE user_id=? AND product_id=?");
    $checkCart->execute([$user_id, $product_id]);

    if ($checkCart->rowCount() > 0) {
        $cartItem = $checkCart->fetch(PDO::FETCH_ASSOC);
        $newQty = $cartItem['quantity'] + 1;
        $updateCart = $conn->prepare("UPDATE cart SET quantity=? WHERE cart_id=?");
        $updateCart->execute([$newQty, $cartItem['cart_id']]);
    } else {
        $addCart = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?,?,1)");
        $addCart->execute([$user_id, $product_id]);
    }

    $successMessage = "Product added to cart!";
}

// ===== Fetch unread notifications count =====
$notifStmt = $conn->prepare("SELECT COUNT(*) AS unread_count FROM notifications WHERE user_id=? AND is_read=0");
$notifStmt->execute([$user_id]);
$unreadCount = $notifStmt->fetch(PDO::FETCH_ASSOC)['unread_count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Coffee Shop - Home</title>
<link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">

<style>
body{ font-family: Arial, sans-serif; margin:0; background:#fff8f0; }

header{
    background:#6f4e37;
    color:white;
    padding:20px;
    text-align:center;
    font-size:22px;
    position:relative;
}

/* ===== Notification bell ===== */
.bell{
    position:absolute;
    top:20px;
    right:20px;
    font-size:24px;
    color:#c69c6d;
    cursor:pointer;
}
.bell span{
    background:red;
    color:white;
    border-radius:50%;
    padding:2px 6px;
    font-size:12px;
    vertical-align:top;
    margin-left:-10px;
}

/* ===== Products grid ===== */
.products{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    padding:20px;
}

.card{
    background:#f3e7d2;
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,0.2);
    padding:15px;
    text-align:center;
    color:white;
}

.card img{
    width:100%;
    height:150px;
    object-fit:cover;
    border-radius:10px;
    margin-bottom:10px;
}

.card h4{ margin:10px 0 5px; color:#6f4e37; }
.card p{ font-size:14px; color:black; }
.card .price{ color:#6f4e37; font-weight:bold; margin:10px 0; }

.card button{
    padding:8px 14px;
    background:#6f4e37;
    border:none;
    border-radius:6px;
    color:white;
    cursor:pointer;
    font-size:14px;
}

.card button:hover{ background:#5a3d2b; }

/* ===== Top Links (Cart + Feedback) ===== */
.top-links{
    position:fixed;
    top:60px;
    right:20px;
    display:flex;
    gap:10px;
}
.top-links a{
    background:#c69c6d;
    color:white;
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
}
.top-links a:hover{ background:#b38e5f; }
</style>
</head>

<body>

<header>
    Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> ☕
    <a href="notifications.php" class="bell">
        <i class='bx bx-bell'></i>
        <?php if($unreadCount>0): ?>
            <span><?php echo $unreadCount; ?></span>
        <?php endif; ?>
    </a>
</header>

<!-- ===== SweetAlert Success ===== -->
<?php if(isset($successMessage)): ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<script>
swal("Success!", "<?php echo $successMessage; ?>", "success");
</script>
<?php endif; ?>

<!-- ===== Top Links ===== -->
<div class="top-links">
    <a href="cart.php"><i class='bx bx-cart'></i> Cart</a>
    <a href="feedback.php"><i class='bx bx-message-square-detail'></i> Feedback</a>
    <a href="logout.php"><i class='bx bx-log-out'></i> Logout</a>
</div>

<!-- ===== Products Grid ===== -->
<div class="products">
<?php foreach($products as $product): ?>
    <div class="card">
        <img src="../image/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
        <h4><?php echo htmlspecialchars($product['name']); ?></h4>
        <p><?php echo htmlspecialchars($product['description']); ?></p>
        <div class="price">$<?php echo $product['price']; ?></div>

        <form method="post">
            <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
            <button type="submit" name="add_to_cart">Add to Cart</button>
        </form>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>
