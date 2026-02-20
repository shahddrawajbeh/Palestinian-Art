<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "artdatabase";

$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// جلب أول 5 لوحات فنية من جدول artworks
$sql = "SELECT image_url, title FROM artworks LIMIT 5";

$result = $conn->query($sql);

$slides = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $slides[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($slides);
$conn->close();
?>
