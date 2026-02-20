<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "artdatabase";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

$results = [];
if (isset($_GET['search'])) {
    $search = "%" . $_GET['search'] . "%";
    $sql = "SELECT * FROM artists WHERE name LIKE ? OR category LIKE ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $search, $search);
    $stmt->execute();
    $results = $stmt->get_result();
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>بحث عن فنان</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Rakkas', cursive;
            background-color: #E7E4D8;
            padding: 30px;
            direction: rtl;
        }

        h2 {
            text-align: center;
            color: #3B141C;
            margin-bottom: 30px;
        }

        form {
            text-align: center;
            margin-bottom: 30px;
        }

        input[type="text"] {
            padding: 10px;
            width: 300px;
            font-size: 18px;
            border-radius: 5px;
            border: 1px solid #aaa;
        }

        input[type="submit"] {
            padding: 10px 20px;
            font-size: 18px;
            background-color: #3B141C;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #ccc;
            text-align: center;
        }

        a.button {
            padding: 6px 12px;
            background-color: #5B1A2A;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        a.button:hover {
            background-color: #7A2B3A;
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
<a href="manageartist.html" class="home-button">الصفحة الرئيسية</a>

<h2>بحث عن فنان</h2>

<form method="GET" action="">
    <input type="text" name="search" placeholder="أدخل اسم الفنان أو الفئة" required>
    <input type="submit" value="بحث">
</form>

<?php if (isset($_GET['search'])): ?>
    <?php if ($results->num_rows > 0): ?>
        <table>
            <tr>
                <th>الاسم</th>
                <th>الفئة</th>
                <th>تعديل</th>
                <th>حذف</th>
            </tr>
            <?php while ($row = $results->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                    <td><a class="button" href="editartist.php?id=<?php echo $row['artist_id']; ?>">تعديل</a></td>
                    <td><a class="button" href="delete.php?id=<?php echo $row['artist_id']; ?>" onclick="return confirm('هل أنت متأكد من حذف الفنان؟');">حذف</a></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align: center;">لا توجد نتائج مطابقة.</p>
    <?php endif; ?>
<?php endif; ?>

<?php if (isset($_GET['deleted'])): ?>
    <p class="message">تم حذف الفنان بنجاح.</p>
<?php endif; ?>


</body>
</html>
