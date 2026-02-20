<?php
$pdo = new PDO("mysql:host=localhost;dbname=artdatabase", "root", "");
$searchTerm = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $searchTerm = $_POST['search'];
    $stmt = $pdo->prepare("SELECT * FROM folk_arts WHERE name LIKE ?");
    $stmt->execute(["%$searchTerm%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM folk_arts");
}
$arts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الفنون الشعبية</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Rakkas', sans-serif;
            background-color: #E7E4D8;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #3B141C;
        }

        form {
            text-align: center;
            margin-bottom: 20px;
        }

        input[type="text"] {
            padding: 10px;
            width: 300px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            padding: 10px 15px;
            background-color: #3B141C;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }

        th {
            background-color: #E7E4D8;
        }

        .actions a {
            margin: 0 5px;
            text-decoration: none;
            padding: 5px 10px;
            color: white;
            border-radius: 3px;
        }

        .edit {
            background-color: #5B1A2A;
        }

        .delete {
            background-color: #B22222;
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

<h1>إدارة الفنون الشعبية</h1>
<a href="ADDART.php" class="home-button">الصفحة الرئيسية</a>

<form method="POST">
    <input type="text" name="search" placeholder="🔍 ابحث عن فن شعبي..." value="<?= htmlspecialchars($searchTerm) ?>">
    <button type="submit">بحث</button>
</form>

<table>
    <tr>
        <th>الاسم</th>
        <th>الوصف</th>
        <th>المنشأ</th>
        <th>الأدوات</th>
        <th>رابط فيديو</th>
        <th>صورة</th>
        <th>الإجراءات</th>
    </tr>
    <?php foreach ($arts as $art): ?>
        <tr>
            <td><?= htmlspecialchars($art['name']) ?></td>
            <td><?= htmlspecialchars($art['description']) ?></td>
            <td><?= htmlspecialchars($art['origin']) ?></td>
            <td><?= htmlspecialchars($art['tools_used']) ?></td>
            <td>
                <?php if (!empty($art['video_url'])): ?>
                    <a href="<?= htmlspecialchars($art['video_url']) ?>" target="_blank">📺 مشاهدة</a>
                <?php endif; ?>
            </td>
            <td>
                <?php if (!empty($art['image_url'])): ?>
                    <img src="images/<?= htmlspecialchars($art['image_url']) ?>" width="50">
                <?php endif; ?>
            </td>
            <td class="actions">
                <a class="edit" href="editfolks.php?id=<?= $art['id'] ?>">تعديل</a>
                <a class="delete" href="deletefolks.php?id=<?= $art['id'] ?>" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<!-- زر الرجوع -->
<form action="ADDART.php" method="get" style="text-align: center; margin-top: 20px;">

</form>
</body>
</html>

