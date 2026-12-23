<?php
require __DIR__ . "/includes/db.php";
require __DIR__ . "/includes/data.php";
require __DIR__ . "/includes/functions.php";

$data = [
    "fullname" => "", "phone" => "", "booking_date" => "",
    "booking_time" => "", "people" => 2, "zone" => "ในร้าน", "note" => ""
];
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data["fullname"]     = trim($_POST["fullname"] ?? "");
    $data["phone"]        = trim($_POST["phone"] ?? "");
    $data["booking_date"] = trim($_POST["booking_date"] ?? "");
    $data["booking_time"] = trim($_POST["booking_time"] ?? "");
    $data["people"]       = (int) ($_POST["people"] ?? 0);
    $data["zone"]         = trim($_POST["zone"] ?? "ในร้าน");
    $data["note"]         = trim($_POST["note"] ?? "");

    if ($data["fullname"] === "") $errors[] = "กรุณากรอกชื่อ-นามสกุล";
    if (!preg_match('/^\d{9,10}$/', $data["phone"])) $errors[] = "กรุณากรอกเบอร์โทรศัพท์เป็นตัวเลข 9-10 หลัก";
    if ($data["booking_date"] === "" || $data["booking_time"] === "") $errors[] = "กรุณาเลือกวันและเวลา";
    if ($data["people"] < 1 || $data["people"] > 20) $errors[] = "จำนวนคนต้องอยู่ระหว่าง 1-20 คน";

    if (!$errors) {
        $id = saveBooking($pdo, $data);
        redirect("booking_done.php?id=$id");
    }
}

$pageTitle = "จองโต๊ะ ร้านกาแฟบ้านดอย";
require __DIR__ . "/includes/header.php";
?>
<h2>จองโต๊ะล่วงหน้า</h2>
<?php foreach ($errors as $err): ?>
    <div class="alert alert-error"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" style="max-width: 500px; background: #fff; padding: 20px; border-radius: 8px;">
    <label for="fullname">ชื่อ-นามสกุล</label>
    <input id="fullname" name="fullname" value="<?= e($data["fullname"]) ?>" required>

    <label for="phone">เบอร์โทรศัพท์</label>
    <input id="phone" name="phone" value="<?= e($data["phone"]) ?>" placeholder="0812345678" required>

    <label for="booking_date">วันที่จอง</label>
    <input id="booking_date" name="booking_date" type="date" value="<?= e($data["booking_date"]) ?>" required>

    <label for="booking_time">เวลา</label>
    <input id="booking_time" name="booking_time" type="time" value="<?= e($data["booking_time"]) ?>" required>

    <label for="people">จำนวนคน</label>
    <input id="people" name="people" type="number" min="1" max="20" value="<?= (int)$data["people"] ?>" required>

    <label for="zone">โซนที่นั่ง</label>
    <select id="zone" name="zone">
        <option <?= $data["zone"] === "ในร้าน" ? "selected" : "" ?>>ในร้าน</option>
        <option <?= $data["zone"] === "สวนวิวดอย" ? "selected" : "" ?>>สวนวิวดอย</option>
    </select>

    <label for="note">หมายเหตุเพิ่มเติม</label>
    <textarea id="note" name="note" rows="2"><?= e($data["note"]) ?></textarea>

    <br><br>
    <button type="submit" class="btn">ยืนยันการจอง</button>
</form>

<?php require __DIR__ . "/includes/footer.php"; ?>