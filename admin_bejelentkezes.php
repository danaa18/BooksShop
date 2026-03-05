<?php
session_start();
if (isset($_POST['login'])) {
    // Felhasználónév: admin | Jelszó: titok123
    if ($_POST['user'] == "admin" && $_POST['pass'] == "titok123") {
        $_SESSION['admin_be'] = true;
        header("Location: admin.php");
        exit();
    } else { $hiba = "Hibás belépési adatok!"; }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Admin Belépés</title>
    <link rel="stylesheet" href="stilus.css">
    <style>
        .login-card { max-width: 350px; margin: 100px auto; padding: 40px; background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .login-btn { width: 100%; background: #2c3e50; color: white; border: none; padding: 15px; border-radius: 8px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>🔐 Admin Panel</h2>
        <?php if(isset($hiba)) echo "<p style='color:#e74c3c; font-size:14px;'>$hiba</p>"; ?>
        <form method="POST">
            <input type="text" name="user" placeholder="Azonosító" required>
            <input type="password" name="pass" placeholder="Jelszó" required>
            <button type="submit" name="login" class="login-btn">BELÉPÉS</button>
        </form>
    </div>
</body>
</html>