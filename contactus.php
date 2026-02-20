<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تواصل معنا</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #37000d, #E6D6B8); /* خمري داكن يتدرج لبيج فاتح */
            font-family: 'Rakkas', cursive;
            color: #3B1F1F; /* لون نص خمري داكن */
            margin: 0;
            padding: 0;
        }

        .contact-container {
            max-width: 600px;
            margin: 100px auto;
            background-color: rgba(231, 228, 216, 0.85); /* بيج شفاف */
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(92, 46, 46, 0.4); /* ظل خمري */
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 32px;
            color: #5C2E2E; /* خمري */
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-size: 18px;
            color: #5C2E2E;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            border: 1.5px solid #5C2E2E;
            border-radius: 8px;
            margin-bottom: 20px;
            background-color: #F5EFE6; /* بيج فاتح */
            color: #3B1F1F;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #9B6B6B; /* خمري فاتح */
            background-color: #FFF9F4;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #5C2E2E;
            border: none;
            border-radius: 8px;
            color: #E6D6B8;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s;
            font-weight: bold;
        }

        button:hover {
            background-color: #9B6B6B;
        }

        .success-message {
            text-align: center;
            font-size: 20px;
            color: #5C2E2E;
            margin-top: 20px;
        }

        .home-button {
            position: fixed;
            top: 20px;
            left: 20px;
            background-color: #5C2E2E;
            color: #E6D6B8;
            padding: 10px 18px;
            border-radius: 25px;
            font-weight: bold;
            text-decoration: none;
            font-family: 'Rakkas', cursive;
            box-shadow: 0 2px 8px rgba(92, 46, 46, 0.3);
            transition: background-color 0.3s ease;
            z-index: 1000;
        }

        .home-button:hover {
            background-color: #9B6B6B;
            color: #FFF9F4;
        }
    </style>
</head>
<body>
<a href="test.php" class="home-button">الصفحة الرئيسية</a>

<div class="contact-container">
    <h1>تواصل معنا</h1>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name    = htmlspecialchars($_POST["name"]);
        $email   = htmlspecialchars($_POST["email"]);
        $message = htmlspecialchars($_POST["message"]);

        // الاتصال بقاعدة البيانات
        $conn = new mysqli("localhost", "root", "", "artdatabase");
        if ($conn->connect_error) {
            die("فشل الاتصال: " . $conn->connect_error);
        }

        // إدخال البيانات
        $stmt = $conn->prepare("INSERT INTO contact_messages (full_name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);
        $stmt->execute();
        $stmt->close();
        $conn->close();

        echo "<div class='success-message'>شكرًا لك، <strong>$name</strong>. تم استلام رسالتك بنجاح!</div>";

    } else {
        // عرض النموذج لو لم يتم إرسال بيانات
        ?>

        <form action="" method="POST">
            <label for="name">الاسم:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">البريد الإلكتروني:</label>
            <input type="email" id="email" name="email" required>

            <label for="message">الرسالة:</label>
            <textarea id="message" name="message" rows="5" required></textarea>

            <button type="submit">إرسال</button>
        </form>

        <?php
    }
    ?>

</div>

</body>
</html>
