<?php
$servername = "localhost";
$username = "root";  // غيّر حسب إعدادك
$password = "";      // غيّر حسب إعدادك
$dbname = "artdatabase";  // اسم قاعدة البيانات

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// استلام البيانات من النموذج
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['artist_id'];
    $name = $_POST['name'];
    $category = $_POST['category'];
    $biography = $_POST['biography'];

    // إذا تم تحميل صورة جديدة
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image = 'images/' . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    } else {
        $image = null;  // إذا لم يتم تحميل صورة جديدة، نترك القيمة كما هي
    }

    // تحديث البيانات في قاعدة البيانات
    if ($image) {
        $sql = "UPDATE artists SET name = ?, category = ?, biography = ?, image_url = ? WHERE artist_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $name, $category, $biography, $image, $id);
    } else {
        $sql = "UPDATE artists SET name = ?, category = ?, biography = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $name, $category, $biography, $id);
    }

    if ($stmt->execute()) {
        echo "تم التحديث بنجاح!";
    } else {
        echo "حدث خطأ أثناء التحديث: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
