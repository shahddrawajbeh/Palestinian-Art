<?php
// إعدادات الاتصال بقاعدة البيانات
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "artdatabase";

// الاتصال بقاعدة البيانات
$conn = new mysqli($servername, $username, $password, $dbname);

// تحقق إذا كان الاتصال ناجحًا
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// تسجيل زيارة جديدة عند تحميل الصفحة
$sql_insert = "INSERT INTO site_visits () VALUES ()";  // إدخال سجل جديد
if ($conn->query($sql_insert) === TRUE) {
// تم تسجيل الزيارة بنجاح
} else {
    echo "حدث خطأ أثناء تسجيل الزيارة: " . $conn->error;
}

// إغلاق الاتصال بقاعدة البيانات
$conn->close();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>أرشيف الفن الفلسطيني</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Maven+Pro&display=swap" rel="stylesheet" />
    <!-- AOS Library CSS -->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Rakkas&display=swap" rel="stylesheet">

    <style>
        @font-face {
            font-family: 'Rakkas';
            src: url('fonts/Rakkas-Regular.ttf') format('truetype');
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Maven Pro", sans-serif;
            color: #E7E4D8;
        }

        body {
            overflow-x: hidden;
            background-color: #37000d;
        }

        /*bbb*/














        .image-marquee {
            width: 100%;
            overflow: hidden;
            background: linear-gradient(to right, #37000d, #37000d);
            padding: 20px 0;
            border-top: 4px solid #37000d;
            border-bottom: 4px solid #37000d;
            position: relative;
        }

        .image-track {
            display: flex;
            width: max-content;
            animation: scrollLeft 15s linear infinite;
        }

        .image-track img {
            height: 300px;
            margin: 0 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
            transition: transform 0.4s ease;
        }

        .image-track img:hover {
            transform: scale(1.12) rotate(2deg);
        }

        @keyframes scrollLeft {
            0% {
                transform: translateX(0%);
            }
            100% {
                transform: translateX(-15%);
            }
        }


        .hero {
            height: 100vh;
            position: relative;
            display: flex;
            justify-content: flex-end;   /* align horizontally to the right */
            align-items: flex-end;       /* align vertically to the bottom */
            padding: 0 40px;

            background-size: cover;
            background-position: center;
            color: white;
        }

        .hero-text-box {
            position: absolute;
            z-index: 3;
            max-width: 600px;
            text-align: right;

            bottom: 80px; /* Raise it from the very bottom */
            right: 0px;  /* Align to the right */
            padding: 80px;
            border-radius: 10px;
            color: #E7E4D8;
            font-family: 'Rakkas', cursive;
        }

        .hero::before {
            content: "";
            background: url('images/nuha.jpeg') no-repeat center center / cover;
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 1;
            animation: zoomPan 30s ease-in-out infinite alternate;
            filter: blur(1px);
            opacity: 0.9;
        }

        .hero::after {
            content: '';
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: 2;
            pointer-events: none;
            background: linear-gradient(to right,
            rgba(59, 20, 28, 0.9) 0%,
            rgba(59, 20, 28, 0.2) 20%,
            rgba(59, 20, 28, 0) 50%,
            rgba(59, 20, 28, 0.2) 80%,
            rgba(59, 20, 28, 0.9) 100%);
        }

        .site-title {
            position: fixed;
            top: 25px;
            right: 30px;
            font-size: 40px;
            font-family: 'Rakkas', cursive;
            z-index: 1001;
        }

        .hamburger {
            position: fixed;
            top: 25px;
            left: 30px;
            font-size: 28px;
            color: #E7E4D8;
            cursor: pointer;
            background: transparent;
            border: none;
            z-index: 1002;
        }

        .menu {
            position: fixed;
            top: 70px;
            left: 30px;
            background-color: #37000d;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            display: none;
            flex-direction: column;
            gap: 10px;
            z-index: 1001;
            font-family: 'Rakkas', sans-serif;

        }

        .menu a {
            color: #E7E4D8;
            text-decoration: none;
            font-size: 18px;
            padding: 8px 12px;
            border-radius: 5px;
            font-family: 'Rakkas', sans-serif;

        }

        .menu a:hover {
            background: #bfb5b2;
            color: #37000d;
            font-family: 'Rakkas', sans-serif;

        }

        .menu.show {
            display: flex;
        }
        @keyframes zoomPan {
            0% {
                transform: scale(1) translate(0, 0);
            }
            100% {
                transform: scale(1.05) translate(2%, 2%);
            }
        }

        .rotating-carousel-section {
            padding: 100px 20px;
            background-color: rgb(55, 0, 13);
            text-align: center;
            min-height: 100vh;
        }

        .rotating-carousel-section h2 {
            font-family: 'Rakkas', cursive;
            font-size: 30px;
            margin-bottom: 40px;
        }

        .carousel-container {
            position: relative;
            width: 100%;
            height: 600px;
            overflow: hidden;
        }

        .carousel-track {
            display: flex;
            transition: transform 0.5s ease-in-out;
        }

        .carousel-container {
            position: relative;
            width: 100%;
            height: 600px; /* ممكن تزودها مثلاً 800px */
            overflow: hidden;
        }

        .carousel-item {
            min-width: 300px; /* زدها مثلاً 600px */
            height: 500px;     /* زدها مثلاً 700px */
            margin: 0 10px;
            background-size: cover;
            background-position: center;
            border-radius: 10px;
            position: relative;
            flex-shrink: 0;
        }

        .carousel-content {
            position: absolute;
            bottom: 20px;
            left: 20px;
            color: #E7E4D8;
            background-color: rgb(55, 0, 13);
            padding: 10px;
            border-radius: 5px;
        }

        .carousel-nav {
            position: absolute;
            bottom: 20px;
            right: 20px;
        }

        .carousel-nav button {
            background-color: #37000d;
            color: #3B141C;
            border: none;
            padding: 10px;
            margin: 0 5px;
            border-radius: 5px;
            cursor: pointer;
        }

        .about-us {
            background-color: rgb(55, 0, 13);
            text-align: center;
            padding: 60px 20px;
        }

        .about-us h2 {
            font-family: 'Rakkas', cursive;
            font-size: 28px;
            margin-bottom: 15px;
        }

        .about-us p {
            font-size: 16px;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .contact-info {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .footer {
            background-color: #37000d;
            padding: 20px;
            text-align: center;
            color: #aaa;
            font-size: 14px;
            width: 100%;
        }
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            right: 0;
            left: 0;
            top: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.7);
        }

        .modal-content {
            background-color: #f6f4f0;
            color: #37000d;
            margin: 15% auto;
            padding: 30px;
            border-radius: 10px;
            width: 80%;
            max-width: 400px;
            text-align: center;
            font-family: 'Rakkas', cursive;
        }

        .modal-content h2 {
            margin-bottom: 15px;
            font-size: 28px;
        }

        .modal-content .modal-btn {
            display: block;
            margin: 10px auto;
            padding: 10px 20px;
            background-color: #37000d;
            color: #E7E4D8;
            text-decoration: none;
            border-radius: 8px;
            font-size: 18px;
        }

        .modal-content .modal-btn:hover {
            background-color: #5e2b3b;
        }

        .close {
            position: absolute;
            top: 15px;
            left: 20px;
            font-size: 30px;
            color: #37000d;
            cursor: pointer;
        }
        .cta-button {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            border: 2px solid #E7E4D8; /* or #3B141C for burgundy outline */

            color: #E7E4D8;  /* text color */
            text-decoration: none;
            border-radius: 25px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .cta-button:hover {

            color: #3B141C;
        }

        .footer .social-icons a {
            color: #E7E4D8;
            margin: 0 10px;
            transition: all 0.3s ease;
            background-color: #333;
            padding: 10px;
            border-radius: 50%; /* يجعلها دائرية */
            display: inline-block;
            width: 40px;
            height: 40px;
            text-align: center;
            line-height: 20px;
        }

        .footer .social-icons a:hover {
            background-color: #555;
            color: #fff;
            transform: scale(1.1); /* تكبير بسيط عند التمرير */
        }
        /* Modal overlay */
        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
        }

        /* Modal box */
        .modal-content {
            /*background-color: #37000d;*/
            background:rgba(55,0,13,0.4);
            border:1px solid rgba(55,0,13,0.2);
            margin: 10% auto;
            padding: 30px 20px;
            border-radius: 40px;
            width: 90%;
            max-width: 400px;
            position: relative;
            text-align: center;
        }

        /* ❌ Close button */
        .close {
            position: absolute;
            top: 15px;
            left: 20px; /* استخدم left لأن الصفحة RTL */
            color: #aaa;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close:hover {
            color: #e60000;
        }
        .modal-btn {
            display: block;
            width: 100%;
            padding: 14px 24px;
            margin: 12px 0;
            font-size: 17px;
            font-weight: 600;
            color: #fff;
            background: rgba(255, 255, 255, 0.1); /* خلفية شبه شفافة */
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 40px; /* بيضاوي ناعم */
            backdrop-filter: blur(10px); /* تأثير الزجاج */
            -webkit-backdrop-filter: blur(10px);
            text-align: center;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }

        .modal-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.5);
            transform: scale(1.03);
            box-shadow: 0 6px 25px rgba(0,0,0,0.3);
        }
        /* تصميم زر القائمة المنسدلة */
        .dropdown {
            font-family: 'Rakkas', sans-serif;
            position: relative;
            display: inline-block;
        }

        .dropbtn {
            background-color: #37000d;
            color: #E7E4D8;
            padding: 10px 15px;
            font-size: 18px;
            border: none;
            cursor: pointer;
            font-family: 'Rakkas', sans-serif;

        }

        .dropbtn:hover {
            background-color:#bfb5b2;
        }

        /* القائمة المنسدلة */
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #37000d;
            min-width: 160px;
            z-index: 1;
            font-family: 'Rakkas', sans-serif;

        }

        .dropdown-content a {
            color: #E7E4D8;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover {
            background-color: #bfb5b2;
        }

        /* إظهار القائمة عند تمرير الماوس */
        .dropdown:hover .dropdown-content {
            display: block;
        }




    </style>
