<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الأحداث التاريخية</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #E7E4D8;
            color: #3b141c;
            font-family: 'Rakkas', cursive;
            padding: 40px;
        }
        h1, h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        form {
            max-width: 600px;
            margin: auto;
            background-color: #37000d;
            color: #E7E4D8;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px #000;
            margin-bottom: 40px;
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
        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background-color: #E7E4D8;
        }
        th, td {
            padding: 10px;
            border: 1px solid #999;
            text-align: center;
        }
        a.button {
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
            margin: 0 3px;
        }
        .edit-btn {
            background-color: #4CAF50;
        }
        .delete-btn {
            background-color: #f44336;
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
<a href="admins.html" class="home-button">الصفحة الرئيسية</a>

<h1>إضافة حدث تاريخي فلسطيني</h1>

<form action="" method="post" enctype="multipart/form-data">
    <label for="year">السنة:</label>
    <input type="text" name="year" id="year" required>

    <label for="title">عنوان الحدث:</label>
    <input type="text" name="title" id="title" required>

    <label for="description">الوصف:</label>
    <textarea name="description" id="description" rows="5" required></textarea>

    <label for="image">الصورة:</label>
    <input type="file" name="image" id="image" accept="image/*" required>

    <input type="submit" value="أضف الحدث">
</form>

<h2>بحث عن الأحداث حسب السنة</h2>
<form method="get">
    <label for="search_year">أدخل السنة:</label>
    <input type="text" name="search_year" id="search_year" required>
    <input type="submit" value="بحث">
</form>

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

// معالجة الإضافة
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $year = $_POST["year"];
    $title = $_POST["title"];
    $description = $_POST["description"];
    $imagePath = "";

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $uploadDir = "images/";
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $imageName = basename($_FILES["image"]["name"]);
        $targetFile = $uploadDir . time() . "_" . $imageName;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $imagePath = $targetFile;
        } else {
            echo "<p style='text-align:center; color:#ff7f7f;'>✖ فشل في رفع الصورة.</p>";
            exit;
        }
    }

    $stmt = $conn->prepare("INSERT INTO palestinian_history (event_year, event_title, event_description, image_url) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $year, $title, $description, $imagePath);

    if ($stmt->execute()) {
        echo "<p style='text-align:center; color:#7fff9f;'>✔ تم إضافة الحدث بنجاح!</p>";
    } else {
        echo "<p style='text-align:center; color:#ff7f7f;'>✖ حدث خطأ: " . $stmt->error . "</p>";
    }

    $stmt->close();
}

// حذف حدث
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $conn->query("DELETE FROM palestinian_history WHERE id = $id");
    echo "<p style='text-align:center; color:red;'>✔ تم حذف الحدث.</p>";
}

// عرض نتائج البحث
if (isset($_GET['search_year'])) {
    $search_year = $conn->real_escape_string($_GET['search_year']);
    $result = $conn->query("SELECT * FROM palestinian_history WHERE event_year = '$search_year'");

    if ($result->num_rows > 0) {
        echo "<h2>النتائج للسنة: $search_year</h2>";
        echo "<table><tr><th>السنة</th><th>العنوان</th><th>الوصف</th><th>الصورة</th><th>إجراءات</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['event_year']}</td>
                <td>{$row['event_title']}</td>
                <td>{$row['event_description']}</td>
                <td><img src='{$row['image_url']}' width='100'></td>
                <td>
                    <a href='edit_event.php?id={$row['id']}' class='button edit-btn'>تعديل</a>
                    <a href='?delete_id={$row['id']}' class='button delete-btn' onclick='return confirm(\"هل أنت متأكد من الحذف؟\")'>حذف</a>
                </td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='text-align:center; color:#a00;'>✖ لا توجد نتائج لهذه السنة.</p>";
    }
}

$conn->close();
?>
</body>
</html>
