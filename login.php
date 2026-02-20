<?php
session_start();  // بدء الجلسة

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "artdatabase";

// الاتصال بقاعدة البيانات
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password_raw = $_POST['password'];

    if (empty($email) || empty($password_raw)) {
        die("يرجى ملء جميع الحقول.");
    }

    // التحقق من وجود البريد الإلكتروني في قاعدة البيانات
    $sql = "SELECT id, full_name, password, role FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $full_name, $password_hashed, $role);
        $stmt->fetch();

        // التحقق من صحة كلمة المرور باستخدام password_verify
        if (password_verify($password_raw, $password_hashed)) {
            // تسجيل الدخول ناجح
            $_SESSION['user_id'] = $id;
            $_SESSION['full_name'] = $full_name;
            $_SESSION['email'] = $email;
            $_SESSION['role'] = $role; // تخزين الدور في الجلسة

            // توجيه المستخدم بناءً على الدور
            if ($role == 'admin') {
                // إذا كان الدور "admin"، توجيه إلى لوحة تحكم الأدمن
                header("Location: admins.html"); // قم بتغيير هذا إلى الصفحة المطلوبة
            } else {
                // إذا كان الدور ليس "admin"، توجيه إلى صفحة المستخدم العادي
                header("Location: test.php"); // قم بتغيير هذا إلى الصفحة المطلوبة
            }

            exit();
        } else {
            die("كلمة المرور غير صحيحة.");
        }
    } else {
        die("البريد الإلكتروني غير مسجل.");
    }

    $stmt->close();
}

$conn->close();
?>
