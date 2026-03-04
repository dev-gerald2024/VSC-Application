<?php
session_start();

// CONFIG: Change your default password here
$valid_user = "admin";
$valid_pass = "VSC2026";

if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if ($user === $valid_user && $pass === $valid_pass) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit();
    } else {
        $error = "❌ Wrong username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="display:flex; justify-content:center; align-items:center; height:100vh;">

<div class="container" style="max-width:400px;">
    <h2>🔒 Admin Login</h2>

    <?php if (isset($error)): ?>
        <div class="alert-error" style="font-size:14px; padding:10px;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required autofocus>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="login" class="btn btn-primary">Login</button>
        
        <div style="text-align:center; margin-top:15px;">
            <a href="index.php" class="btn-link">← Back to Order Form</a>
        </div>
    </form>
</div>

</body>
</html>