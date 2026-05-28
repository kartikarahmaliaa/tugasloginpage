<?php
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // contoh akun
    $valid_email = "kartikarahmaliaa@gmail.com";
    $valid_password = "123456";

    if ($email === $valid_email && $password === $valid_password) {
        $message = "success";
    } else {
        $message = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wardrobe Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <!-- LEFT -->
    <div class="login-box">
        <h1>Welcome Karthiya.</h1>
        <h2>Sign in</h2>

        <!-- NOTIF -->
        <?php if ($message == "success"): ?>
            <div class="alert success">Login berhasil!</div>
        <?php elseif ($message == "error"): ?>
            <div class="alert error">Email atau password salah!</div>
        <?php endif; ?>

        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" placeholder="your@email.com" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="••••••" required>

            <div class="options">
                <a href="#">Forgot password?</a>
            </div>

            <button type="submit">Sign In</button>
        </form>

        <p>Don’t have account? <a href="#">Sign up</a></p>
    </div>

    <!-- RIGHT IMAGE -->
    <div class="image-box">
        <div class="overlay">
            <h2>Minimalist Wardrobe</h2>
            <p>Elegance in simplicity.</p>
        </div>
    </div>

</div>

</body>
</html>