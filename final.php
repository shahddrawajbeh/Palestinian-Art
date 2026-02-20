<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "❌ يجب تسجيل الدخول لعرض الصور.";
    exit;
}

$conn = new mysqli("localhost", "root", "", "artdatabase");
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات.");
}

$userId = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT image_url, type, uploaded_at FROM images WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>صوري</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">

    <style>
        body {
            direction: rtl;
            font-family: 'Rakkas', cursive;
            background-color: #E7E4D8;
            text-align: center;
            padding: 20px;
        }
        h1 {
            color: #8b0000;
        }
        .gallery {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }
        .image-box {
            border: 2px solid #888;
            border-radius: 10px;
            margin: 10px;
            padding: 10px;
            background-color: #fff;
            width: 250px;
        }
        img {
            max-width: 100%;
            border-radius: 5px;
        }
        .info {
            margin-top: 5px;
            color: #555;
            font-size: 14px;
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

<h1>️   أعمالي الفنية</h1>

<div class="gallery">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="image-box">
            <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="لوحة">
            <div class="info">
            </div>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
