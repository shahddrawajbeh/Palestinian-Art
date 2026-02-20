<?php
$host = 'localhost';
$db   = 'artdatabase';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // حذف الصورة من المجلد
    $getImg = "SELECT image_url FROM artworks WHERE artwork_id = $id";
    $imgRes = $conn->query($getImg);
    if ($imgRes && $imgRes->num_rows > 0) {
        $imgRow = $imgRes->fetch_assoc();
        if (file_exists($imgRow['image_url'])) {
            unlink($imgRow['image_url']);
        }
    }

    // حذف اللوحة من قاعدة البيانات
    $conn->query("DELETE FROM artworks WHERE artwork_id = $id");
}

header("Location: search_artworks.php");
exit;
