<?php
session_start();
include '../components/connection.php';

// 🔒 Redirect if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ===== Mark a notification as read =====
if (isset($_GET['read_id'])) {
    $read_id = $_GET['read_id'];
    $update = $conn->prepare("UPDATE notifications SET is_read=1 WHERE notification_id=? AND user_id=?");
    $update->execute([$read_id, $user_id]);
}

// ===== Fetch notifications =====
$notifStmt = $conn->prepare("
    SELECT * FROM notifications
    WHERE user_id=?
    ORDER BY created_at DESC
");
$notifStmt->execute([$user_id]);
$notifications = $notifStmt->fetchAll(PDO::FETCH_ASSOC);

// ===== Count unread notifications for bell icon =====
$unreadStmt = $conn->prepare("SELECT COUNT(*) AS unread_count FROM notifications WHERE user_id=? AND is_read=0");
$unreadStmt->execute([$user_id]);
$unreadCount = $unreadStmt->fetch(PDO::FETCH_ASSOC)['unread_count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Notifications - Coffee Shop</title>
<link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">

<style>
body{ font-family: Arial, sans-serif; margin:0; background:#fff8f0; }
header{ background:#6f4e37; color:white; padding:20px; text-align:center; font-size:22px; }

.container{ max-width:700px; margin:30px auto; padding:20px; }

.notif-item{
    background:#c69c6d;
    color:white;
    padding:12px;
    border-radius:10px;
    margin-bottom:10px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.notif-item.unread{ background:#d9b88f; font-weight:bold; }

.notif-item small{ display:block; font-size:12px; color:#fff; margin-top:5px; }

.notif-link{
    text-decoration:none;
    color:white;
    padding:6px 10px;
    border-radius:6px;
    background:#6f4e37;
    font-size:12px;
}
.notif-link:hover{ background:#5a3d2b; }

/* Notification bell */
.bell{
    position:fixed;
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
.top-links a{
    margin-right:10px;
    background:#c69c6d;
    color:white;
    padding:8px 12px;
    border-radius:6px;
    text-decoration:none;
}
.top-links a:hover{ background:#b38e5f; }
</style>
</head>
<body>

<header>
    Notifications ☕
</header>

<!-- ===== Top Links ===== -->
<div class="top-links" style="text-align:center; margin:10px 0;">
    <a href="home.php"><i class='bx bx-home'></i> Home</a>
    <a href="cart.php"><i class='bx bx-cart'></i> Cart</a>
    <a href="notifications.php"><i class='bx bx-bell'></i> Bell
        <?php if($unreadCount>0): ?>
            <span><?php echo $unreadCount; ?></span>
        <?php endif; ?>
    </a>
    <a href="logout.php"><i class='bx bx-log-out'></i> Logout</a>
</div>

<div class="container">
    <?php if(!empty($notifications)): ?>
        <?php foreach($notifications as $n): ?>
            <div class="notif-item <?php if($n['is_read']==0) echo 'unread'; ?>">
                <div>
                    <?php echo htmlspecialchars($n['message']); ?>
                    <small><?php echo $n['created_at']; ?></small>
                </div>
                <?php if($n['is_read']==0): ?>
                    <a class="notif-link" href="?read_id=<?php echo $n['notification_id']; ?>">Mark as read</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p>No notifications yet.</p>
    <?php endif; ?>
</div>

</body>
</html>
