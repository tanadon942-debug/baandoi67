<?php
require __DIR__ . "/../includes/db.php";
require __DIR__ . "/../includes/data.php";
require __DIR__ . "/../includes/functions.php";

$id = (int) ($_GET["id"] ?? 0); // มี id = แก้ไข, ไม่มี = เพิ่มใหม่
$menu = ["name" => "", "category_id" => 1, "price" => "", "is_available" => 1, "image" => null];

if ($id > 0) {
    $menu = getMenu($pdo, $id) ?? exit("ไม่พบเมนู");
}

$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $menu["name"] = trim($_POST["name"] ?? "");
    $menu["category_id"] = (int) ($_POST["category_id"] ?? 0);
    $menu["price"] = trim($_POST["price"] ?? "");
    $menu["is_available"] = isset($_POST["is_available"]) ? 1 : 0;

    if ($menu["name"] === "" || mb_strlen($menu["name"]) > 100) {
        $errors[] = "กรุณากรอกชื่อเมนูไม่เกิน 100 ตัวอักษร";
    }
    if (!is_numeric($menu["price"]) || $menu["price"] <= 0 || $menu["price"] > 9999) {
        $errors[] = "ราคาต้องเป็นตัวเลขมากกว่า 0 และไม่เกิน 9,999";
    }
    if (!in_array($menu["category_id"], array_column(getCategories($pdo), "category_id"))) {
        $errors[] = "กรุณาเลือกหมวดหมู่";
    }
    if (!$errors && !empty($_FILES["image"]["name"])) {
        try {
            $menu["image"] = uploadImage($_FILES["image"]);
        } catch (RuntimeException $ex) {
            $errors[] = $ex->getMessage();
        }
    }
    if (!$errors) {
        saveMenu($pdo, $menu, $id);
        redirect("menus.php?msg=" . ($id ? "updated" : "added"));
    }
}

$pageTitle = ($id ? "แก้ไข" : "เพิ่ม") . "เมนู";
require __DIR__ . "/../includes/header.php";
?>
<h2><?= $id ? "แก้ไขเมนู" : "เพิ่มเมนูใหม่" ?></h2>
<?php foreach ($errors as $err): ?>
    <div class="alert alert-error"><?= e($err) ?></div>
<?php endforeach; ?>

<form method="post" enctype="multipart/form-data" style="max-width: 500px; background: #fff; padding: 20px; border-radius: 8px;">
    <label for="name">ชื่อเมนู</label>
    <input id="name" name="name" value="<?= e($menu["name"]) ?>" required>

    <label for="category_id">หมวดหมู่</label>
    <select id="category_id" name="category_id">
        <?php foreach (getCategories($pdo) as $c): ?>
            <option value="<?= $c["category_id"] ?>"
                <?= (int) $c["category_id"] === (int) $menu["category_id"] ? "selected" : "" ?>>
                <?= e($c["name"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="price">ราคา (บาท)</label>
    <input id="price" name="price" type="number" step="0.25" value="<?= e((string) $menu["price"]) ?>" required>

    <label for="image">รูปภาพ <?= $menu["image"] ? "(ปัจจุบัน: " . e($menu["image"]) . ")" : "" ?></label>
    <input id="image" name="image" type="file" accept="image/*">

    <label style="margin-top: 12px;">
        <input type="checkbox" name="is_available" style="width: auto" <?= $menu["is_available"] ? "checked" : "" ?>> เปิดขาย
    </label>

    <br><br>
    <button type="submit" class="btn">บันทึก</button>
    <a href="menus.php" class="btn btn-gray">ยกเลิก</a>
</form>
<?php require __DIR__ . "/../includes/footer.php"; ?>