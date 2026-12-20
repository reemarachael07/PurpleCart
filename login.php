
<?php
session_start();
include 'config.php';

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: dashboard.php");
            }

            exit();

        } else {
            $message = "Incorrect password!";
            $messageType = "error";
        }

    } else {
        $message = "Email not registered!";
        $messageType = "error";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | PurpleCart</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f5f3fa;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #211c2b;
}

/* Login Container */

.login-container {
    width: 100%;
    max-width: 440px;
    padding: 20px;
}

/* Logo */

.logo {
    text-align: center;
    font-size: 27px;
    font-weight: bold;
    margin-bottom: 30px;
    color: #171321;
}

.logo span {
    color: #7138d8;
}

/* Login Card */

.login-card {
    background: white;
    padding: 38px;
    border-radius: 16px;
    border: 1px solid #eee9f5;
    box-shadow: 0 8px 30px rgba(50,30,80,0.06);
}

.login-card h1 {
    font-size: 25px;
    margin-bottom: 10px;
}

.subtitle {
    color: #827b8d;
    font-size: 14px;
    margin-bottom: 28px;
    line-height: 1.5;
}

/* Form */

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 9px;
}

.form-group input {
    width: 100%;
    padding: 14px;
    border: 1px solid #e5e0ec;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: 0.2s;
}

.form-group input:focus {
    border-color: #7138d8;
    box-shadow: 0 0 0 3px rgba(113,56,216,0.10);
}

/* Login Button */

.login-btn {
    width: 100%;
    background: #7138d8;
    color: white;
    border: none;
    padding: 14px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}

.login-btn:hover {
    background: #5d2cb9;
}

/* Error Message */

.message {
    padding: 12px;
    border-radius: 8px;
    font-size: 13px;
    margin-bottom: 20px;
}

.error {
    background: #fff0f0;
    color: #c43c3c;
}

/* Register Link */

.register-text {
    text-align: center;
    font-size: 13px;
    color: #827b8d;
    margin-top: 25px;
}

.register-text a {
    color: #7138d8;
    font-weight: 600;
    text-decoration: none;
}

.register-text a:hover {
    text-decoration: underline;
}

/* Footer */

.footer {
    text-align: center;
    color: #928a9b;
    font-size: 12px;
    margin-top: 25px;
}

@media(max-width: 480px) {

    .login-card {
        padding: 25px;
    }

    .logo {
        font-size: 23px;
    }

}

</style>

</head>

<body>

<div class="login-container">

    <div class="logo">
        PURPLE<span>CART.</span>
    </div>

    <div class="login-card">

        <h1>Welcome Back! 👋</h1>

        <p class="subtitle">
            Login to your PurpleCart account and continue shopping.
        </p>

        <?php if ($message !== '') { ?>

            <div class="message error">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <form method="POST">

            <div class="form-group">

                <label>Email Address</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Enter your email address"
                    required
                >

            </div>

            <div class="form-group">

                <label>Password</label>

                <input
                    type="password"
                    name="password"
                    placeholder="Enter your password"
                    required
                >

            </div>

            <button type="submit" class="login-btn">
                Login to Account →
            </button>

        </form>

        <p class="register-text">
            Don't have an account?
            <a href="register.php">Register here</a>
        </p>

    </div>

    <div class="footer">
        © 2026 PurpleCart. All rights reserved.
    </div>

</div>

</body>
</html>
