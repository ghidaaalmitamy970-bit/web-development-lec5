<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$products = $pdo->query("SELECT * FROM products ORDER BY prod_id ASC")->fetchAll(PDO::FETCH_ASSOC);
$count = count($products);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>واجهة عرض منتجات المحل</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #eef2f6; margin: 30px; }
        .header { max-width: 850px; margin: 0 auto 20px auto; background: #fff; padding: 15px 25px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .logout { background: #dc2626; color: #fff; text-decoration: none; padding: 8px 16px; border-radius: 6px; font-weight: bold; }
        table { max-width: 850px; width: 100%; margin: auto; border-collapse: collapse; background: #fff; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        th, td { border: 1px solid #cbd5e1; padding: 12px; text-align: center; font-size: 15px; }
        th { background: #1e293b; color: #fff; }
        td img { width: 70px; height: 70px; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e1; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h2 style="margin:0; color:#1e293b;">واجهة عرض منتجات المحل</h2>
            <small style="color:#64748b;">مرحباً بك: <?php echo $_SESSION["username"]; ?></small>
        </div>
        <a href="login.php?logout=1" class="logout">تسجيل خروج</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>اسم المنتج</th>
                <th>سعر المنتج</th>
                <th>كوبون الخصم</th>
                <th>المبلغ المتبقي</th>
                <th>صورة المنتج</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($count > 0) {
                for ($i = 0; $i < $count; $i++) { ?>
                    <tr>
                        <td><?php echo $products[$i]["prod_name"]; ?></td>
                        <td><?php echo $products[$i]["price"]; ?></td>
                        <td><?php echo $products[$i]["coupon"]; ?></td>
                        <td><?php echo $products[$i]["remaining"]; ?></td>
                        <td><img src="uploads/<?php echo $products[$i]["prod_image"]; ?>" alt="صورة المنتج"></td>
                    </tr>
                <?php }
            } else { ?>
                <tr>
                    <td colspan="5">لا توجد منتجات معروضة حالياً.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>