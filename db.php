<?php
// إعدادات الاتصال بقاعدة البيانات
$servername = "localhost"; // قد يختلف في خدمة الاستضافة المجانية
$username = "root";       // يرجى تغيير هذا في بيئة الإنتاج
$password = "";           // يرجى تغيير هذا في بيئة الإنتاج
$dbname = "city_events";

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// تعيين ترميز الأحرف (Encoding) لدعم اللغة العربية
$conn->set_charset("utf8mb4");

// يمكن تضمين هذا الملف في كل صفحة تحتاج إلى الاتصال بقاعدة البيانات.
