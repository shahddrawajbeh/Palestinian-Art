<?php
//$servername = "localhost";
//$username = "root";
//$password = "";
//$dbname = "artdatabase";
//
//$conn = new mysqli($servername, $username, $password, $dbname);
//if ($conn->connect_error) {
//    die("فشل الاتصال: " . $conn->connect_error);
//}
//
//$sql = "SELECT artist_id, name, image_url FROM artists";
//$result = $conn->query($sql);
//?>
<!--<!DOCTYPE html>-->
<!--<html lang="ar" dir="rtl">-->
<!--<head>-->
<!--    <meta charset="UTF-8">-->
<!--    <title>إدارة الفنانين</title>-->
<!--    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">-->
<!--    <style>-->
<!--        :root {-->
<!--            --background-dark: #E7E4D8;-->
<!--            --text-light: rgba(59, 20, 28, 0.7);-->
<!--            --text-lighter: #3B141C;-->
<!--            --spacing-m: 16px;-->
<!--            --spacing-l: 24px;-->
<!--            --spacing-xl: 32px;-->
<!--            --width-container: 1200px;-->
<!--        }-->
<!---->
<!--        * {-->
<!--            margin: 0;-->
<!--            padding: 0;-->
<!--            box-sizing: border-box;-->
<!--        }-->
<!---->
<!--        body {-->
<!--            background: var(--background-dark);-->
<!--            font-family: 'Rakkas', cursive;-->
<!--            padding: 20px;-->
<!--        }-->
<!---->
<!--        nav {-->
<!--            width: 100%;-->
<!--            background-color: #E7E4D8;-->
<!--            border-radius: 5px;-->
<!--            box-shadow: 0 4px 8px rgb(245, 245, 220);-->
<!--            margin-bottom: 30px;-->
<!--        }-->
<!---->
<!--        nav ul {-->
<!--            list-style: none;-->
<!--            display: flex;-->
<!--            justify-content: center;-->
<!--            padding: 0;-->
<!--        }-->
<!---->
<!--        nav ul li {-->
<!--            margin: 0 10px;-->
<!--        }-->
<!---->
<!--        nav ul li a {-->
<!--            text-decoration: none;-->
<!--            color: var(--text-light);-->
<!--            font-size: 18px;-->
<!--            padding: 10px 15px;-->
<!--            border-radius: 5px;-->
<!--            transition: background-color 0.3s ease, color 0.3s ease;-->
<!--        }-->
<!---->
<!--        nav ul li a:hover {-->
<!--            background-color: #3B141C;-->
<!--            color: #fff;-->
<!--        }-->
<!---->
<!--        h1 {-->
<!--            text-align: center;-->
<!--            margin-bottom: var(--spacing-xl);-->
<!--            font-size: 36px;-->
<!--            color: var(--text-lighter);-->
<!--        }-->
<!---->
<!--        .admin-actions {-->
<!--            display: flex;-->
<!--            justify-content: center;-->
<!--            gap: var(--spacing-m);-->
<!--            margin-bottom: var(--spacing-l);-->
<!--        }-->
<!---->
<!--        .admin-actions button {-->
<!--            padding: 10px 20px;-->
<!--            font-size: 18px;-->
<!--            border: none;-->
<!--            background-color: #3B141C;-->
<!--            color: white;-->
<!--            cursor: pointer;-->
<!--            border-radius: 5px;-->
<!--            transition: background-color 0.3s ease;-->
<!--        }-->
<!---->
<!--        .admin-actions button:hover {-->
<!--            background-color: #5B1A2A;-->
<!--        }-->
<!---->
<!--        .artist-cards-container {-->
<!--            display: flex;-->
<!--            overflow-x: auto; /* يسمح بالتمرير الأفقي */-->
<!--            gap: var(--spacing-l);-->
<!--            padding: var(--spacing-m);-->
<!--        }-->
<!---->
<!--        .artist-card {-->
<!--            background-color: white;-->
<!--            padding: var(--spacing-m);-->
<!--            border-radius: 8px;-->
<!--            text-align: center;-->
<!--            box-shadow: 0 4px 12px rgb(245, 245, 220);-->
<!--            min-width: 220px; /* تحديد عرض ثابت للبطاقات */-->
<!--        }-->
<!---->
<!--        .artist-card img {-->
<!--            width: 100%;-->
<!--            height: auto;-->
<!--            max-width: 200px; /* تحديد الحجم المناسب */-->
<!--            border-radius: 8px;-->
<!--        }-->
<!---->
<!--        .artist-card h3 {-->
<!--            font-size: 20px;-->
<!--            color: #3B141C;-->
<!--            margin-top: 10px;-->
<!--        }-->
<!---->
<!--        .no-artists {-->
<!--            text-align: center;-->
<!--            font-size: 18px;-->
<!--            color: #999;-->
<!--            margin-top: var(--spacing-l);-->
<!--        }-->
<!---->
<!--    </style>-->
<!--</head>-->
<!--<body>-->
<!---->
<!--<nav>-->
<!--    <ul>-->
<!--        <li><a href="admins.html">الصفحة الرئيسية</a></li>-->
<!--        <li><a href="add-artist-action.php">إضافة فنان</a></li>-->
<!--        <li><a href="search-artists.php">بحث عن فنان</a></li>-->
<!--    </ul>-->
<!--</nav>-->
<!---->
<!--<h1>قائمة الفنانين</h1>-->
<!---->
<!--<div class="artist-cards-container">-->
<!--    --><?php
//    if ($result->num_rows > 0) {
//        while ($row = $result->fetch_assoc()) {
//            // عرض الصورة بناءً على مسارها المخزن في قاعدة البيانات
//            $imagePath = $row['image_url']; // المسار الذي تم تخزينه في قاعدة البيانات
//            echo "<div class='artist-card'>
//                    <img src='images/$imagePath' alt='{$row['name']}'>
//                    <h3>{$row['name']}</h3>
//                  </div>";
//        }
//    } else {
//        echo "<p class='no-artists'>لا يوجد فنانين حالياً.</p>";
//    }
//
//    $conn->close();
//    ?>
<!--</div>-->
<!---->
<!--</body>-->
<!--</html>-->
