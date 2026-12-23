<?php
require __DIR__ . "/includes/db.php";
require __DIR__ . "/includes/data.php";
require __DIR__ . "/includes/functions.php";

$catId = (int) ($_GET["cat"] ?? 0);
$categories = getCategories($pdo);
$menus = getMenus($pdo, $catId);

$pageTitle = "เมนู ร้านกาแฟบ้านดอย";
require __DIR__ . "/includes/header.php";
?>
<h2>เมนูของร้าน</h2>
<p>
    <a class="btn btn-sm <?= $catId === 0 ? "" : "btn-gray" ?>" href="index.php">ทั้งหมด</a>
    <?php foreach ($categories as $c): ?>
        <a class="btn btn-sm <?= $catId === (int)$c["category_id"] ? "" : "btn-gray" ?>"
           href="index.php?cat=<?= $c["category_id"] ?>"><?= e($c["name"]) ?></a>
    <?php endforeach; ?>
</p>

<div class="grid">
    <?php foreach ($menus as $m): ?>
        <div class="card">
            <img src="/baandoi67/images/<?= e($m["image"] ?? "logo.png") ?>" alt="<?= e($m["name"]) ?>">
            <div class="body">
                <small><?= e($m["category_name"]) ?></small><br>
                <b><?= e($m["name"]) ?></b><br>
                <span class="price"><?= formatPrice($m["price"]) ?></span>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php if (!$menus): ?>
    <p>ไม่พบเมนูในหมวดหมู่นี้</p>
<?php endif; ?>

<?php require __DIR__ . "/includes/footer.php"; ?>