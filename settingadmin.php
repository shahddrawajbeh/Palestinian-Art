<?php
session_start();
$conn = new mysqli("localhost", "root", "", "artdatabase"); // عدّل حسب بياناتك

// نفترض إن الأدمن مسجّل دخول مسبقاً
$admin_id = $_SESSION['id']; // خزّنه أثناء تسجيل الدخول

// تحديث البيانات
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_full_name = $_POST['full_name'];
    $new_email = $_POST['email'];
    $new_password = $_POST['password'];

    // تأكد من أن كلمة المرور مشفرة
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

    $sql = "UPDATE users SET full_name=?, email=?, password=? WHERE id=? AND role='ADMIN'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $new_full_name, $new_email, $hashed_password, $admin_id);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>✅ تم تحديث الحساب بنجاح</p>";
    } else {
        echo "<p style='color:red;'>❌ حدث خطأ أثناء التحديث</p>";
    }
}

// جلب بيانات الأدمن الحالية
$sql = "SELECT full_name, email, password FROM users WHERE id=? AND role='ADMIN'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$stmt->bind_result($full_name, $email, $password);
$stmt->fetch();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إعدادات الحساب</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">

    <style>
        /* التنسيق العام للصفحة */
        body {
            font-family: Rakkas, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 45%;
            margin: 0 auto;
            background-color: #f5f5dc;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        label {
            font-weight: bold;
            margin-top: 10px;
            display: block;
        }

        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 20px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: rgba(59, 20, 28, 0.7);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: rgba(59, 20, 28, 0.7);
        }

        .message {
            text-align: center;
            font-size: 16px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>️ إعدادات الحساب</h2>

    <form method="POST">
        <label>اسم المستخدم:</label><br>
        <input type="text" name="full_name" value="<?= htmlspecialchars($full_name) ?>" required><br>

        <label>البريد الإلكتروني:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required><br>

        <label>كلمة المرور:</label><br>
        <input type="password" name="password" value="<?= htmlspecialchars($password) ?>" required><br>

        <button type="submit">💾 حفظ التعديلات</button>
    </form>

    <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
        <div class="message">
            <?php
            if ($stmt->execute()) {
                echo "<p style='color:green;'>✅ تم تحديث الحساب بنجاح</p>";
            } else {
                echo "<p style='color:red;'>❌ حدث خطأ أثناء التحديث</p>";
            }
            ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
