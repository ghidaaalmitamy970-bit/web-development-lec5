<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"]) || $_SESSION["account_type"] != "admin") {
    header("Location: login.php");
    exit;
}

if (isset($_GET["delete_id"])) {
    $del_id = intval($_GET["delete_id"]);
    $row = $pdo->query("SELECT prod_image FROM products WHERE prod_id = $del_id")->fetch(PDO::FETCH_ASSOC);
    if ($row && file_exists("uploads/" . $row["prod_image"])) {
        unlink("uploads/" . $row["prod_image"]);
    }
    $pdo->exec("DELETE FROM products WHERE prod_id = $del_id");
    header("Location: products_manage.php");
    exit;
}

$products = $pdo->query("SELECT * FROM products ORDER BY prod_id DESC")->fetchAll(PDO::FETCH_ASSOC);
$count = count($products);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>واجهة المنتجات</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #eef2f6; margin: 30px; }
        .top-bar { max-width: 900px; margin: 0 auto 20px auto; display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 15px 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .top-bar a { text-decoration: none; background: #2563eb; color: #fff; padding: 8px 16px; border-radius: 6px; font-weight: bold; margin-left: 8px; }
        .cards-grid { max-width: 900px; margin: auto; display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; }
        .prod-card { background: #fff; border-radius: 12px; padding: 15px; text-align: center; box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
        .prod-card img { width: 100%; height: 160px; object-fit: cover; border-radius: 8px; margin-bottom: 12px; border: 1px solid #e2e8f0; }
        .info-row { background: #f8fafc; padding: 8px; margin: 6px 0; border-radius: 6px; font-size: 14px; color: #334155; border: 1px solid #e2e8f0; }
        .actions { display: flex; gap: 10px; margin-top: 15px; }
        .btn-edit { flex: 1; background: #eab308; color: #000; text-decoration: none; padding: 8px; border-radius: 6px; font-weight: bold; }
        .btn-del { flex: 1; background: #dc2626; color: #fff; text-decoration: none; padding: 8px; border-radius: 6px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="top-bar">
        <h2 style="margin:0; color:#1e293b;">واجهة المنتجات</h2>
        <div>
            <a href="add_product.php">+ إضافة منتج</a>
            <a href="dashboard.php" style="background:#475569;">لوحة التحكم</a>
        </div>
    </div>

    <div class="cards-grid">
        <?php if ($count > 0) {
            for ($i = 0; $i < $count; $i++) { ?>
                <div class="prod-card">
                    <img src="uploads/<?php echo $products[$i]["prod_image"]; ?>" alt="صورة المنتج">
                    <div class="info-row"><strong>اسم المنتج:</strong> <?php echo $products[$i]["prod_name"]; ?></div>
                    <div class="info-row"><strong>سعر المنتج:</strong> <?php echo $products[$i]["price"]; ?></div>
                    <div class="info-row"><strong>كوبون الخصم:</strong> <?php echo $products[$i]["coupon"]; ?></div>
                    <div class="info-row"><strong>المبلغ المتبقي:</strong> <?php echo $products[$i]["remaining"]; ?></div>
                    <div class="actions">
                        <a href="edit_product.php?id=<?php echo $products[$i]["prod_id"]; ?>" class="btn-edit">تعديل</a>
                        <a href="products_manage.php?delete_id=<?php echo $products[$i]["prod_id"]; ?>" class="btn-del" onclick="return confirm('هل أنت متأكد من حذف المنتج؟');">حذف</a>
                    </div>
                </div>
            <?php }
        } else { ?>
            <p style="grid-column: span 3; text-align:center; color:#64748b;">لا توجد منتجات مضافة حالياً.</p>
        <?php } ?>
    </div>
</body>
</html>