<?php
// إعداد الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "artdatabase";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// زيارات اليوم
$sql_today = "SELECT COUNT(*) AS visits_today FROM site_visits WHERE DATE(visit_date) = CURDATE()";
$result_today = $conn->query($sql_today);
$visits_today = ($result_today && $result_today->num_rows > 0) ? $result_today->fetch_assoc()['visits_today'] : 0;

// زيارات هذا الأسبوع
$sql_week = "SELECT COUNT(*) AS visits_week FROM site_visits 
             WHERE YEARWEEK(visit_date, 1) = YEARWEEK(CURDATE(), 1)";
$result_week = $conn->query($sql_week);
$visits_week = ($result_week && $result_week->num_rows > 0) ? $result_week->fetch_assoc()['visits_week'] : 0;

// الزيارات الكلية
$sql_total = "SELECT COUNT(*) AS total_visits FROM site_visits";
$result_total = $conn->query($sql_total);
$total_visits = ($result_total && $result_total->num_rows > 0) ? $result_total->fetch_assoc()['total_visits'] : 0;

$conn->close();
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>لوحة إحصائيات الزوار</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Rakkas', sans-serif;
            background: linear-gradient(to right, #E7E4D8, #E7E4D8);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            direction: rtl;
        }

        .dashboard-container {
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            max-width: 800px;
            width: 90%;
            text-align: center;
        }

        .dashboard-container h1 {
            margin-bottom: 30px;
            color: #2c3e50;
            font-size: 20px;
        }

        .stats-grid {
            display: flex;
            justify-content: space-around;
            gap: 20px;
            flex-wrap: wrap;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(59, 20, 28, 0.7), #fae3d9);
            padding: 30px;
            border-radius: 15px;
            flex: 1 1 200px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:nth-child(2) {
            background: linear-gradient(135deg, #d8a7a1, rgba(59, 20, 28, 0.7));
        }

        .stat-card:nth-child(3) {
            background: linear-gradient(135deg, rgb(216, 167, 161), rgba(59, 20, 28, 0.7));
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .stat-title {
            font-size: 22px;
            margin-bottom: 10px;
            color: #34495e;
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
            color: #2c3e50;
        }
        .home-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background-color: #37000d;
            color: beige;
            padding: 10px 18px;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            font-family: 'Rakkas', cursive;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            transition: background-color 0.3s ease;
            z-index: 1000;
        }
        .home-button:hover {
            background-color: #bfb5b2;
            color: beige;
        }
    </style>
</head>
<body>
<a href="admins.html" class="home-button">الصفحة الرئيسية</a>

<div class="dashboard-container">
    <h1>📊 لوحة إحصائيات الزوار</h1>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-title">اليوم</div>
            <div class="stat-number"><?php echo $visits_today; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-title">هذا الأسبوع</div>
            <div class="stat-number"><?php echo $visits_week; ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-title">الإجمالي</div>
            <div class="stat-number"><?php echo $total_visits; ?></div>
        </div>
    </div>
</div>

</body>
</html>
