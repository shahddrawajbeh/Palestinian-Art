<?php
$host = 'localhost';
$db   = 'artdatabase';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// جلب الفنانين
$artistsQuery = "SELECT artist_id, name FROM artists";
$artistsResult = $conn->query($artistsQuery);

// جلب بيانات اللوحة
$artworkQuery = "SELECT * FROM artworks WHERE artwork_id = $id";
$artwork = $conn->query($artworkQuery)->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $artistId = intval($_POST['artist_id']);
    $title = $conn->real_escape_string($_POST['title']);
    $year = intval($_POST['year']);

    $updateImg = '';
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'uploads/';
        $fileTmp = $_FILES['image_file']['tmp_name'];
        $fileName = basename($_FILES['image_file']['name']);
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($ext, $allowed)) {
            $newName = uniqid('img_', true) . ".$ext";
            $destPath = $uploadDir . $newName;
            if (move_uploaded_file($fileTmp, $destPath)) {
                // حذف الصورة القديمة
                if (file_exists($artwork['image_url'])) unlink($artwork['image_url']);
                $updateImg = ", image_url = '" . $conn->real_escape_string($destPath) . "'";
            }
        }
    }

    $sql = "
        UPDATE artworks SET
            artist_id = $artistId,
            title = '$title',
            year = $year,
            updated_at = NOW()
            $updateImg
        WHERE artwork_id = $id
    ";
    if ($conn->query($sql)) {
        header("Location: search_artworks.php");
        exit;
    } else {
        $error = "خطأ: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل عمل فني</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <style>
        body {
            background: #E7E4D8;
            font-family: 'Rakkas', sans-serif;
            padding: 20px;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #37000d;
        }
        form {
            max-width: 600px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #3B141C;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 20px;
            font-size: 1rem;
        }
        input[type="submit"] {
            background-color: #3B141C;
            color: #fff;
            cursor: pointer;
            font-size: 1.1rem;
        }
        input[type="submit"]:hover {
            background-color: #37000d;
        }
        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
<h1>تعديل العمل الفني</h1>

<?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST" enctype="multipart/form-data">
    <label>الفنان:</label>
    <select name="artist_id" required>
        <?php while ($artist = $artistsResult->fetch_assoc()): ?>
            <option value="<?= $artist['artist_id']; ?>" <?= $artist['artist_id'] == $artwork['artist_id'] ? 'selected' : '' ?>>
                <?= $artist['name']; ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>عنوان العمل:</label>
    <input type="text" name="title" value="<?= htmlspecialchars($artwork['title']) ?>" required>

    <label>السنة:</label>
    <input type="number" name="year" value="<?= $artwork['year'] ?>" required>

    <label>الصورة الحالية:</label><br>
    <img src="<?= $artwork['image_url'] ?>" alt="صورة العمل" style="max-width:100px;"><br><br>

    <label>تغيير الصورة (اختياري):</label>
    <input type="file" name="image_file" accept="image/*">

    <input type="submit" value="حفظ التعديلات">
</form>
</body>
</html>