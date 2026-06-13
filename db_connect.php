<?php
// إعدادات الاتصال بقاعدة بيانات MySQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "car_showroom_db";

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// ضبط الترميز للغة العربية
$conn->set_charset("utf8mb4");
?>