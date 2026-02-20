<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>الفنون الشعبية الفلسطينية</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Rakkas', cursive;
            margin: 0;
            background: linear-gradient(to bottom, #fef9f4, #fff3e6);
            color: #333;
            padding: 2rem;
        }

        h1.page-title {
            text-align: center;
            color: #37000d;
            margin-bottom: 1rem;
            font-size: 2.5rem;
            text-shadow: 1px 1px 2px #d9d9d9;
        }

        form {
            text-align: center;
            margin-bottom: 2rem;
        }

        input[type="text"] {
            padding: 0.5rem 1rem;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-family: 'Rakkas', cursive;
            font-size: 1rem;
            width: 250px;
        }

        button {
            padding: 0.5rem 1.5rem;
            background-color: #37000d;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-family: 'Rakkas', cursive;
            font-size: 1rem;
            margin-right: 10px;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
        }

        .card {
            width: 300px;
            background-color: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 5px solid #37000d;
        }

        .card-content {
            padding: 1rem 1.2rem;
        }

        .card-content h2 {
            margin-top: 0;
            font-size: 1.4rem;
            color: #37000d;
        }

        .card-content p {
            margin: 0.5rem 0;
            font-size: 1rem;
            line-height: 1.5;
        }

        .card-content a {
            display: inline-block;
            margin-top: 0.8rem;
            padding: 0.4rem 0.8rem;
            background-color: #37000d;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .card-content a:hover {
            background-color: #5c0019;
        }

        @media (max-width: 768px) {
            .card {
                width: 90%;
            }
        }
        .more-button {
            display: inline-block;
            margin-top: 0.5rem;
            padding: 0.4rem 0.8rem;
            background-color: #37000d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
        }

        .more-button:hover {
            background-color: #37000d;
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

<h1 class="page-title"> الفنون الشعبية الفلسطينية</h1>

<form method="GET">
    <input type="text" name="search" placeholder="ابحث عن فن بالاسم..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
    <button type="submit">بحث</button>
</form>

<div class="container">

    <?php
    $conn = new mysqli("localhost", "root", "", "artdatabase");
    if ($conn->connect_error) {
        die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
    }

    $searchTerm = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : '';
    $sql = "SELECT * FROM folk_arts";
    if (!empty($searchTerm)) {
        $sql .= " WHERE name LIKE '%$searchTerm%'";
    }

    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo '
<div class="card">
    <img src="images/' . htmlspecialchars($row["image_url"]) . '" alt="' . htmlspecialchars($row["name"]) . '">
    <div class="card-content">
        <h2>' . htmlspecialchars($row["name"]) . '</h2>
        <p><strong>الأصل:</strong> ' . htmlspecialchars($row["origin"]) . '</p>
        <p><strong>الوصف:</strong> ' . htmlspecialchars($row["description"]) . '</p>
        <p><strong>الأدوات:</strong> ' . htmlspecialchars($row["tools_used"]) . '</p>
        <p><strong>السياق:</strong> ' . htmlspecialchars($row["usage_context"]) . '</p>';
            if (!empty($row["video_url"])) {
                echo '<a href="' . htmlspecialchars($row["video_url"]) . '" target="_blank">شاهد الفيديو</a>';
            }
           // echo '<a href="details.php?id=' . urlencode($row["id"]) . '" class="more-button">عرض المزيد</a>';
            echo '</div></div>';
        }
    } else {
        echo "<p style='text-align:center; font-size:1.2rem;'>لم يتم العثور على نتائج.</p>";
    }

    $conn->close();
    ?>

</div>
</body>
</html>
