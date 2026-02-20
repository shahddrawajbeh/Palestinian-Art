<?php
$pdo = new PDO("mysql:host=localhost;dbname=artdatabase", "root", "");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM folk_arts WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: manageartss.php");
exit;
?>