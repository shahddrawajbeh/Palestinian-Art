<?php
$host = 'localhost';
$db   = 'artdatabase';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}
$conn->set_charset("utf8");

// التحقق من artist_id
$artistId = isset($_GET['artist_id']) && is_numeric($_GET['artist_id']) ? intval($_GET['artist_id']) : 0;
if ($artistId == 0) {
    die("لم يتم تحديد الفنان بشكل صحيح.");
}

// جلب بيانات الفنان
$artistSql = $conn->prepare("SELECT * FROM artists WHERE artist_id = ?");
$artistSql->bind_param("i", $artistId);
$artistSql->execute();
$artistResult = $artistSql->get_result();
if ($artistResult->num_rows == 0) {
    die("الفنان غير موجود.");
}
$artist = $artistResult->fetch_assoc();

// جلب الأعمال الفنية
$artworksSql = $conn->prepare("SELECT * FROM artworks WHERE artist_id = ?");
$artworksSql->bind_param("i", $artistId);
$artworksSql->execute();
$artworksResult = $artworksSql->get_result();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($artist['name']); ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            font-family: 'Rakkas', cursive;
            background-color: #E7E4D8;
            color: #111;
        }
        nav {
            background-color: #E7E4D8;
            position: relative;
            top: 0;
            right: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        nav ul {
            list-style: none;
            margin: 0;
            padding: 10px 30px;
            display: flex;
            justify-content: flex-end;
            gap: 20px;
        }
        nav ul li a {
            text-decoration: none;
            color: #3B141C;
            font-size: 15px;
            position: relative;
        }
        nav ul li a::after {
            content: "";
            position: absolute;
            bottom: -5px;
            right: 0;
            width: 0;
            height: 2px;
            background-color: #3B141C;
            transition: 0.3s ease;
        }
        nav ul li a:hover::after {
            width: 100%;
            left: 0;
        }

        header {
            background: url('images/nn.jpg') center/cover no-repeat;
            height: 100vh;
            position: relative;
        }
        .header-text {
            position: absolute;
            top: 40px;
            right: 40px;
            color: #37000d;
            font-size: 80px;
            font-family: 'Rakkas', cursive;
            text-shadow: 2px 2px 6px rgba(0,0,0,0.7);
        }

        section {
            padding: 60px 40px 40px;
            max-width: 1000px;
            margin: auto;
        }

        .section-title {
            font-size: 32px;
            margin-bottom: 20px;
            color: #3B141C;
        }

        .about {
            font-size: 20px;
            line-height: 1.8;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .gallery img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
        }

        #toggleView {
            background-color: #3B141C;
            color: #fff;
            border: none;
            padding: 6px 20px;
            font-size: 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-bottom: 20px;
        }

        #toggleView:hover {
            background-color: #5a2a3d;
        }

        @media (max-width: 600px) {
            header .header-text {
                font-size: 40px;
                right: 20px;
                top: 20px;
            }
            nav ul {
                flex-direction: column;
                align-items: flex-end;
            }
        }
    </style>
</head>
<body>

<nav>
    <ul>
        <li><a href="#about">عن الفنان</a></li>
        <li><a href="#gallery">الأعمال الفنية</a></li>
    </ul>
</nav>

<header>
    <div class="header-text"><?= htmlspecialchars($artist['name']); ?></div>
</header>

<section id="about">
    <h2 class="section-title">نبذة عن الفنان</h2>
    <p class="about"><?= nl2br(htmlspecialchars($artist['biography'])); ?></p>
</section>

<section id="gallery">
    <h2 class="section-title">الأعمال الفنية</h2>
    <button id="toggleView">عرض شرائح</button>
    <div class="gallery">
        <?php if ($artworksResult->num_rows > 0): ?>
            <?php while($art = $artworksResult->fetch_assoc()): ?>
                <?php
                $imageRaw = trim($art['image_url']);
                $imagePath = (strpos($imageRaw, '\\') !== false || strpos($imageRaw, 'C:\\') === 0)
                    ? "images/" . basename($imageRaw)
                    : $imageRaw;
                ?>
                <img src="<?= htmlspecialchars($imagePath); ?>" alt="<?= htmlspecialchars($art['title']); ?>">
            <?php endwhile; ?>
        <?php else: ?>
            <p>لا توجد أعمال فنية متاحة حالياً.</p>
        <?php endif; ?>
    </div>
</section>

<script>
    document.getElementById('toggleView').addEventListener('click', function() {
        // يمكن توجيه المستخدم إلى صفحة عرض شرائح أو تفعيل عرض شرائح ديناميكي هنا
        alert("سيتم تحويلك لعرض الشرائح قريباً...");
         window.location.href = "slideshownew.php?artist_id=<?= $artistId ?>";
    });
</script>

</body>
</html>
