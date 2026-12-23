<?php
// includes/functions.php: ฟังก์ชันช่วยจัดการแสดงผล ความปลอดภัย และอัปโหลดไฟล์

/** ป้องกัน XSS เมื่อแสดงผลข้อความใน HTML */
function e(?string $str): string
{
    return htmlspecialchars($str ?? "", ENT_QUOTES, "UTF-8");
}

function redirect(string $url): void
{
    header("Location: $url");
    exit;
}

function formatPrice($price): string
{
    return number_format((float)$price, 2) . " บาท";
}

function bookingCode($id): string
{
    return "BK" . str_pad((string)$id, 5, "0", STR_PAD_LEFT);
}

function thaiDate(string $date): string
{
    $months = ["", "ม.ค.", "ก.พ.", "มี.ค.", "เม.ย.", "พ.ค.", "มิ.ย.", "ก.ค.", "ส.ค.", "ก.ย.", "ต.ค.", "พ.ย.", "ธ.ค."];
    $ts = strtotime($date);
    return date("j", $ts) . " " . $months[(int)date("n", $ts)] . " " . (date("Y", $ts) + 543);
}

function statusBadge(string $status): string
{
    return e($status);
}

/** อัปโหลดรูปภาพไปยังโฟลเดอร์ images คืนชื่อไฟล์ใหม่ หรือโยน Exception พร้อมข้อความเมื่อไม่ผ่าน */
function uploadImage(array $f): string
{
    $allowed = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp"];

    if ($f["error"] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("อัปโหลดไฟล์ไม่สำเร็จ");
    }
    if ($f["size"] > 2 * 1024 * 1024) {
        throw new RuntimeException("รูปภาพต้องมีขนาดไม่เกิน 2 MB");
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f["tmp_name"]);
    if (!isset($allowed[$mime])) {
        throw new RuntimeException("อนุญาตเฉพาะไฟล์ JPG, PNG หรือ WebP");
    }

    $dir = __DIR__ . "/../../images/";
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $name = "menu_" . date("Ymd_His") . "_" . bin2hex(random_bytes(3)) . "." . $allowed[$mime];
    move_uploaded_file($f["tmp_name"], $dir . $name);
    return $name;
}