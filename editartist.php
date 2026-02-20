<?php
$servername = "localhost";
$username = "root";  // غيّر حسب إعدادك
$password = "";      // غيّر حسب إعدادك
$dbname = "artdatabase";  // اسم قاعدة البيانات

// الاتصال بقاعدة البيانات
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// إذا تم إرسال معرّف الفنان، قم بجلب بياناته
if (isset($_GET['id'])) {
    $artist_id = $_GET['id'];

    // استعلام لاسترجاع تفاصيل الفنان
    $sql = "SELECT * FROM artists WHERE artist_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $artist_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $artist = $result->fetch_assoc();
    } else {
        echo "الفنان غير موجود.";
        exit;
    }
} else {
    echo "لم يتم تحديد الفنان.";
    exit;
}

?>
<!DOCTYPE html>
<html lang="ar" xmlns="http://www.w3.org/1999/html">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل فنان</title>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">

    <style>
            :root {

            --background-dark: #E7E4D8;
            --text-light: rgba(59, 20, 28, 0.7);
            --text-lighter: #3B141C;
            --spacing-s: 8px;
            --spacing-m: 16px;
            --spacing-l: 24px;
            --spacing-xl: 32px;
            --spacing-xxl: 64px;
            --width-container: 1200px;
            }

            * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            }

            body {
            background: var(--background-dark);
            font-family: 'Rakkas', sans-serif;
    padding: 20px;
    }

    nav {
    width: 100%;
    background-color: #E7E4D8;
    border-radius: 5px;
    box-shadow: 0 4px 8px rgb(245, 245, 220);
    margin-bottom: 30px;
    }

    nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    justify-content: center;
    }

    nav ul li {
    margin: 0 10px;
    }

    nav ul li a {
    text-decoration: none;
    color: var(--text-light);
    font-size: 18px;
    padding: 10px 15px;
    border-radius: 5px;
    transition: background-color 0.3s ease, color 0.3s ease;
    }

    nav ul li a:hover {
    background-color: #3B141C;
    color: #fff;
    }

    h1 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 36px;
    color: var(--text-lighter);
    }

    .card-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: var(--spacing-l);
    max-width: var(--width-container);
    margin: auto;
    }

    .card {
    position: relative;
    list-style: none;
    overflow: hidden;
    border-radius: var(--spacing-l);
    box-shadow: 0 4px 12px rgb(245, 245, 220);
    background: #fff;
    cursor: pointer;
    text-align: right;
    }

    .card:before {
    content: '';
    display: block;
    padding-bottom: 150%;
    }

    .card__background {
    background-size: cover;
    background-position: center;
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    filter: brightness(1.2) saturate(1.2) contrast(1.1);
    transition: transform 0.3s ease, filter 0.3s ease;
    }

    .card:hover .card__background {
    transform: scale(1.05);
    }

    .card__content {
    position: absolute;
    top: 0;
    right: 0;
    padding: var(--spacing-l);
    color: #fff;
    }

    .card__category {
    font-size: 0.9rem;
    color: rgba(255,255,255,0.8);
    margin-bottom: var(--spacing-s);
    }

    .card__heading {
    font-size: 1.6rem;
    text-shadow: 2px 2px 10px rgb(55, 0, 13);
    line-height: 1.4;
    }

    /* Styling for Admin Actions */
    .admin-actions {
    display: flex;
    justify-content: space-between;
    margin-bottom: var(--spacing-xl);
    }

    .admin-actions button {
    padding: 10px 20px;
    font-size: 18px;
    border: none;
    background-color: #3B141C;
    color: white;
    cursor: pointer;
    transition: background-color 0.3s ease;
    border-radius: 5px;
    }

    .admin-actions button:hover {
    background-color: #5B1A2A;
    }

    .admin-form {
    display: flex;
    flex-direction: column;
    gap: var(--spacing-m);
    max-width: 500px;
    margin: auto;
    background-color: white;
    padding: var(--spacing-xl);
    border-radius: 8px;
    box-shadow: 0 4px 8px rgb(245, 245, 220);
    }

    .admin-form input, .admin-form select, .admin-form button {
    padding: 10px;
    font-size: 16px;
    border-radius: 5px;
    border: 1px solid #ccc;
    }

    .admin-form button {
    background-color: #3B141C;
    color: white;
    cursor: pointer;
    transition: background-color 0.3s ease;
    }

    .admin-form button:hover {
    background-color: #5B1A2A;
    }

    /* Responsive Design */
    @media (max-width: 600px) {
    .card-grid {
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    }
    }
            .center-title {
                text-align: center;
                margin-bottom: 30px;
                font-size: 28px;
                color: var(--text-lighter);
            }
</style>
</head>
<body>

<h2 class="center-title">تعديل الفنان: <?php echo $artist['name']; ?></h2>

<form action="update-atrist.php" method="post" enctype="multipart/form-data"  class="admin-form">
    <input type="hidden" name="artist_id" value="<?php echo $artist['artist_id']; ?>">

    <label for="name">الاسم:</label>
    <input type="text" id="name" name="name" value="<?php echo $artist['name']; ?>" required><br>

    <label for="category">الفئة:</label>
    <input type="text" id="category" name="category" value="<?php echo $artist['category']; ?>" required><br>

    <label for="biography">السيرة الذاتية:</label>
    <textarea id="biography" name="biography"><?php echo $artist['biography']; ?></textarea><br>

    <label for="image">صورة الفنان:</label>
    <input type="file" id="image" name="image"><br>

    <input type="submit" value="تحديث">
</form>

</body>
</html>