</head>
<body>

<div class="site-title">أرشيف الفن الفلسطيني</div>
<div class="hamburger" id="hamburger">&#9776;</div>
<div class="menu" id="menu">
    <a href="test.php">الرئيسية</a>
    <a href="archive.php">الأرشيف الفلسطيني</a>

    <a href="phpart.php" >رواد الفن الفلسطيني</a>
    <a href="showart_types.php">الفنون الشعبية الفلسطينية</a>
<!--    <a href="drawing.html">جرب تكون فنان</a>-->
<!--    <a href="final.php">أرشيفي</a>-->
<!--    <a href="myfavorite.php">مفضلاتي</a>-->

    <a href="contactus.php">تواصل معنا</a>
    <a href="#about">عن الموقع</a>

    <div class="dropdown">
        <button class="dropbtn">حسابي</button>
        <div class="dropdown-content">
            <a href="drawing.html">جرب تكون فنان</a>
            <a href="final.php">أرشيفي</a>
            <a href="myfavorite.php">مفضلاتي</a>
            <a href="myaccount.php">اعدادات حسابي</a>

        </div>
    </div>

</div>
<section class="hero" data-aos="fade-up" data-aos-duration="1500">
    <div class="hero-text-box">
        <h1 data-aos="fade-right" data-aos-delay="300">الفن الفلسطيني، مرآة التاريخ والهوية</h1>
        <p data-aos="fade-left" data-aos-delay="600">
            استكشف أرشيفاً غنياً بالأعمال الفنية التي تروي قصة وطن، وشاهد كيف أصبح الإبداع شكلاً من أشكال المقاومة.
        </p>
