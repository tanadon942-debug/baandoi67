<?php
require __DIR__ . "/../includes/db.php";
require __DIR__ . "/../includes/data.php";
require __DIR__ . "/../includes/functions.php";

$menus = getMenus($pdo, 0, false); // รวมเมนูที่ปิดขายด้วย

$msg = match ($_GET["msg"] ?? "") {
    "added"   => "เพิ่มเมนูเรียบร้อย",
    "updated" => "แก้ไขเมนูเรียบร้อย",
    "deleted" => "ลบเมนูเรียบร้อย",
    default   => ""
};

$pageTitle = "จัดการเมนู - สำหรับพนักงาน";
require __DIR__ . "/../includes/header.php";
?>
<h2>จัดการเมนู</h2>
<?php if ($msg): ?>
    <div class="alert alert-success"><?= e($msg) ?></div>
<?php endif; ?>

<a href="menu_form.php" class="btn btn-sm">+ เพิ่มเมนู</a>
<a href="index.php" class="btn btn-sm btn-gray">รายการจอง</a>

<table style="margin-top: 10px">
    <tr>
        <th>รูป</th>
        <th>ชื่อเมนู</th>
        <th>หมวดหมู่</th>
        <th>ราคา</th>
        <th>สถานะ</th>
        <th>จัดการ</th>
    </tr>
    <?php foreach ($menus as $m): ?>
        <tr>
            <td><img src="/baandoi67/images/<?= e($m["image"] ?? "logo.png") ?>" width="48" alt=""></td>
            <td><?= e($m["name"]) ?></td>
            <td><?= e($m["category_name"]) ?></td>
            <td><?= number_format($m["price"], 2) ?></td>
            <td><?= $m["is_available"] ? "เปิดขาย" : "ปิดขาย" ?></td>
            <td>
                <a href="menu_form.php?id=<?= $m["menu_id"] ?>" class="btn btn-sm">แก้ไข</a>
                <form method="post" action="menu_delete.php" style="display: inline"
                      onsubmit="return confirm('ยืนยันการลบเมนูนี้?')">
                    <input type="hidden" name="menu_id" value="<?= $m["menu_id"] ?>">
                    <button class="btn btn-sm btn-gray">ลบ</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php require __DIR__ . "/../includes/footer.php"; ?>