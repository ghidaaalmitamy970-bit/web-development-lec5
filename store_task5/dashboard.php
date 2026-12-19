<?php
session_start();
if (!isset($_SESSION["username"]) || $_SESSION["account_type"] != "admin") {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #0f172a; color: #fff; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .panel { background: #1e293b; padding: 35px; border-radius: 15px; width: 420px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.3); border: 1px solid #334155; }
        h2 { margin-top: 0; color: #38bdf8; }
        p { color: #94a3b8; margin-bottom: 25px; }
        .menu-btn { display: block; width: 100%; padding: 14px; margin: 12px 0; background: #2563eb; color: #fff; text-decoration: none; border-radius: 8px; font-weight: bold; font-size: 16px; box-sizing: border-box; }
        .menu-btn:hover { background: #1d4ed8; }
        .btn-logout { background: #dc2626; margin-top: 25px; }
        .btn-logout:hover { background: #b91c1c; }
    </style>
</head>
<body>
    <div class="panel">
        <h2>لوحة التحكم</h2>
        <p>مرحباً: <strong><?php echo $_SESSION["username"]; ?></strong></p>
        <a href="add_product.php" class="menu-btn">انقر لإضافة منتج</a>
        <a href="users.php" class="menu-btn">انقر لإدارة المستخدمين</a>
        <a href="products_manage.php" class="menu-btn">انقر لعرض المنتجات</a>
        <a href="login.php?logout=1" class="menu-btn btn-logout">تسجيل خروج</a>
    </div>
</body>
</html>