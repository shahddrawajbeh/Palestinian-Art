<?php
session_start();
header('Content-Type: application/json');

// تأكد من تسجيل دخول المستخدم
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["message" => "يجب تسجيل الدخول أولاً."]);
    exit;
}

// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "artdatabase");
if ($conn->connect_error) {
    echo json_encode(["message" => "فشل الاتصال بقاعدة البيانات"]);
    exit;
}

// التحقق من وجود بيانات الصورة
if (isset($_POST['imageData'])) {
    $imageData = $_POST['imageData'];
    $userId = $_SESSION['user_id'];

    // استخراج بيانات الصورة من base64
    $image_parts = explode(";base64,", $imageData);
    if (count($image_parts) !== 2) {
        echo json_encode(["message" => "البيانات المرسلة غير صحيحة."]);
        exit;
    }

    $image_base64 = base64_decode($image_parts[1]);
    $fileName = 'drawing_' . time() . '.png';
    $filePath = 'images/' . $fileName;

    // حفظ الملف في مجلد السيرفر
    if (file_put_contents($filePath, $image_base64)) {
        // حفظ المسار في قاعدة البيانات
        $stmt = $conn->prepare("INSERT INTO images (image_url, type, user_id) VALUES (?, 'drawn', ?)");
        $stmt->bind_param("si", $filePath, $userId);

        if ($stmt->execute()) {
            echo json_encode(["message" => "✅ تم حفظ الرسم بنجاح!"]);
        } else {
            echo json_encode(["message" => "❌ فشل في الحفظ بقاعدة البيانات."]);
        }

        $stmt->close();
    } else {
        echo json_encode(["message" => "❌ حدث خطأ أثناء حفظ الصورة على السيرفر."]);
    }
} else {
    echo json_encode(["message" => "لا توجد بيانات مرسلة."]);
}

$conn->close();
?>
