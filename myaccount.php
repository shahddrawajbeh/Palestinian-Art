<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "artdatabase";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success_message = "";
$user_id = $_SESSION['user_id'];

// إذا أرسل المستخدم النموذج (تعديل)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "UPDATE users SET full_name = ?, email = ?, password = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $full_name, $email, $password, $user_id);
    if ($stmt->execute()) {
        $success_message = "✅ تم تحديث البيانات بنجاح!";
    }
    $stmt->close();
}

// جلب بيانات المستخدم لعرضها في النموذج
$sql = "SELECT full_name, email, password FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($full_name, $email, $password);
$stmt->fetch();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>حسابي</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: Rakkas, sans-serif;
            background-color: #E7E4D8;
            direction: rtl;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            color: #333;
            padding: 20px 0;
        }

        form {
            max-width: 500px;
            margin: 20px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-size: 16px;
            color: #555;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 95%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 18px;
            font-size: 16px;
            background-color: #f9f9f9;
        }

        button[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #37000d;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        a, button.back-button {
            display: block;
            text-align: center;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #888;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            width: fit-content;
            text-decoration: none;
        }

        .success {
            text-align: center;
            color: green;
            margin-bottom: 15px;
        }
        .home-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background-color: #37000d;
            color: beige;
            padding: 10px 18px;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            font-family: 'Rakkas', cursive;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            transition: background-color 0.3s ease;
            z-index: 1000;
        }
        .home-button:hover {
            background-color: #bfb5b2;
            color: beige;
        }
    </style>
</head>
<body>

<h2>معلومات حسابي</h2>

<form method="post">
    <?php if ($success_message): ?>
        <div class="success"><?php echo $success_message; ?></div>
    <?php endif; ?>

    <label for="full_name">الاسم:</label>
    <input type="text" name="full_name" value="<?php echo htmlspecialchars($full_name); ?>" required>

    <label for="email">البريد الإلكتروني:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

    <label for="password">كلمة السر:</label>
    <input type="password" name="password" value="<?php echo htmlspecialchars($password); ?>" required>

    <button type="submit">تعديل حسابي</button>
</form>

<a href="logout.php" >تسجيل الخروج</a>
<a href="test.php" class="home-button">الصفحة الرئيسية</a>

</body>
</html>