<!--        <a href="#" class="cta-button" data-aos="zoom-in" data-aos-delay="900"-->
<!--           onclick="document.getElementById('authModal').style.display='block'">ابدأ رحلتك الفنية</a>-->
    </div>
</section>


<!-- Modal for login/signup -->
<div id="authModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="document.getElementById('authModal').style.display='none'">&times;</span>
        <h2>انضم إلينا</h2>
        <a href="signin.html" class="modal-btn">تسجيل الدخول</a>
    </div>
</div>




<div data-aos="zoom-in" data-aos-delay="200">

    <!-- ✅ شريط الصور المتحرك -->
    <div class="image-marquee">
        <div class="image-track">
            <img src="images/wh2.jpeg" alt="الاعتقال" />
            <img src="images/wh1.jpeg" alt="مشهد العودة" />
            <img src="images/fan1.jpg" alt="المقاومة بالألوان" />
            <!-- تكرار الصور لتأثير التحرك المستمر -->
            <img src="images/f55.jpg" alt="الاعتقال" />
            <img src="images/lolo.jpg" alt="مشهد العودة" />
            <img src="images/332.jpg" alt="المقاومة بالألوان" />

            <img src="images/wh2.jpeg" alt="الاعتقال" />
            <img src="images/wh1.jpeg" alt="مشهد العودة" />
            <img src="images/fan1.jpg" alt="المقاومة بالألوان" />
            <!-- تكرار الصور لتأثير التحرك المستمر -->
            <img src="images/f55.jpg" alt="الاعتقال" />
            <img src="images/lolo.jpg" alt="مشهد العودة" />
            <img src="images/332.jpg" alt="المقاومة بالألوان" />
            <img src="images/wh2.jpeg" alt="الاعتقال" />
            <img src="images/wh1.jpeg" alt="مشهد العودة" />
            <img src="images/fan1.jpg" alt="المقاومة بالألوان" />
            <!-- تكرار الصور لتأثير التحرك المستمر -->
            <img src="images/f55.jpg" alt="الاعتقال" />
            <img src="images/lolo.jpg" alt="مشهد العودة" />
            <img src="images/332.jpg" alt="المقاومة بالألوان" />
        </div>
    </div>

