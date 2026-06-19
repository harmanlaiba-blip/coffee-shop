<?php
include '../components/connection.php';
session_start();

if(isset($_POST['register'])){

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass  = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // email check
    $check = $conn->prepare("SELECT * FROM users WHERE email=?");
    $check->execute([$email]);

    if($check->rowCount() > 0){
        $warning_msg[] = "Email already exists";
    } else {
        $insert = $conn->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
        $insert->execute([$name,$email,$pass]);
        $success_msg[] = "Registration successful";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Register - Coffee Shop</title>

<!-- Boxicons -->
<link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">

<style>
*{
    box-sizing:border-box;
}

body{
    margin:0;
    font-family: Arial, sans-serif;
    background: linear-gradient(135deg,#c19a6b,#6f4e37);
}

.user-register-wrapper{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.user-register-box{
    background:#fffaf3;
    width:420px;
    padding:35px 30px;
    border-radius:14px;
    box-shadow:0 12px 30px rgba(0,0,0,0.25);
}

.user-register-box h3{
    text-align:center;
    margin-bottom:25px;
    color:#4b2e2e;
}

/* input wrapper */
.user-field{
    position:relative;
    margin-bottom:15px;
    max-width:320px;
    margin-left:auto;
    margin-right:auto;
}

/* left icon */
.user-field .left-icon{
    position:absolute;
    top:50%;
    left:14px;
    transform:translateY(-50%);
    font-size:18px;
    color:#6f4e37;
}

/* eye icon */
.user-field .toggle-password{
    position:absolute;
    top:50%;
    left:14px;
    transform:translateY(-50%);
    cursor:pointer;
    font-size:18px;
    color:#6f4e37;
}

/* input */
.user-field input{
    width:100%;
    height:42px;
    padding:8px 40px 8px 42px;
    border-radius:7px;
    border:1px solid #c19a6b;
    outline:none;
    font-size:14px;
}

.user-field input:focus{
    border-color:#6f4e37;
}

/* button */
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

.user-register-box p{
    text-align:center;
    margin-top:18px;
    font-size:14px;
}

.user-register-box a{
    color:#6f4e37;
    font-weight:bold;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="user-register-wrapper">
    <div class="user-register-box">
        <form method="post">
            <h3>User Register ☕</h3>

            <!-- Name -->
            <div class="user-field">
                <i class='bx bx-user left-icon'></i>
                <input type="text" name="name" placeholder="Enter name" required>
            </div>

            <!-- Email -->
            <div class="user-field">
                <i class='bx bx-envelope left-icon'></i>
                <input type="email" name="email" placeholder="Enter email" required>
            </div>

            <!-- Password (ONLY eye icon) -->
            <div class="user-field">
                <input type="password" name="password" id="password" placeholder="Create password" required>
                <i class='bx bx-show toggle-password' onclick="togglePassword()"></i>
            </div>

            <button type="submit" name="register" class="user-btn">Register</button>

            <p>Already have an account? <a href="login.php">Login</a></p>
        </form>
    </div>
</div>

<script>
function togglePassword(){
    const pass = document.getElementById("password");
    const icon = document.querySelector(".toggle-password");

    if(pass.type === "password"){
        pass.type = "text";
        icon.classList.replace("bx-show","bx-hide");
    }else{
        pass.type = "password";
        icon.classList.replace("bx-hide","bx-show");
    }
}
</script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
<?php include '../components/alert.php'; ?>

</body>
</html>
