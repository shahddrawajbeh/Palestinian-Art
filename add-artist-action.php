<?php
// داخل add-artist-action.php
session_start(); // تأكد من بدء الجلسة في البداية

// تنفيذ عملية إضافة الفنان في قاعدة البيانات كما فعلت سابقًا
if (isset($_POST['artist-name'], $_POST['artist-category'], $_POST['artist-bio'], $_FILES['artist-image'])) {
    $name = $_POST['artist-name'];
    $category = $_POST['artist-category'];
    $biography = $_POST['artist-bio'];

    if ($_FILES['artist-image']['error'] === 0) {
        $imageName = $_FILES['artist-image']['name'];
        $tmpName = $_FILES['artist-image']['tmp_name'];
        $targetPath = 'images/' . basename($imageName);
        move_uploaded_file($tmpName, $targetPath);
    } else {
        die("خطأ في تحميل الصورة.");
    }

    // إضافة الفنان إلى قاعدة البيانات
    $conn = new mysqli("localhost", "root", "", "artdatabase");

    if ($conn->connect_error) {
        die("فشل الاتصال: " . $conn->connect_error);
    }

    $sql = "INSERT INTO artists (name, category, biography, image_url) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $name, $category, $biography, $targetPath);

    if ($stmt->execute()) {
        $_SESSION['message'] = "تم إضافة الفنان بنجاح!";
        $_SESSION['message_type'] = "success";
    } else {
        $_SESSION['message'] = "حدث خطأ أثناء إضافة الفنان: " . $stmt->error;
        $_SESSION['message_type'] = "error";
    }

    $stmt->close();
    $conn->close();
} else {
    $_SESSION['message'] = "يرجى تعبئة جميع الحقول.";
    $_SESSION['message_type'] = "error";
}

header("Location: manageartist.html"); // إعادة توجيه المستخدم إلى الصفحة الرئيسية بعد العملية
exit;


