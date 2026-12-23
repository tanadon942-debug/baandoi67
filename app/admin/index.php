<?php
require __DIR__ . "/../includes/db.php";
require __DIR__ . "/../includes/data.php";
require __DIR__ . "/../includes/functions.php";

// เปลี่ยนสถานะ (POST) แล้ว redirect กลับมาหน้าเดิม (PRG)
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    updateStatus($pdo, (int) $_POST["booking_id"], $_POST["status"] ?? "");
    redirect("index.php?status=" . urlencode($_POST["filter"] ?? ""));
}

$filter = $_GET["status"] ?? "";
$bookings = getBookings($pdo, $filter);

$pageTitle = "รายการจอง สำหรับพนักงาน";
require __DIR__ . "/../includes/header.php";
?>
<h2>รายการจองโต๊ะ (<?= count($bookings) ?> รายการ)</h2>
<p>
    <a href="menus.php" class="btn btn-sm btn-gray">จัดการเมนู</a>
    กรองสถานะ:
    <a href="index.php">ทั้งหมด</a>
    <?php foreach (STATUSES as $s): ?>
        | <a href="index.php?status=<?= urlencode($s) ?>"><?= e($s) ?></a>
    <?php endforeach; ?>
</p>

<table>
    <tr>
        <th>รหัส</th>
        <th>วันเวลา</th>
        <th>ชื่อ / โทร</th>
        <th>คน</th>
        <th>สถานะ</th>
        <th>เปลี่ยนสถานะ</th>
    </tr>
    <?php foreach ($bookings as $b): ?>
        <tr>
            <td><?= bookingCode($b["booking_id"]) ?></td>
            <td><?= thaiDate($b["booking_date"]) ?><br><?= e(substr($b["booking_time"], 0, 5)) ?> น.</td>
            <td><?= e($b["fullname"]) ?><br><small><?= e($b["phone"]) ?></small></td>
            <td><?= (int) $b["people"] ?></td>
            <td><?= statusBadge($b["status"]) ?></td>
            <td>
                <form method="post" style="display: flex; gap: 4px">
                    <input type="hidden" name="booking_id" value="<?= $b["booking_id"] ?>">
                    <input type="hidden" name="filter" value="<?= e($filter) ?>">
                    <select name="status" style="width: auto; padding: 2px">
                        <?php foreach (STATUSES as $s): ?>
                            <option <?= $s === $b["status"] ? "selected" : "" ?>><?= e($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn btn-sm">บันทึก</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php require __DIR__ . "/../includes/footer.php"; ?>