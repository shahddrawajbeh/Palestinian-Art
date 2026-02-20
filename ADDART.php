<?php
// الاتصال بقاعدة البيانات
$pdo = new PDO("mysql:host=localhost;dbname=artdatabase", "root", "");

// إذا تم إرسال النموذج
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // التقاط البيانات
    $name = $_POST['name'];
    $description = $_POST['description'];
    $origin = $_POST['origin'];
    $tools_used = $_POST['tools_used'];
    $usage_context = $_POST['usage_context'];
    $video_url = $_POST['video_url'];

    // التعامل مع الصورة
    $image_name = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image_name = basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], "images/" . $image_name);
    }

    // إدخال البيانات إلى قاعدة البيانات
    $stmt = $pdo->prepare("INSERT INTO folk_arts 
        (name, description, image_url, origin, tools_used, usage_context, video_url) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $description, $image_name, $origin, $tools_used, $usage_context, $video_url]);

    echo "<p style='color: green;'>✅ تم الإضافة بنجاح!</p>";
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة فن شعبي</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <style>
        /* نسخ نفس التنسيق من صفحة إدارة الفنانين */
        :root {
            --background-dark: #E7E4D8;
            --text-light: rgb(55, 0, 13);
            --text-lighter: #37000d;
            --spacing-s: 8px;
            --spacing-m: 16px;
            --spacing-l: 24px;
            --spacing-xl: 32px;
            --spacing-xxl: 64px;
            --width-container: 1200px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--background-dark);
            font-family: 'Rakkas', sans-serif;
            padding: 20px;
        }

        nav {
            width: 100%;
            background-color: #E7E4D8;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgb(245, 245, 220);
            margin-bottom: 30px;
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            padding: 0;
        }

        nav ul li {
            margin: 0 10px;
        }

        nav ul li a {
            text-decoration: none;
            color: var(--text-light);
            font-size: 18px;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        nav ul li a:hover {
            background-color: #3B141C;
            color: #fff;
        }

        h1 {
            text-align: center;
            color: var(--text-lighter);
            margin-bottom: 30px;
        }

        .admin-form {
            display: flex;
            flex-direction: column;
            gap: var(--spacing-m);
            max-width: 600px;
            margin: auto;
            background-color: white;
            padding: var(--spacing-xl);
            border-radius: 8px;
            box-shadow: 0 4px 8px rgb(245, 245, 220);
        }

        .admin-form input,
        .admin-form textarea,
        .admin-form button {
            padding: 10px;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .admin-form button {
            background-color: #3B141C;
            color: white;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .admin-form button:hover {
            background-color: #5B1A2A;
        }
        .form-group {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .form-group label {
            width: 30%;
            text-align: right;
            padding-right: 10px;
        }

        .form-group input,
        .form-group textarea {
            width: 70%;
        }



    </style>
</head>
<body>

<nav>
    <ul>
        <li><a href="admins.html">الرئيسية</a></li>
        <li><a href="manageartss.php">بحث عن فن شعبي</a></li>
    </ul>
</nav>

<h1>إضافة فن شعبي جديد</h1>
<div class="admin-form">
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>اسم الفن الشعبي:</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>الوصف:</label>
            <textarea name="description" rows="4" required></textarea>
        </div>

        <div class="form-group">
            <label>المنشأ:</label>
            <input type="text" name="origin">
        </div>

        <div class="form-group">
            <label>الأدوات المستخدمة:</label>
            <textarea name="tools_used" rows="2"></textarea>
        </div>

        <div class="form-group">
            <label>سياق الاستخدام:</label>
            <textarea name="usage_context" rows="2"></textarea>
        </div>

        <div class="form-group">
            <label>رابط فيديو (يوتيوب):</label>
            <input type="text" name="video_url">
        </div>

        <div class="form-group">
            <label>صورة:</label>
            <input type="file" name="image" accept="image/*">
        </div>

        <button type="submit">➕ أضف الفن</button>
    </form>

</div>



</body>
</html>
