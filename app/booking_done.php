<?php
require __DIR__ . "/includes/db.php";
require __DIR__ . "/includes/data.php";
require __DIR__ . "/includes/functions.php";

$b = getBooking($pdo, (int) ($_GET["id"] ?? 0));
if (!$b) {
    http_response_code(404);
    exit("ไม่พบข้อมูลการจอง");
}

$pageTitle = "จองสำเร็จ ร้านกาแฟบ้านดอย";
require __DIR__ . "/includes/header.php";
?>
<div class="alert alert-success">บันทึกการจองเรียบร้อย ทางร้านจะติดต่อยืนยันทางโทรศัพท์</div>
<table>
    <tr><th colspan="2">การจองรหัส <?= bookingCode($b["booking_id"]) ?></th></tr>
    <tr><td>ชื่อ</td><td><?= e($b["fullname"]) ?></td></tr>
    <tr><td>วันเวลา</td><td><?= thaiDate($b["booking_date"]) ?> เวลา <?= e(substr($b["booking_time"], 0, 5)) ?> น.</td></tr>
    <tr><td>จำนวน</td><td><?= (int) $b["people"] ?> คน (<?= e($b["zone"]) ?>)</td></tr>
    <tr><td>สถานะ</td><td><?= statusBadge($b["status"]) ?></td></tr>
</table>
<a class="btn" href="index.php">กลับหน้าเมนู</a>
<?php require __DIR__ . "/includes/footer.php"; ?>