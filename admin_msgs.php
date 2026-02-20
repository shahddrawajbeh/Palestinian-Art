<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <title>رسائل التواصل - لوحة الإدارة</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet" />
    <style>
        body {
            background: linear-gradient(135deg, #37000d, #37000d);
            font-family: 'Rakkas', cursive;
            color: #3B1F1F;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #E7E4D8;
        }
        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: rgba(231, 228, 216, 0.85);
            box-shadow: 0 0 15px rgba(92, 46, 46, 0.4);
            border-radius: 10px;
            overflow: hidden;
        }
        th, td {
            padding: 15px 20px;
            border-bottom: 1px solid #9B6B6B;
            text-align: right;
        }
        th {
            background-color: #37000d;
            color: #E6D6B8;
            font-size: 18px;
        }
        tr:hover {
            background-color: #9B6B6B;
            color: #FFF9F4;
        }
        .no-messages {
            text-align: center;
            margin-top: 40px;
            font-size: 22px;
            color: #5C2E2E;
        }
        .back-button {
            display: inline-block;
            margin: 0 auto 30px auto;
            background-color:#37000d;
            color: #E7E4D8;
            padding: 10px 18px;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            font-family: 'Rakkas', cursive;
            box-shadow: 0 2px 8px rgba(92, 46, 46, 0.3);
            transition: background-color 0.3s ease;
        }
        .back-button:hover {
            background-color: #9B6B6B;
            color: #FFF9F4;
        }
    </style>
</head>
<body>

<h1>رسائل التواصل</h1>
<a href="admins.html" class="back-button">العودة للصفحة الرئيسية</a>

<?php
// إعداد الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "artdatabase");
if ($conn->connect_error) {
    die("<p class='no-messages'>فشل الاتصال بقاعدة البيانات: " . $conn->connect_error . "</p>");
}

// جلب الرسائل من الجدول
$sql = "SELECT full_name, email, message, created_at FROM contact_messages ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo "<table>";
    echo "<tr><th>الاسم الكامل</th><th>البريد الإلكتروني</th><th>الرسالة</th><th>تاريخ الإرسال</th></tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . htmlspecialchars($row['full_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['email']) . "</td>";
        echo "<td>" . nl2br(htmlspecialchars($row['message'])) . "</td>";
        echo "<td>" . htmlspecialchars($row['created_at']) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<p class='no-messages'>لا توجد رسائل حالياً.</p>";
}

$conn->close();
?>

</body>
</html>
