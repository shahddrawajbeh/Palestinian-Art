<?php
$host = 'localhost';
$db   = 'artdatabase';
$user = 'root'; // المستخدم الافتراضي في XAMPP
$pass = '';     // كلمة السر عادةً تكون فاضية

// إنشاء الاتصال
$conn = new mysqli($host, $user, $pass, $db);

// التأكد من نجاح الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

$conn->set_charset("utf8");

$sql = "SELECT * FROM artists";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">

    <title>صفحة الفنانين</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">

    <!-- انسخ نفس CSS الموجود في كودك -->
    <style>
        :root {
            --background-dark: #E7E4D8;
            --text-light: rgb(55, 0, 13);
            --text-lighter: #37000d;
            --spacing-s: 8px;
            --spacing-m: 16px;
            --spacing-l: 24px;
            --spacing-xl: 32px;
            --spacing-xxl: 64px;
            --width-container: 1200px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--background-dark);
            font-family: 'Rakkas', sans-serif;
            padding: 20px;
        }

        nav {
            width: 100%;
            background-color: #E7E4D8;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgb(245, 245, 220);
            margin-bottom: 30px;
        }

        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
        }

        nav ul li {
            margin: 0 10px;
        }

        nav ul li a {
            text-decoration: none;
            color: var(--text-light);
            font-size: 18px;
            padding: 10px 15px;
            border-radius: 5px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        nav ul li a:hover {
            background-color: #3B141C;
            color: #fff;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 36px;
            color: var(--text-lighter);
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: var(--spacing-l);
            max-width: var(--width-container);
            margin: auto;
        }

        .card {
            position: relative;
            list-style: none;
            overflow: hidden;
            border-radius: var(--spacing-l);
            box-shadow: 0 4px 12px rgb(245, 245, 220);
            background: #fff;
            cursor: pointer;
            text-align: right;
        }

        .card:before {
            content: '';
            display: block;
            padding-bottom: 150%;
        }


        .card__background {
            background-size: cover;
            background-position: center;
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            filter: brightness(0.7);
            transition: transform 0.3s ease, filter 0.3s ease;
        }

        .card:hover .card__background {
            transform: scale(1.05);
        }

        .card__content {
            position: absolute;
            top: 0;
            right: 0;
            padding: var(--spacing-l);
            color: #fff;
        }

        .card__category {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.8);
            margin-bottom: var(--spacing-s);
        }


        .card__heading {
            font-size: 1.6rem;
            text-shadow: 2px 2px 10px rgb(55, 0, 13);
            line-height: 1.4;
        }
        .card__background {
            background-size: cover;
            background-position: center;
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            filter: brightness(1.2) saturate(1.2) contrast(1.1); /* هنا تم تعديل الفلتر */
            transition: transform 0.3s ease, filter 0.3s ease;
        }


        .card:hover .card__background {
            transform: scale(1.05) translateZ(0);
        }

        .card-grid:hover > .card:not(:hover) .card__background {
            filter: blur(4px) brightness(1.1);
            transition: filter 0.3s ease;
        }



        @media (max-width: 600px) {
            .card-grid {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            }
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

<h1>الفنانون الفلسطينيون</h1>





<div class="card-grid">
    <?php while($row = $result->fetch_assoc()): ?>
        <a class="card" href="artist_details.php?artist_id=<?= $row['artist_id']; ?>">
            <div class="card__background" style="background-image: url('<?= $row['image_url']; ?>');"></div>
            <div class="card__content">
                <p class="card__category"><?= $row['category']; ?></p>
                <h3 class="card__heading"><?= $row['name']; ?></h3>
            </div>
        </a>
    <?php endwhile; ?>
</div>

</body>
</html>
