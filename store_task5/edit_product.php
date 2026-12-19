<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"]) || $_SESSION["account_type"] != "admin") {
    header("Location: login.php");
    exit;
}

if (!isset($_GET["id"])) {
    header("Location: products_manage.php");
    exit;
}

$id = intval($_GET["id"]);
$product = $pdo->query("SELECT * FROM products WHERE prod_id = $id")->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: products_manage.php");
    exit;
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $prod_name = trim($_POST["prod_name"]);
    $price     = floatval($_POST["price"]);
    $coupon    = floatval($_POST["coupon"]);
    $remaining = floatval($_POST["remaining"]);
    $img_name  = $product["prod_image"];

    if (isset($_FILES["prod_image"]) && $_FILES["prod_image"]["error"] == 0) {
        $allowed = ["jpg", "jpeg", "png", "webp"];
        $ext = strtolower(pathinfo($_FILES["prod_image"]["name"], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            if (file_exists("uploads/" . $img_name)) {
                unlink("uploads/" . $img_name);
            }
            $img_name = time() . "_" . rand(100, 999) . "." . $ext;
            move_uploaded_file($_FILES["prod_image"]["tmp_name"], "uploads/" . $img_name);
        } else {
            $msg = "صيغة الصورة غير مدعومة!";
        }
    }

    if ($msg == "" && $prod_name != "") {
        $sql = "UPDATE products SET 
                prod_name = '$prod_name', 
                price = $price, 
                coupon = $coupon, 
                remaining = $remaining, 
                prod_image = '$img_name' 
                WHERE prod_id = $id";
        $pdo->exec($sql);
        header("Location: products_manage.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>واجهة تعديل المنتجات</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #eef2f6; margin: 30px; }
        .form-card { max-width: 450px; margin: auto; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
        h2 { text-align: center; color: #1e293b; margin-top: 0; }
        label { display: block; margin-top: 12px; font-weight: bold; color: #334155; }
        input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #16a34a; color: #fff; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 18px; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #2563eb; text-decoration: none; font-weight: bold; }
        .error { color: #dc2626; text-align: center; margin-top: 10px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="form-card">
        <h2>واجهة تعديل المنتجات</h2>
        <form method="POST" action="edit_product.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
            <label>اسم المنتج:</label>
            <input type="text" name="prod_name" value="<?php echo $product["prod_name"]; ?>" required>

            <label>سعر المنتج:</label>
            <input type="number" step="0.01" name="price" id="price" value="<?php echo $product["price"]; ?>" oninput="calcRemaining()" required>

            <label>كوبون الخصم:</label>
            <input type="number" step="0.01" name="coupon" id="coupon" value="<?php echo $product["coupon"]; ?>" oninput="calcRemaining()" required>

            <label>المبلغ المتبقي:</label>
            <input type="number" step="0.01" name="remaining" id="remaining" value="<?php echo $product["remaining"]; ?>" required>

            <label>صورة المنتج (اختياري للتغيير):</label>
            <input type="file" name="prod_image" accept="image/*">

            <button type="submit">تحديث</button>
        </form>
        <?php if ($msg != "") echo "<div class='error'>$msg</div>"; ?>
        <a href="products_manage.php" class="back-link">إلغاء والعودة للمنتجات</a>
    </div>
    <script>
        function calcRemaining() {
            let p = parseFloat(document.getElementById("price").value) || 0;
            let c = parseFloat(document.getElementById("coupon").value) || 0;
            document.getElementById("remaining").value = p - c;
        }
    </script>
</body>
</html>