<?php
require __DIR__ . "/../includes/db.php";
require __DIR__ . "/../includes/data.php";
require __DIR__ . "/../includes/functions.php";

// ลบได้เฉพาะคำร้องขอแบบ POST เท่านั้น ป้องกันการลบผ่านลิงก์
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method Not Allowed");
}

deleteMenu($pdo, (int) ($_POST["menu_id"] ?? 0));
redirect("menus.php?msg=deleted");