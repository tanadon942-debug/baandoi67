USE baandoi_db;

-- ข้อมูลผู้ใช้ (รหัสผ่านแฮชเดียวกับในเอกสารเรียน เช่น admin1234 / staff1234)
INSERT INTO users (username, password_hash, fullname, role) VALUES
('admin',  '$2y$10$1Y6NhMJnrVQ.cCJmrAU7fuc9t3SeRparqy1RMiKAjixmhLEjyynJ2', 'ผู้ดูแลระบบ', 'admin'),
('staff',  '$2y$10$sjK3WyuRBqpuiMD/g5eyk.Rb0obc5EMBbF2K4MXHRI3xCU0z3PfQe', 'พนักงานหน้าร้าน 1', 'staff'),
('staff2', '$2y$10$sjK3WyuRBqpuiMD/g5eyk.Rb0obc5EMBbF2K4MXHRI3xCU0z3PfQe', 'พนักงานหน้าร้าน 2', 'staff'),
('barista1', '$2y$10$sjK3WyuRBqpuiMD/g5eyk.Rb0obc5EMBbF2K4MXHRI3xCU0z3PfQe', 'บาริสต้า 1', 'staff'),
('barista2', '$2y$10$sjK3WyuRBqpuiMD/g5eyk.Rb0obc5EMBbF2K4MXHRI3xCU0z3PfQe', 'บาริสต้า 2', 'staff');

-- ข้อมูลหมวดหมู่ (5 แถว)
INSERT INTO categories (name) VALUES
('กาแฟ'),
('ไม่มีกาแฟ'),
('เบเกอรี'),
('ชา'),
('เมนูพิเศษประจำฤดูกาล');

-- ข้อมูลเมนู (6 แถว)
INSERT INTO menus (name, category_id, price, is_available, image) VALUES
('เอสเปรสโซ', 1, 45.00, 1, 'espresso.jpg'),
('ลาเต้',      1, 55.00, 1, 'latte.jpg'),
('กาแฟเย็น',  1, 55.00, 1, 'iced-coffee.jpg'),
('โกโก้',      2, 50.00, 1, 'cocoa.jpg'),
('ชาเขียว',   4, 50.00, 0, NULL),
('ครัวซองต์',  3, 45.00, 1, 'croissant.jpg');

-- ข้อมูลการจอง (5 แถว)
INSERT INTO bookings (fullname, phone, booking_date, booking_time, people, zone, note, status, created_at) VALUES
('สมชาย ใจดี',   '0812345678', '2026-07-05', '09:30:00', 2, 'ในร้าน',    NULL,              'ยืนยันแล้ว', '2026-07-01 10:15:00'),
('สุดา รักเรียน', '0898765432', '2026-07-05', '13:00:00', 4, 'สวนวิวดอย', 'ขอโต๊ะริมระเบียง', 'รอยืนยัน',   '2026-07-02 08:40:00'),
('วิชัย สอนดี',   '0861112222', '2026-07-06', '10:00:00', 6, 'ในร้าน',    'ประชุมกลุ่มเล็ก',   'รอยืนยัน',   '2026-07-03 14:05:00'),
('มานี มีนา',    '0823334444', '2026-07-07', '14:00:00', 3, 'ในร้าน',    NULL,              'รอยืนยัน',   '2026-07-04 09:00:00'),
('ปิติ ยินดี',    '0855556666', '2026-07-08', '11:30:00', 2, 'สวนวิวดอย', NULL,              'ยกเลิก',     '2026-07-04 16:20:00');