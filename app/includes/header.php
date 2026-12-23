<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? "ร้านกาแฟบ้านดอย") ?></title>
    <style>
        body { font-family: sans-serif; margin: 0; background: #fdf8f3; color: #3e2723; }
        header { background: #5d4037; color: #fff; padding: 14px 20px; display: flex; justify-content: space-between; align-items: center; }
        header a { color: #fff; text-decoration: none; margin-left: 14px; }
        main { max-width: 960px; margin: 20px auto; padding: 0 16px; }
        .btn { display: inline-block; background: #c68b38; color: #fff; padding: 8px 14px; border: none; border-radius: 6px; text-decoration: none; cursor: pointer; font-size: 14px; }
        .btn-sm { padding: 5px 10px; font-size: 13px; }
        .btn-gray { background: #8d6e63; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; margin-top: 16px; }
        .card { background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,0.08); }
        .card img { width: 100%; height: 150px; object-fit: cover; background: #d7ccc8; }
        .card .body { padding: 12px; }
        .price { color: #c68b38; font-weight: bold; }
        .alert { padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; }
        .alert-success { background: #e8f5e9; color: #2e7d32; }
        .alert-error { background: #ffebee; color: #c62828; }
        table { width: 100%; border-collapse: collapse; background: #fff; margin: 12px 0; }
        th, td { border: 1px solid #e0d6cf; padding: 8px 10px; text-align: left; }
        th { background: #6d4c41; color: #fff; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; border: 1px solid #bcaaa4; border-radius: 4px; }
        footer { text-align: center; padding: 16px; color: #795548; font-size: 13px; margin-top: 30px; border-top: 1px solid #e0d6cf; }
    </style>
</head>
<body>
<header>
    <div><strong>☕ ร้านกาแฟบ้านดอย</strong></div>
    <nav>
        <a href="/baandoi67/app/index.php">เมนู</a>
        <a href="/baandoi67/app/booking.php">จองโต๊ะ</a>
        <a href="/baandoi67/app/admin/index.php">สำหรับพนักงาน</a>
    </nav>
</header>
<main>