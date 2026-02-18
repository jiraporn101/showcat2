<?php
$host = "localhost";

if ($_SERVER['HTTP_HOST'] == "localhost") {
    // ===== localhost =====
    $user = "root";
    $pass = "";
    $db   = "db_67";
    $port = 3307;   // ⭐ เพิ่มบรรทัดนี้
} else {
    // ===== hosting =====
    
    $user = "it67040233101";
    $pass = "S9Y0Z6Z2";
    $db   = "it67040233101";
    $port = 3306;   // hosting ปกติ
}

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
