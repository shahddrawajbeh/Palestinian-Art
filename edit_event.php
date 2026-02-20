<?php
// الاتصال بقاعدة البيانات
$host = "localhost";
$db = "artdatabase";
$user = "root";
$pass = "";
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// الحصول على ID
if (!isset($_GET['id'])) {
    die("رقم الحدث غير موجود.");
}
$id = intval($_GET['id']);

// جلب البيانات الحالية
$stmt = $conn->prepare("SELECT * FROM palestinian_history WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();
if (!$event) {
    die("الحدث غير موجود.");
}
$stmt->close();

// عند إرسال التعديلات
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $year = $_POST["year"];
    $title = $_POST["title"];
    $description = $_POST["description"];
    $imagePath = $event["image_url"]; // افتراضياً الصورة القديمة

    // إذا تم رفع صورة جديدة
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $uploadDir = "images/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $imageName = basename($_FILES["image"]["name"]);
        $targetFile = $uploadDir . time() . "_" . $imageName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $imagePath = $targetFile;
        } else {
            echo "<p style='text-align:center; color:red;'>✖ فشل رفع الصورة الجديدة.</p>";
        }
    }

    // تحديث البيانات
    $stmt = $conn->prepare("UPDATE palestinian_history SET event_year=?, event_title=?, event_description=?, image_url=? WHERE id=?");
    $stmt->bind_param("ssssi", $year, $title, $description, $imagePath, $id);

    if ($stmt->execute()) {
        echo "<p style='text-align:center; color:green;'>✔ تم التعديل بنجاح!</p>";
        echo "<p style='text-align:center;'><a href='managearchive.php'>⬅ العودة للصفحة الرئيسية</a></p>";
        $event['event_year'] = $year;
        $event['event_title'] = $title;
        $event['event_description'] = $description;
        $event['image_url'] = $imagePath;
    } else {
        echo "<p style='text-align:center; color:red;'>✖ حدث خطأ أثناء التعديل: " . $stmt->error . "</p>";
    }

    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل الحدث</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #E7E4D8;
            color: #3b141c;
            font-family: 'Rakkas', cursive;
            padding: 40px;
        }
        form {
            max-width: 600px;
            margin: auto;
            background-color: #37000d;
            color: #E7E4D8;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px #000;
        }
        label {
            display: block;
            margin-top: 15px;
            font-size: 1.2em;
        }
        input[type="text"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            border: none;
            margin-top: 5px;
            font-size: 1em;
        }
        input[type="submit"] {
            background-color: #840032;
            color: #fff0d6;
            padding: 12px 20px;
            border: none;
            border-radius: 15px;
            margin-top: 20px;
            cursor: pointer;
            font-size: 1.2em;
        }
        input[type="submit"]:hover {
            background-color: #a30040;
        }
        img {
            max-width: 100%;
            margin-top: 10px;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<h1>تعديل الحدث</h1>

<form method="post" enctype="multipart/form-data">
    <label for="year">السنة:</label>
    <input type="text" name="year" id="year" value="<?= htmlspecialchars($event['event_year']) ?>" required>

    <label for="title">عنوان الحدث:</label>
    <input type="text" name="title" id="title" value="<?= htmlspecialchars($event['event_title']) ?>" required>

    <label for="description">الوصف:</label>
    <textarea name="description" id="description" rows="5" required><?= htmlspecialchars($event['event_description']) ?></textarea>

    <label for="image">الصورة الحالية:</label>
    <img src="<?= $event['image_url'] ?>" alt="صورة الحدث">

    <label for="image">تحديث الصورة (اختياري):</label>
    <input type="file" name="image" id="image" accept="image/*">

    <input type="submit" value="حفظ التعديلات">
</form>

</body>
</html>
