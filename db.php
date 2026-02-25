<?php
$host = "localhost";   // المضيف      // بورت MySQL الافتراضي
$user = "root";        // اسم المستخدم
$pass = "";            // كلمة المرور
$dbname = "medical_store"; // اسم قاعدة البيانات

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// دوال مساعدة للـ Sessions:
if (session_status() === PHP_SESSION_NONE) { session_start(); }

function require_login() {
    if (empty($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

function require_admin() {
    require_login();
    if (($_SESSION['role'] ?? 'user') !== 'admin') {
        header("Location: index.php");
        exit;
    }
}
