<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "artdatabase";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

$full_name = $_POST['full_name'];
$email = $_POST['email'];
$password_raw = $_POST['password'];

if (empty($full_name) || empty($email) || empty($password_raw)) {
    die("يرجى ملء جميع الحقول.");
}

// التحقق من عدم تكرار الإيميل
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    die("البريد الإلكتروني مستخدم مسبقًا.");
}
$check->close();

$password_hashed = password_hash($password_raw, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $full_name, $email, $password_hashed);

if ($stmt->execute()) {
    // تم التسجيل بنجاح، عرض الكارت
    echo '
        <!DOCTYPE html>
        <html lang="ar" dir="rtl">
        <head>
            <meta charset="UTF-8" />
            <meta http-equiv="X-UA-Compatible" content="IE=edge" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <title>تم التسجيل بنجاح</title>
            <style>
                body {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    height: 100vh;
                    background-color: #f0faff;
                    font-family: Arial, sans-serif;
                }
                .card {
                    background-color: #fff;
                    padding: 20px;
                    border-radius: 12px;
                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                    width: 300px;
                    text-align: center;
                }
                .card h1 {
                    color: #d8a7a1;
                    font-size: 24px;
                    margin-bottom: 15px;
                }
                .card p {
                    font-size: 18px;
                    color: #555;
                    margin-bottom: 20px;
                }
                .card a {
                    text-decoration: none;
                    background-color: #d8a7a1;
                    color: #fff;
                    padding: 10px 20px;
                    border-radius: 8px;
                    font-size: 16px;
                    transition: background-color 0.3s ease;
                }
                .card a:hover {
                    background-color: #d8a7a1;
                }
            </style>
        </head>
        <body>
            <div class="card">
                <h1>تم التسجيل بنجاح!</h1>
                <p>لقد تم إنشاء حسابك بنجاح. الآن يمكنك تسجيل الدخول.</p>
                <a href="signup.html">تسجيل الدخول</a>
            </div>
        </body>
        </html>
    ';
} else {
    echo "خطأ: " . $stmt->error;
}

$conn->close();
?>
