<?php
// بدء الجلسة
session_start();

// التحقق إذا كان المستخدم قد سجل دخوله
if (!isset($_SESSION['user_id'])) {
    // إذا لم يكن قد سجل الدخول، إعادة توجيه إلى صفحة تسجيل الدخول
    header("Location: signin.html");
    exit();
}

// التحقق إذا كانت البيانات قد تم إرسالها
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // تفاصيل الاتصال بقاعدة البيانات
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "artdatabase";

    // إنشاء الاتصال
    $conn = new mysqli($servername, $username, $password, $dbname);

    // التحقق من الاتصال
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // أخذ البيانات من النموذج
    $user_id = $_SESSION['user_id'];
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password']; // يمكنك تشفير كلمة السر هنا إذا أردت

    // تحديث البيانات في قاعدة البيانات
    $sql = "UPDATE users SET full_name = ?, email = ?, password = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $full_name, $email, $password,  $user_id);


        echo "<p style='color: green;'>✅ تم تحديث البيانات بنجاح!</p>";



    // إغلاق الاتصال
    $stmt->close();
    $conn->close();
}
?>
