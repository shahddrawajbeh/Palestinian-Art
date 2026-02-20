<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    echo "unauthorized";
    exit;
}

$pdo = new PDO("mysql:host=localhost;dbname=artdatabase;charset=utf8", "root", "");

if (isset($_POST['artwork_id'])) {
    $user_id = $_SESSION['user_id'];
    $artwork_id = $_POST['artwork_id'];

    // تحقق إن كان العمل مضاف للمفضلة
    $stmt = $pdo->prepare("SELECT * FROM favorites WHERE user_id = :user_id AND artwork_id = :artwork_id");
    $stmt->execute([':user_id' => $user_id, ':artwork_id' => $artwork_id]);

    if ($stmt->rowCount() > 0) {
        // إزالة من المفضلة
        $stmt = $pdo->prepare("DELETE FROM favorites WHERE user_id = :user_id AND artwork_id = :artwork_id");
        $stmt->execute([':user_id' => $user_id, ':artwork_id' => $artwork_id]);
        echo "removed";
    } else {
        // إضافة للمفضلة
        $stmt = $pdo->prepare("INSERT INTO favorites (user_id, artwork_id) VALUES (:user_id, :artwork_id)");
        $stmt->execute([':user_id' => $user_id, ':artwork_id' => $artwork_id]);
        echo "added";
    }
}
?>
