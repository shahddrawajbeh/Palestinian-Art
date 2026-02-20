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

// تحقق مما إذا كان يوجد بالفعل مستخدم role='admin'
$check = $conn->query("SELECT id FROM users WHERE role = 'admin'");
if ($check->num_rows > 0) {
    die("⚠️ الأدمن مسجل مسبقاً.");
}

// بيانات الأدمن التي تريد إضافتها بشكل مباشر
$full_name = "Admin User";
$email = "admin@example.com";
$password_raw = "admin123";

// تشفير كلمة المرور
$hashed_password = password_hash($password_raw, PASSWORD_DEFAULT);

// إدخال الأدمن
$stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'admin')");
$stmt->bind_param("sss", $full_name, $email, $hashed_password);

if ($stmt->execute()) {
    echo "✅ تم إنشاء الأدمن بنجاح!<br>";
    echo "<a href='login.php'>الذهاب لتسجيل الدخول</a>";
} else {
    echo "حدث خطأ: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
