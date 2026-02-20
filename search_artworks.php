<?php
$host = 'localhost';
$db   = 'artdatabase';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

$search = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';

$query = "
    SELECT a.artwork_id, a.title, a.year, a.image_url, a.created_at, artists.name AS artist_name
    FROM artworks a
    JOIN artists ON a.artist_id = artists.artist_id
    WHERE a.title LIKE '%$search%' OR artists.name LIKE '%$search%'
    ORDER BY a.created_at DESC
";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>بحث عن الأعمال الفنية</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <style>
        body {
            background: #E7E4D8;
            font-family: 'Rakkas', sans-serif;
            padding: 20px;
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        nav ul li {
            margin: 0 10px;
        }

        nav ul li a {
            text-decoration: none;
            color: #3B141C;
            font-size: 18px;
            padding: 10px 15px;
            border-radius: 5px;
            background-color: #fff;
        }

        nav ul li a:hover {
            background-color: #3B141C;
            color: #fff;
        }

        h1 {
            text-align: center;
            color: #37000d;
        }

        form {
            max-width: 500px;
            margin: 20px auto;
            text-align: center;
        }

        input[type="text"] {
            width: 70%;
            padding: 10px;
            font-size: 1rem;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type="submit"] {
            padding: 10px 15px;
            font-size: 1rem;
            background-color: #3B141C;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        table {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ccc;
            text-align: center;
        }

        img {
            max-width: 80px;
            height: auto;
        }

        .actions a {
            padding: 6px 10px;
            background-color: #37000d;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            margin: 0 3px;
        }

        .actions a:hover {
            background-color: #000;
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

<a href="add_artwork.php" class="home-button">الصفحة الرئيسية</a>


<h1>البحث عن عمل فني</h1>

<form method="GET">
    <input type="text" name="search" placeholder="ابحث بعنوان العمل أو اسم الفنان" value="<?= htmlspecialchars($search) ?>">
    <input type="submit" value="بحث">
</form>

<?php if ($result->num_rows > 0): ?>
    <table>
        <thead>
        <tr>
            <th>العنوان</th>
            <th>الفنان</th>
            <th>السنة</th>
            <th>الصورة</th>
            <th>تاريخ الإضافة</th>
            <th>الخيارات</th>
        </tr>
        </thead>
        <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['artist_name']) ?></td>
                <td><?= $row['year'] ?></td>
                <td><img src="<?= htmlspecialchars($row['image_url']) ?>" alt="صورة العمل"></td>
                <td><?= $row['created_at'] ?></td>
                <td class="actions">
                    <a href="edit_artwork.php?id=<?= $row['artwork_id'] ?>">️ تعديل</a>
                    <a href="delete_artwork.php?id=<?= $row['artwork_id'] ?>" onclick="return confirm('هل أنت متأكد من الحذف؟');">️ حذف</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
<?php else: ?>
    <p style="text-align:center; margin-top:20px;">لا توجد نتائج مطابقة.</p>
<?php endif; ?>

</body>
</html>
