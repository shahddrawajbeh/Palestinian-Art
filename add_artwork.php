<?php
$host = 'localhost';
$db   = 'artdatabase';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

// جلب جميع الفنانين من قاعدة البيانات
$artistsQuery = "SELECT artist_id, name FROM artists";
$artistsResult = $conn->query($artistsQuery);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $artistId = intval($_POST['artist_id']);
    $title = $conn->real_escape_string($_POST['title']);
    $year = intval($_POST['year']);

    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileTmpPath = $_FILES['image_file']['tmp_name'];
        $fileName = basename($_FILES['image_file']['name']);
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExtension, $allowedExtensions)) {
            $newFileName = uniqid('img_', true) . '.' . $fileExtension;
            $destPath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $destPath)) {
                $imageUrl = $conn->real_escape_string($destPath);

                $sql = "INSERT INTO artworks (artist_id, title, year, image_url, created_at, updated_at)
                        VALUES ($artistId, '$title', $year, '$imageUrl', NOW(), NOW())";

                if ($conn->query($sql)) {
                    echo "<p class='success'>تمت إضافة العمل الفني بنجاح!</p>";
                } else {
                    echo "<p class='error'>خطأ في قاعدة البيانات: " . $conn->error . "</p>";
                }
            } else {
                echo "<p class='error'>فشل في رفع الملف.</p>";
            }
        } else {
            echo "<p class='error'>نوع الملف غير مدعوم. الرجاء رفع صورة (JPG, PNG, GIF).</p>";
        }
    } else {
        echo "<p class='error'>حدث خطأ أثناء رفع الصورة.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة عمل فني</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <style>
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
            margin-bottom: 30px;
            font-size: 36px;
            color: var(--text-lighter);
        }

        form {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: var(--spacing-xl);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        label {
            display: block;
            margin-bottom: var(--spacing-s);
            font-size: 1.1rem;
            color: var(--text-light);
        }

        input, select {
            width: 100%;
            padding: var(--spacing-s);
            margin-bottom: var(--spacing-l);
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 1rem;
        }

        input[type="submit"] {
            background-color: #3B141C;
            color: #fff;
            cursor: pointer;
            font-size: 1.1rem;
        }

        input[type="submit"]:hover {
            background-color: #37000d;
        }

        .success {
            color: green;
            text-align: center;
            font-size: 1.2rem;
        }

        .error {
            color: red;
            text-align: center;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>

<nav>
    <ul>
        <li><a href="admins.html"> الصفحة الرئيسية</a></li>
        <li><a href="search_artworks.php"> بحث عن عمل فني</a></li>
    </ul>
</nav>

<h1>إضافة عمل فني جديد</h1>
<form method="POST" enctype="multipart/form-data">
    <label>اختار الفنان:</label>
    <select name="artist_id" required>
        <option value="">اختر فنان</option>
        <?php while ($artist = $artistsResult->fetch_assoc()): ?>
            <option value="<?= $artist['artist_id']; ?>"><?= $artist['name']; ?></option>
        <?php endwhile; ?>
    </select>

    <label>عنوان العمل:</label>
    <input type="text" name="title" required>

    <label>السنة:</label>
    <input type="number" name="year" required>

    <label>تحميل الصورة:</label>
    <input type="file" name="image_file" accept="image/*" required>

    <input type="submit" value="إضافة">
</form>
</body>
</html>
