<?php
// الاتصال بقاعدة البيانات
$host = "localhost";
$db = "artdatabase";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// استعلام جلب الأحداث
$sql = "SELECT * FROM palestinian_history ORDER BY event_year ASC";
$result = $conn->query($sql);

// تجميع المحتوى HTML ديناميكيًا
$timeline_entries = "";
$side = "left"; // البداية من اليسار
while ($row = $result->fetch_assoc()) {
    $year = htmlspecialchars($row['event_year']);
    $title = htmlspecialchars($row['event_title']);
    $desc = htmlspecialchars($row['event_description']);
    $image = htmlspecialchars($row['image_url']);

    $timeline_entries .= "
    <div class='entry $side' data-aos='fade-" . ($side == 'left' ? 'right' : 'left') . "'>
        <div class='content'>
            <h3>$year - $title</h3>
            <p>$desc</p>
            <img src='$image' alt='$title'>
        </div>
    </div>\n";

    // التبديل بين اليمين واليسار
    $side = ($side == "left") ? "right" : "left";
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>نبذة عن التاريخ الفلسطيني</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Maven+Pro&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <style>
        /* نفس التنسيق الذي قدمته */
        .site-title {
            font-family: 'Rakkas', cursive;
        }
        body {
            background-color: #37000d;
            font-family: 'Rakkas', cursive;
            color: #E7E4D8;
            margin: 0;
            padding: 0;
        }
        h1 {
            text-align: center;
            margin: 40px 0;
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
        .timeline {
            position: relative;
            max-width: 1200px;
            margin: auto;
            padding: 20px 0;
        }
        .timeline::after {
            content: '';
            position: absolute;
            width: 6px;
            background-color: #E7E4D8;
            top: 0;
            bottom: 0;
            right: 50%;
            margin-right: -3px;
        }
        .entry {
            padding: 10px 20px;
            position: relative;
            background-color: inherit;
            width: 50%;
        }
        .entry.right {
            margin-right: 50%;
            text-align: right;
        }
        .entry.left {
            margin-left: 50%;
            text-align: right;
        }
        .entry::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            right: -10px;
            background-color: #E7E4D8;
            border: 4px solid #37000d;
            top: 30px;
            border-radius: 50%;
            z-index: 1;
        }
        .entry.right::after {
            left: -10px;
        }
        .entry .content {
            padding: 15px;
            background-color: rgba(231, 228, 216, 0.05);
            border: 1px solid rgba(231, 228, 216, 0.2);
            border-radius: 8px;
        }
        .entry h3 {
            margin-top: 0;
            color: #E7E4D8;
        }
        .entry img {
            width: 100%;
            margin-top: 10px;
            border-radius: 6px;
        }
        @media screen and (max-width: 768px) {
            .entry, .entry.right, .entry.left {
                width: 100%;
                padding-left: 70px;
                padding-right: 25px;
            }
            .timeline::after {
                right: 30px;
            }
            .entry.right::after, .entry.left::after {
                right: 20px;
            }
        }
    </style>
</head>
<body>

<a href="test.php" class="home-button">الصفحة الرئيسية</a>
<h1>نبذة عن التاريخ الفلسطيني</h1>

<div class="timeline">
    <?= $timeline_entries ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init();
</script>

</body>
</html>

