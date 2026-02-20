<?php
$pdo = new PDO("mysql:host=localhost;dbname=artdatabase", "root", "");
$searchTerm = '';

// تنفيذ الحذف إذا تم تمرير معرّف المستخدم
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage_user.php"); // استبدل باسم الملف إن لزم
    exit;
}

// عملية البحث
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $searchTerm = $_POST['search'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE full_name LIKE ?");
    $stmt->execute(["%$searchTerm%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM users");
}
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
$userCount = count($users);

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المستخدمين</title>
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
<a href="admins.html" class="home-button">الصفحة الرئيسية</a>

<h1>إدارة المستخدمين</h1>

<form method="POST">
    <input type="text" name="search" placeholder="🔍 ابحث عن مستخدم..." value="<?= htmlspecialchars($searchTerm) ?>">
    <button type="submit">بحث</button>
</form>
<h3 style="text-align: center; color: #3B141C;">عدد المستخدمين: <?= $userCount ?></h3>

<table>
    <tr>
        <th>الاسم</th>
        <th>البريد الإلكتروني</th>
        <th>الإجراءات</th>
    </tr>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= htmlspecialchars($user['full_name']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td class="actions">
                <a class="delete" href="?delete_id=<?= $user['id'] ?>" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">حذف</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<form action="admins.html" method="get" style="text-align: center; margin-top: 20px;">
</form>
</body>
</html>
