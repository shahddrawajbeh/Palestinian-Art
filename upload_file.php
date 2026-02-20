<?php
session_start();
header('Content-Type: text/html; charset=utf-8');

// تحقق من تسجيل الدخول
if (!isset($_SESSION['user_id'])) {
    echo "❌ يجب تسجيل الدخول أولاً.";
    exit;
}

// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "artdatabase");
if ($conn->connect_error) {
    echo "❌ فشل الاتصال بقاعدة البيانات.";
    exit;
}

if (isset($_FILES['imageFile'])) {
    $userId = $_SESSION['user_id'];
    $file = $_FILES['imageFile'];
    $uploadDir = 'uploads/';

    // اسم الملف الجديد
    $fileName = 'upload_' . time() . '_' . basename($file['name']);
    $filePath = $uploadDir . $fileName;

    // نقل الملف للمجلد
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        // حفظ المسار في قاعدة البيانات
        $stmt = $conn->prepare("INSERT INTO images (image_url, type, user_id) VALUES (?, 'uploaded', ?)");
        $stmt->bind_param("si", $filePath, $userId);

        if ($stmt->execute()) {
            echo "✔️ تم رفع الصورة بنجاح!";
        } else {
            echo "❌ فشل في إدخال البيانات بقاعدة البيانات.";
        }

        $stmt->close();
    } else {
        echo "❌ فشل في رفع الصورة.";
    }
}

$conn->close();
?>
