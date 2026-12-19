<?php
session_start();
include "db.php";

if (!isset($_SESSION["username"]) || $_SESSION["account_type"] != "admin") {
    header("Location: login.php");
    exit;
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_user = trim($_POST["username"]);
    $new_pass = trim($_POST["password"]);
    $acc_type = $_POST["account_type"];

    if ($new_user != "" && $new_pass != "" && ($acc_type == "admin" || $acc_type == "enduser")) {
        $check = $pdo->query("SELECT user_id FROM users WHERE username = '$new_user'")->fetch();
        if ($check) {
            $msg = "اسم المستخدم موجود مسبقاً!";
        } else {
            $pdo->exec("INSERT INTO users (username, password, account_type) VALUES ('$new_user', '$new_pass', '$acc_type')");
            $msg = "تم حفظ المستخدم بنجاح!";
        }
    }
}

$users_list = $pdo->query("SELECT * FROM users ORDER BY user_id ASC")->fetchAll(PDO::FETCH_ASSOC);
$count = count($users_list);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين</title>
    <style>
        body { font-family: Tahoma, sans-serif; background: #eef2f6; margin: 30px; }
        .box { max-width: 450px; margin: 0 auto 25px auto; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
        h2 { text-align: center; color: #1e293b; margin-top: 0; }
        label { display: block; margin-top: 12px; font-weight: bold; color: #334155; }
        input, select { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #cbd5e1; border-radius: 8px; box-sizing: border-box; font-size: 15px; }
        button { width: 100%; padding: 12px; background: #16a34a; color: #fff; border: none; border-radius: 8px; font-size: 16px; font-weight: bold; cursor: pointer; margin-top: 18px; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #2563eb; text-decoration: none; font-weight: bold; }
        .msg { text-align: center; margin-top: 12px; font-weight: bold; color: #2563eb; }
        table { max-width: 600px; margin: auto; width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; }
        th, td { border: 1px solid #cbd5e1; padding: 10px; text-align: center; }
        th { background: #1e293b; color: #fff; }
    </style>
</head>
<body>
    <div class="box">
        <h2>إدارة المستخدمين</h2>
        <form method="POST" action="users.php">
            <label>اسم المستخدم:</label>
            <input type="text" name="username" required>

            <label>كلمة السر:</label>
            <input type="password" name="password" required>

            <label>نوع الحساب:</label>
            <select name="account_type" required>
                <option value="admin">admin</option>
                <option value="enduser">enduser</option>
            </select>

            <button type="submit">حفظ</button>
        </form>
        <?php if ($msg != "") echo "<div class='msg'>$msg</div>"; ?>
        <a href="dashboard.php" class="back-link">العودة إلى لوحة التحكم</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>الرقم</th>
                <th>اسم المستخدم</th>
                <th>نوع الحساب</th>
            </tr>
        </thead>
        <tbody>
            <?php for ($i = 0; $i < $count; $i++) { ?>
                <tr>
                    <td><?php echo $users_list[$i]["user_id"]; ?></td>
                    <td><?php echo $users_list[$i]["username"]; ?></td>
                    <td><?php echo $users_list[$i]["account_type"]; ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>