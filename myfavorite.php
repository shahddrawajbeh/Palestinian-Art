<?php
session_start();
$host = 'localhost';
$db   = 'artdatabase';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

// تحقق إذا المستخدم مسجل دخول
if (!isset($_SESSION['user_id'])) {
    echo "<p style='text-align:center; color:red;'>يرجى تسجيل الدخول لرؤية المفضلات.</p>";
    exit;
}

$user_id = intval($_SESSION['user_id']);

// جلب اللوحات المفضلة للمستخدم
$sql = "SELECT artworks.artwork_id, artworks.title, artworks.year, artworks.image_url
        FROM favorites
        JOIN artworks ON favorites.artwork_id = artworks.artwork_id
        WHERE favorites.user_id = $user_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>أعمالي المفضلة</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #E7E4D8;
            font-family: 'Rakkas', sans-serif;
            padding: 20px;
            color: #37000d;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            max-width: 1000px;
            margin: auto;
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            text-align: center;
            padding: 10px;
        }

        .card img {
            width: 100%;
            height: 320px;
            object-fit: cover;
            border-radius: 5px;
        }

        .card h3 {
            margin-top: 10px;
            font-size: 1.1rem;
        }

        .card p {
            font-size: 0.9rem;
            color: #555;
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
<a href="test.php" class="home-button">الصفحة الرئيسية</a>

<h1> مفضلاتي</h1>

<div class="gallery">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <img src="<?= htmlspecialchars($row['image_url']); ?>" alt="لوحة فنية">
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center;">لا توجد أعمال مفضلة حتى الآن.</p>
    <?php endif; ?>
</div>


</body>
</html>
