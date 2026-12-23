<?php
// includes/data.php: ฟังก์ชันติดต่อฐานข้อมูลของระบบร้านกาแฟบ้านดอย
const STATUSES = ["รอยืนยัน", "ยืนยันแล้ว", "ยกเลิก"];

/** รายการหมวดหมู่ทั้งหมด */
function getCategories(PDO $pdo): array
{
    return $pdo->query("SELECT * FROM categories ORDER BY category_id")->fetchAll();
}

/** รายการเมนู กรองตามหมวดหมู่ได้ และเลือกเฉพาะเมนูที่เปิดขายได้ */
function getMenus(PDO $pdo, int $categoryId = 0, bool $onlyAvailable = true): array
{
    $sql = "SELECT m.*, c.name AS category_name
            FROM menus m JOIN categories c ON m.category_id = c.category_id
            WHERE 1=1";
    $params = [];

    if ($categoryId > 0) {
        $sql .= " AND m.category_id = ?";
        $params[] = $categoryId;
    }
    if ($onlyAvailable) {
        $sql .= " AND m.is_available = 1";
    }
    $sql .= " ORDER BY m.category_id, m.menu_id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** ข้อมูลเมนู 1 รายการ หรือ null ถ้าไม่พบ */
function getMenu(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM menus WHERE menu_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

/** เพิ่มเมนูใหม่ (ไม่ระบุ $id) หรือแก้ไขเมนูเดิม คืนรหัสเมนู */
function saveMenu(PDO $pdo, array $m, int $id = 0): int
{
    $params = [
        $m["name"],
        $m["category_id"],
        $m["price"],
        $m["is_available"],
        $m["image"]
    ];

    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE menus SET name = ?, category_id = ?, price = ?, is_available = ?, image = ? WHERE menu_id = ?");
        $stmt->execute([...$params, $id]);
        return $id;
    }

    $stmt = $pdo->prepare("INSERT INTO menus (name, category_id, price, is_available, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute($params);
    return (int) $pdo->lastInsertId();
}

/** ลบเมนู คืน true เมื่อมีการลบ 1 แถว */
function deleteMenu(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare("DELETE FROM menus WHERE menu_id = ?");
    $stmt->execute([$id]);
    return $stmt->rowCount() === 1;
}

/** บันทึกการจองใหม่ คืนรหัสการจอง */
function saveBooking(PDO $pdo, array $d): int
{
    $sql = "INSERT INTO bookings (fullname, phone, booking_date, booking_time, people, zone, note, created_at)
            VALUES (:fullname, :phone, :booking_date, :booking_time, :people, :zone, :note, :created_at)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ":fullname"     => $d["fullname"],
        ":phone"        => $d["phone"],
        ":booking_date" => $d["booking_date"],
        ":booking_time" => $d["booking_time"],
        ":people"       => (int) $d["people"],
        ":zone"         => $d["zone"],
        ":note"         => $d["note"] !== "" ? $d["note"] : null,
        ":created_at"   => date("Y-m-d H:i:s"),
    ]);
    return (int) $pdo->lastInsertId();
}

/** ข้อมูลการจอง 1 รายการ */
function getBooking(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare("SELECT * FROM bookings WHERE booking_id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

/** รายการจองทั้งหมด กรองตามสถานะได้ เรียงตามวันเวลาที่จอง */
function getBookings(PDO $pdo, string $status = ""): array
{
    if ($status !== "") {
        $stmt = $pdo->prepare("SELECT * FROM bookings WHERE status = ? ORDER BY booking_date, booking_time");
        $stmt->execute([$status]);
    } else {
        $stmt = $pdo->query("SELECT * FROM bookings ORDER BY booking_date, booking_time");
    }
    return $stmt->fetchAll();
}

/** เปลี่ยนสถานะการจอง */
function updateStatus(PDO $pdo, int $id, string $status): bool
{
    if (!in_array($status, STATUSES, true)) {
        return false;
    }
    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE booking_id = ?");
    $stmt->execute([$status, $id]);
    return $stmt->rowCount() === 1;
}