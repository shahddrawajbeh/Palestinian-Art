<?php
$host = "localhost";
$dbname = "artdatabase";
$username = "root";
$password = "";

$conn = mysqli_connect($host, $username, $password, $dbname);

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}

// عملية الحذف إذا تم إرسال id عبر GET
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $comment_id = $_GET['delete'];
    $delete_query = "DELETE FROM comments WHERE id = $comment_id";
    mysqli_query($conn, $delete_query);
    // إعادة التوجيه لتحديث الصفحة بدون البراميتر
    header("Location: view_comments.php");
    exit();
}

// استعلام عرض التعليقات
$query = "SELECT * FROM view_comments_with_art ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعليقات المستخدمين على اللوحات</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #37000d;
            color: #37000d;
            font-family: 'Rakkas', cursive;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 28px;
            color: #E7E4D8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #E7E4D8;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            text-align: right;
            border-bottom: 1px solid #333;
        }

        th {
            background-color:  #E7E4D8;
            color:  #37000d;
        }

        tr:hover {
            background-color: rgba(59, 20, 28, 0.7);
        }

        img {
            max-width: 100px;
            border-radius: 8px;
            border: 1px solid #555;
        }

        a.delete {
            color: red;
            text-decoration: none;
            font-weight: bold;
        }

        a.delete:hover {
            text-decoration: underline;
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

<h2>تعليقات المستخدمين على اللوحات</h2>

<table>
    <tr>
        <th>اللوحة</th>
        <th>الصورة</th>
        <th>المستخدم</th>
        <th>التعليق</th>
        <th>التاريخ</th>
        <th>حذف</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['artwork_title']); ?></td>
            <td><img src="<?php echo htmlspecialchars($row['image_url']); ?>" alt="صورة اللوحة"></td>
            <td><?php echo htmlspecialchars($row['username']); ?></td>
            <td><?php echo htmlspecialchars($row['comment']); ?></td>
            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
            <td>
                <a href="view_comments.php?delete=<?php echo $row['id']; ?>"
                   class="delete"
                   onclick="return confirm('هل أنت متأكد من حذف هذا التعليق؟');">
                    ️ حذف
                </a>
            </td>
        </tr>
    <?php } ?>
</table>

</body>
</html>

<?php
mysqli_close($conn);
?>
