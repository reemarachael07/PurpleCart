
<?php
include 'config.php';

$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $messageType = "error";

    } elseif (strlen($password) < 8) {

        $message = "Password must contain at least 8 characters.";
        $messageType = "error";

    } else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, password)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $name,
            $email,
            $hashed_password
        );

        if (mysqli_stmt_execute($stmt)) {

            $message = "Registration successful! You can now login.";
            $messageType = "success";

        } else {

            if (mysqli_stmt_errno($stmt) == 1062) {
                $message = "This email is already registered.";
            } else {
                $message = "Registration failed. Please try again.";
            }

            $messageType = "error";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create Account | PurpleCart</title>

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

.register-container {
    width: 100%;
    max-width: 460px;
    padding: 20px;
}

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

.register-card {
    background: white;
    padding: 38px;
    border-radius: 16px;
    border: 1px solid #eee9f5;
    box-shadow: 0 8px 30px rgba(50,30,80,0.06);
}

.register-card h1 {
    font-size: 25px;
    margin-bottom: 10px;
}

.subtitle {
    color: #827b8d;
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 28px;
}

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

.register-btn {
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

.register-btn:hover {
    background: #5d2cb9;
}

.message {
    padding: 13px;
    border-radius: 8px;
    font-size: 13px;
    margin-bottom: 20px;
    line-height: 1.5;
}

.error {
    background: #fff0f0;
    color: #c43c3c;
}

.success {
    background: #e8f8ed;
    color: #21834b;
}

.login-text {
    text-align: center;
    font-size: 13px;
    color: #827b8d;
    margin-top: 25px;
}

.login-text a {
    color: #7138d8;
    font-weight: 600;
    text-decoration: none;
}

.login-text a:hover {
    text-decoration: underline;
}

.footer {
    text-align: center;
    color: #928a9b;
    font-size: 12px;
    margin-top: 25px;
}

@media(max-width: 480px) {
    .register-card {
        padding: 25px;
    }

    .logo {
        font-size: 23px;
    }
}

</style>

</head>

<body>

<div class="register-container">

    <div class="logo">
        PURPLE<span>CART.</span>
    </div>

    <div class="register-card">

        <h1>Create Your Account 👋</h1>

        <p class="subtitle">
            Join PurpleCart and discover your favourite products.
        </p>

        <?php if ($message !== '') { ?>

            <div class="message <?php echo $messageType; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>

        <form method="POST">

            <div class="form-group">

                <label>Full Name</label>

                <input
                    type="text"
                    name="name"
                    placeholder="Enter your full name"
                    required
                >

            </div>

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
                    placeholder="Create a password"
                    minlength="8"
                    required
                >

            </div>

            <button type="submit" class="register-btn">
                Create Account →
            </button>

        </form>

        <p class="login-text">
            Already have an account?
            <a href="login.php">Login here</a>
        </p>

    </div>

    <div class="footer">
        © 2026 PurpleCart. All rights reserved.
    </div>

</div>

</body>
</html>
