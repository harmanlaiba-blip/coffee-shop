<?php
session_start();
include '../components/connection.php'; // DB connection

// 🔒 Redirect if user not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ==============================
// Handle Feedback Submission
// ==============================
if (isset($_POST['submit_feedback'])) {
    $message = trim($_POST['message']);

    if (!empty($message)) {
        $insert = $conn->prepare("INSERT INTO feedback (user_id, message) VALUES (?, ?)");
        $insert->execute([$user_id, $message]);
        $success_msg = "Thank you! Your feedback has been submitted.";
    } else {
        $error_msg = "Please enter your feedback before submitting.";
    }
}

// ==============================
// Fetch user's previous feedback
// ==============================
$feedbackStmt = $conn->prepare("
    SELECT * FROM feedback 
    WHERE user_id=? 
    ORDER BY created_at DESC
");
$feedbackStmt->execute([$user_id]);
$feedbacks = $feedbackStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Feedback - Coffee Shop</title>
<link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: #fff8f0;
}

header {
    background: #6f4e37;
    color: white;
    padding: 20px;
    text-align: center;
    font-size: 22px;
}

.feedback-wrapper {
    max-width: 700px;
    margin: 20px auto;
    padding: 20px;
    background: #c69c6d;
    border-radius: 12px;
    color: white;
}

/* ===== Textarea ===== */
textarea {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: none;
    resize: vertical;
    height: 80px;          /* Reduced height for better look */
    max-height: 150px;     /* Prevent overly long textarea */
    margin-bottom: 12px;
    font-size: 14px;
    box-sizing: border-box;
}

/* ===== Button ===== */
button {
    padding: 10px 18px;
    background: #6f4e37;
    border: none;
    border-radius: 6px;
    color: white;
    cursor: pointer;
}

button:hover {
    background: #5a3d2b;
}

/* ===== Feedback Items ===== */
.feedback-item {
    background: rgba(255,255,255,0.2);
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 6px;
}

.success {color: #dff0d8; margin-bottom: 10px;}
.error   {color: #f8d7da; margin-bottom: 10px;}

/* ===== Top Links: Home + Cart ===== */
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

<header>Feedback ☕</header>

<!-- ===== Top Links ===== -->
<div class="top-links">
    <a href="home.php"><i class='bx bx-home'></i> Home</a>
    <a href="cart.php"><i class='bx bx-cart'></i> Cart</a>
</div>

<div class="feedback-wrapper">

<?php if(isset($success_msg)) echo "<div class='success'>$success_msg</div>"; ?>
<?php if(isset($error_msg)) echo "<div class='error'>$error_msg</div>"; ?>

<form method="post">
    <textarea name="message" placeholder="Write your feedback here..." required></textarea>
    <button type="submit" name="submit_feedback">Submit Feedback</button>
</form>

<h3>Your Feedback</h3>
<?php if(!empty($feedbacks)): ?>
    <?php foreach($feedbacks as $f): ?>
        <div class="feedback-item">
            <?php echo htmlspecialchars($f['message']); ?><br>
            <small><?php echo $f['created_at']; ?></small>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>You haven't submitted any feedback yet.</p>
<?php endif; ?>

</div>

</body>
</html>
