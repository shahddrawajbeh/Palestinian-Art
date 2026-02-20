<?php
// بدء الجلسة
session_start();

// تدمير الجلسة
session_destroy();

// إعادة التوجيه إلى صفحة تسجيل الدخول
header("Location: signup.html");
exit();
?>