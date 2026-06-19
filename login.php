<?php
include '../components/connection.php';
session_start();

// Form submit
if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if($stmt->rowCount() == 1){
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if(password_verify($password, $user['password'])){
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: home.php");
            exit;
        } else {
            $warning_msg[] = "Incorrect email or password!";
        }
    } else {
        $warning_msg[] = "Incorrect email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Login - Coffee Shop</title>
<link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">

<!-- 🔒 USER LOGIN CSS (admin se bilkul separate) -->
<style>
*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#c19a6b,#6f4e37);
}

.user-login-wrapper{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.user-login-box{
    background:#fffaf3;
    width:420px;         
    padding:35px 30px;        
    border-radius:14px;
    box-shadow:0 12px 30px rgba(0,0,0,0.25);
}

.user-login-box h3{
    text-align:center;
    margin-bottom:25px;
    color:#4b2e2e;
}

/* 🔹 input wrapper */
.user-field{
    position:relative;
    margin-bottom:15px;
    max-width:320px;          /* 👈 input length control */
    margin-left:auto;
    margin-right:auto;
}

/* 🔹 icon */
.user-field i{
    position:absolute;
    top:50%;
    left:14px;
    transform:translateY(-50%);
    font-size:18px;
    color:#6f4e37;
}

/* 🔹 input field */
.user-field input{
    width:100%;
    height:42px;
    padding:8px 12px 8px 42px;   /* 👈 icon ke liye proper gap */
    border-radius:7px;
    border:1px solid #c19a6b;
    outline:none;
    font-size:14px;
}

.user-field input:focus{
    border-color:#6f4e37;
}

/* 🔹 button */
.user-btn{
    width:320px;
    padding:12px;
    background:#6f4e37;
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    display:block;
    margin:20px auto 0;
}

.user-btn:hover{
    background:#5a3d2b;
}

.user-login-box p{
    text-align:center;
    margin-top:18px;
    font-size:14px;
}

.user-login-box a{
    color:#6f4e37;
    font-weight:bold;
    text-decoration:none;
}
/* 👁 eye icon right side */
.toggle-eye{
    position:absolute;
    top:50%;
    left:3px;
    transform:translateY(-50%);
    cursor:pointer;
    font-size:18px;
    color:#6f4e37;
}

/* password input ke right side space */
.user-field input{
    padding-right:40px;
}

</style>
</head>

<body>

<div class="user-login-wrapper">
    <div class="user-login-box">
        <form method="post">
            <h3>User Login ☕</h3>

            <div class="user-field">
                <i class='bx bx-envelope'></i>
                <input type="email" name="email" placeholder="Enter email" required>
            </div>

          <div class="user-field">
    <input type="password" name="password" id="password" placeholder="Enter password" required>

    <span class="toggle-eye" onclick="togglePassword()">
        <i class='bx bx-show'></i>
    </span>
</div>



            <button type="submit" name="login" class="user-btn">Login</button>

            <p>New here? <a href="register.php">Create account</a></p>
        </form>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<?php include '../components/alert.php'; ?>
<script>
function togglePassword(){
    let pass = document.getElementById("password");
    let icon = document.querySelector(".toggle-eye i");

    if(pass.type === "password"){
        pass.type = "text";
        icon.classList.replace("bx-show","bx-hide");
    }else{
        pass.type = "password";
        icon.classList.replace("bx-hide","bx-show");
    }
}
</script>

</body>
</html>
