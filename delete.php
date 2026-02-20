<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "artdatabase";

// الاتصال بقاعدة البيانات
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// التحقق من وجود ID في الرابط
if (isset($_GET['id'])) {
    $artist_id = $_GET['id'];

    // حذف الفنان من الجدول
    $sql = "DELETE FROM artists WHERE artist_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $artist_id);
    $stmt->execute();

    // التحقق من نجاح العملية
    if ($stmt->affected_rows > 0) {
        // إعادة التوجيه إلى صفحة البحث بعد الحذف
        header("Location: search-artists.php?deleted=1");
        exit();
    } else {
        echo "حدث خطأ أثناء الحذف أو لم يتم العثور على الفنان.";
    }

    $stmt->close();
} else {
    echo "رقم الفنان غير موجود.";
}

$conn->close();
?>