</div>


<section class="about-us" id="about">
    <h2>مين احنا ؟</h2>
    <p>أرشيف الفن الفلسطيني هو مبادرة ثقافية تهدف إلى تخليد الهوية الفلسطينية عبر توثيق وعرض الفنون البصرية والإبداعية التي تجسد التاريخ، والمقاومة، والحياة اليومية للشعب الفلسطيني. نسعى من خلال هذا الأرشيف الرقمي إلى حماية الذاكرة الجماعية، وتعزيز الوعي العالمي بالقضية الفلسطينية، ومواجهة محاولات الطمس والتطهير العرقي التي تستهدف وجودنا. هذا الأرشيف هو شكل من أشكال الصمود الثقافي، ورسالة مستمرة بأن الفن هو شاهد حي على معاناة شعب وإصراره على البقاء</p>

</section>

<footer class="footer">
    <div class="social-icons">
        <a href="https://www.facebook.com" target="_blank" aria-label="Facebook">
            <i class="fab fa-facebook fa-lg"></i>
        </a>
        <a href="https://www.twitter.com" target="_blank" aria-label="Twitter">
            <i class="fab fa-twitter fa-lg"></i>
        </a>
        <a href="https://www.instagram.com" target="_blank" aria-label="Instagram">
            <i class="fab fa-instagram fa-lg"></i>
        </a>
        <a href="mailto:info@palestineart.com" aria-label="Email">
            <i class="fas fa-envelope fa-lg"></i>
        </a>
    </div>
    <p>© 2025 أرشيف الفن الفلسطيني - جميع الحقوق محفوظة</p>
</footer>


<script>
    document.getElementById("hamburger").addEventListener("click", function () {
        document.getElementById("menu").classList.toggle("show");
    });

    const next = document.querySelector('.next');
    const prev = document.querySelector('.prev');
    const track = document.getElementById('carouselTrack');

    next.addEventListener('click', () => {
        track.appendChild(track.firstElementChild);
    });

    prev.addEventListener('click', () => {
        track.insertBefore(track.lastElementChild, track.firstElementChild);
    });
</script>
<!-- AOS Library JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000, // مدة الحركة بالمللي ثانية
        //once: true      // الحركة تظهر مرة واحدة فقط
    });
</script>
<script>
    function checkLogin(event, targetUrl) {
        // افترضي إنه عند تسجيل الدخول تحفظي متغير في localStorage
        const isLoggedIn = localStorage.getItem("isLoggedIn");

        if (isLoggedIn === "true") {
            // المستخدم مسجل دخول → نسمح له بالانتقال
            window.location.href = targetUrl;
        } else {
            // المستخدم مش مسجل → نمنعه ونعرض تنبيه
            event.preventDefault();
            alert("يجب تسجيل الدخول للوصول إلى هذا القسم.");
            // أو نعيد توجيهه إلى صفحة login:
            // window.location.href = "login.html";
        }
    }
</script>

</body>
</html>