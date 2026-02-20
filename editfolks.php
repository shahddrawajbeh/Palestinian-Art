<?php
$pdo = new PDO("mysql:host=localhost;dbname=artdatabase", "root", "");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM folk_arts WHERE id = ?");
    $stmt->execute([$id]);
    $art = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$art) {
        echo "⚠️ الفن غير موجود!";
        exit;
    }
} else {
    echo "⚠️ لم يتم تمرير المعرف.";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $origin = $_POST['origin'];
    $tools = $_POST['tools_used'];
    $usage = $_POST['usage_context'];
    $video_url = $_POST['video_url'];
    $image_url = $_POST['image_url'];

    $update = $pdo->prepare("UPDATE folk_arts SET name=?, description=?, origin=?, tools_used=?, usage_context=?, video_url=?, image_url=? WHERE id=?");
    $update->execute([$name, $description, $origin, $tools, $usage, $video_url, $image_url, $id]);

    echo "<p style='color: green;'>✅ تم تحديث البيانات بنجاح!</p>";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل فن شعبي</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <style>
        :root {
            --background-dark: #E7E4D8;
            --text-light: rgba(59, 20, 28, 0.7);
            --text-lighter: #3B141C;
            --spacing-m: 16px;
            --spacing-xl: 32px;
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


<h1> تعديل فن شعبي</h1>

<div class="admin-form">
    <form method="post">
        <div class="form-group">
            <label>اسم الفن الشعبي:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($art['name']) ?>" required>
        </div>

        <div class="form-group">
            <label>الوصف:</label>
            <textarea name="description" rows="4" required><?= htmlspecialchars($art['description']) ?></textarea>
        </div>

        <div class="form-group">
            <label>المنشأ:</label>
            <input type="text" name="origin" value="<?= htmlspecialchars($art['origin']) ?>">
        </div>

        <div class="form-group">
            <label>الأدوات المستخدمة:</label>
            <textarea name="tools_used" rows="2"><?= htmlspecialchars($art['tools_used']) ?></textarea>
        </div>

        <div class="form-group">
            <label>سياق الاستخدام:</label>
            <textarea name="usage_context" rows="2"><?= htmlspecialchars($art['usage_context']) ?></textarea>
        </div>

        <div class="form-group">
            <label>رابط فيديو (يوتيوب):</label>
            <input type="text" name="video_url" value="<?= htmlspecialchars($art['video_url']) ?>">
        </div>

        <div class="form-group">
            <label>اسم الصورة (مع الامتداد فقط):</label>
            <input type="text" name="image_url" value="<?= htmlspecialchars($art['image_url']) ?>">
        </div>

        <button type="submit"> حفظ التعديلات</button>
    </form>

    <!-- زر الرجوع -->
    <form action="manageartss.php" method="get" style="text-align: center; margin-top: 20px;">
        <button type="submit" style="background-color: #3B141C; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
            🔙 رجوع
        </button>
    </form>
</div>


</body>
</html>
