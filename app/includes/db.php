<?php
// includes/db.php: เชื่อมต่อฐานข้อมูล baandoi_db ด้วย PDO
$dsn  = "mysql:host=localhost;dbname=baandoi_db;charset=utf8mb4";
$user = "root"; // ค่าเริ่มต้นของ XAMPP
$pass = "";     // ค่าเริ่มต้นของ XAMPP

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // เกิดข้อผิดพลาดให้โยน Exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // ผลลัพธ์เป็นอาร์เรย์แบบเชื่อมโยง
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage()); // บันทึกรายละเอียดไว้ใน log ของเซิร์ฟเวอร์
    exit("ขออภัย ระบบไม่สามารถเชื่อมต่อฐานข้อมูลได้ในขณะนี้");
}