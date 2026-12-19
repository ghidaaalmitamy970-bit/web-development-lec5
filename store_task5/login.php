<?php
session_start();
include "db.php";

if (isset($_GET["logout"])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username != "" && $password != "") {
        $stmt = $pdo->query("SELECT * FROM users WHERE username = '$username' AND password = '$password'");
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $_SESSION["username"] = $user["username"];
            $_SESSION["account_type"] = $user["account_type"];

            if ($user["account_type"] == "admin") {
                header("Location: dashboard.php");
                exit;
            } else {
                header("Location: shop_view.php");
                exit;
            }
        } else {
            $msg = "اسم المستخدم أو كلمة السر غير صحيحة!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #eef2f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: #fff; padding: 35px; border-radius: 12px; box-shadow: 0 5px 20px rgba(0,0,0,0.08); width: 380px; text-align: center; border-top: 5px solid #2563eb; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #2563eb; color: #fff; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .error { color: #dc2626; margin-top: 15px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>تسجيل الدخول للنظام</h2>
        <form method="POST" action="login.php">
            <input type="text" name="username" placeholder="اسم المستخدم" required>
            <input type="password" name="password" placeholder="كلمة السر" required>
            <button type="submit">دخول</button>
        </form>
        <?php if ($msg != "") echo "<div class='error'>$msg</div>"; ?>
        <p style="font-size:12px; color:#64748b; margin-top:15px;">للتجربة: admin / كلمة السر: 123</p>
    </div>
</body>
</html>