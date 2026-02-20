<?php
// بدء الجلسة
session_start();

// الاتصال بقاعدة البيانات
$pdo = new PDO("mysql:host=localhost;dbname=artdatabase;charset=utf8", "root", "");

// التحقق من وجود artist_id سواء في GET أو POST
if (isset($_GET['artist_id'])) {
    $artist_id = $_GET['artist_id'];
} elseif (isset($_POST['artist_id'])) {
    $artist_id = $_POST['artist_id'];
} else {
    echo "لم يتم تحديد الفنان.";
    exit;
}

// جلب الأعمال الفنية للفنان المحدد فقط
$stmt = $pdo->prepare("SELECT * FROM artworks WHERE artist_id = :artist_id ORDER BY year ASC");
$stmt->execute([':artist_id' => $artist_id]);
$artworks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// جلب المفضلات إذا كان المستخدم مسجل دخول
$favorited_ids = [];
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt = $pdo->prepare("SELECT artwork_id FROM favorites WHERE user_id = :user_id");
    $stmt->execute([':user_id' => $user_id]);
    $favorited_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// التحقق من إرسال التعليق
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['comment'])) {
    if (!isset($_SESSION['user_id'])) {
        echo "يرجى تسجيل الدخول أولاً.";
        exit;
    }
    $user_id = $_SESSION['user_id'];
    $artwork_id = $_POST['artwork_id'];
    $comment = $_POST['comment'];

    $stmt = $pdo->prepare("INSERT INTO comments (artwork_id, user_id, comment) VALUES (:artwork_id, :user_id, :comment)");
    $stmt->execute([
        ':artwork_id' => $artwork_id,
        ':user_id' => $user_id,
        ':comment' => $comment
    ]);
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>معرض اللوحات الفنية</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Rakkas', cursive;
            background: #3b141c;
            color: #fff;
            margin: 0;
        }
        .favorited {
            color: #ff6b6b;
        }
        .slider-container { max-width: 1200px; margin: 80px auto; overflow: hidden; position: relative; }
        .slider-track { display: flex; transition: transform 0.5s ease; }
        .slide {
            min-width: 100%;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #000; /* لو احتاجت خلفية */
        }

        .slide img {
            width: 100%;
            height: auto;       /* عشان ارتفاع الصورة يتغير تلقائيًا */
            max-height: 600px;  /* عشان ما تزيدش عن 600 بكسل لو الشاشة كبيرة */
            object-fit: contain; /* عشان الصورة كلها تظهر بدون قص */
            border-radius: 12px;
            background-color: #37000d;
            display: block;     /* عشان يزيل الفراغات تحت الصورة */
        }
        .info { position: absolute; bottom: 30px; left: 30px; background: rgb(59, 20, 28); padding: 15px 25px; border-radius: 10px; }
        .actions i { cursor: pointer; margin-right: 15px; font-size: 20px; transition: color 0.3s; }
        .slider-buttons { text-align: center; margin-top: 20px; }
        .nav-button { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.2); border: none; font-size: 32px; border-radius: 50%; cursor: pointer; z-index: 10; }
        .nav-button.left { left: 15px; }
        .nav-button.right { right: 15px; }
        .comment-box { max-width: 800px; margin: 40px auto; text-align: center; }
        .comment-box textarea { width: 80%; height: 80px; border-radius: 8px; padding: 10px; font-size: 16px; }
        @media (max-width: 768px) {
            .slide img {
                max-height: 300px; /* أقل ارتفاع على الشاشات الصغيرة */
            }
        }

    </style>
</head>
<body>

<div class="slider-container">
    <div class="slider-track" id="sliderTrack">
        <?php foreach ($artworks as $art):
            $isFavorited = in_array($art['artwork_id'], $favorited_ids);
            $heartClass = $isFavorited ? 'fa-solid fa-heart favorited' : 'fa-regular fa-heart';
            ?>
            <div class="slide" data-index="<?= $art['artwork_id']; ?>">
                <img src="<?= htmlspecialchars($art['image_url']) ?>" alt="<?= htmlspecialchars($art['title']) ?>">
                <div class="info">
                    <h2><?= htmlspecialchars($art['title']) ?></h2>
                    <p>السنة: <?= htmlspecialchars($art['year']) ?></p>
                    <div class="actions">
                        <i class="<?= $heartClass ?>" onclick="toggleFavorite(<?= $art['artwork_id'] ?>, this)"></i>
                        <i class="fa fa-comment" title="تعليق"></i>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="slider-buttons">
    <button class="nav-button left" onclick="prevSlide()"><i class="fa fa-chevron-left"></i></button>
    <button class="nav-button right" onclick="nextSlide()"><i class="fa fa-chevron-right"></i></button>
</div>

<form method="POST">
    <div class="comment-box" id="commentBox" style="display: none;">
        <h3>أضف تعليقك</h3>
        <textarea name="comment" placeholder="اكتب تعليقك هنا..."></textarea><br>
        <input type="hidden" name="artwork_id" id="artworkId">
        <input type="hidden" name="artist_id" value="<?= htmlspecialchars($artist_id) ?>">
        <button type="submit">إرسال التعليق</button>
    </div>
</form>

<script>
    let currentIndex = 0;
    const slides = document.querySelectorAll('.slide');
    const sliderTrack = document.getElementById('sliderTrack');
    const commentBox = document.getElementById('commentBox');
    const artworkIdInput = document.getElementById('artworkId');

    function updateSlider() {
        sliderTrack.style.transform = 'translateX(' + (-currentIndex * 100) + '%)';
        const currentSlide = slides[currentIndex];
        const artworkId = currentSlide.getAttribute('data-index');
        artworkIdInput.value = artworkId;
        commentBox.style.display = 'block';
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % slides.length;
        updateSlider();
    }

    function prevSlide() {
        currentIndex = (currentIndex - 1 + slides.length) % slides.length;
        updateSlider();
    }

    function toggleFavorite(artworkId, iconElement) {
        fetch('toggle_favorite.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'artwork_id=' + artworkId
        })
            .then(response => response.text())
            .then(result => {
                if (result.trim() === 'added') {
                    iconElement.classList.remove('fa-regular');
                    iconElement.classList.add('fa-solid', 'favorited');
                } else if (result.trim() === 'removed') {
                    iconElement.classList.remove('fa-solid', 'favorited');
                    iconElement.classList.add('fa-regular');
                } else {
                    console.log('Unexpected response:', result);
                }
            })
            .catch(err => {
                console.error('Error toggling favorite:', err);
            });
    }


    window.onload = updateSlider;
</script>
</body>
</html>
