
<?php
declare(strict_types=1);

$systemName = 'نظام إدارة العيادات';
$version = '1.0.0';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($systemName) ?></title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .welcome {
            background: #ffffff;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }

        h1 { color: #2c3e50; }
        p { color: #64748b; }
    </style>
</head>
<body>
    <div class="welcome">
        <h1><?= htmlspecialchars($systemName) ?></h1>
        <p>تم تشغيل الموقع بنجاح</p>
        <small>الإصدار <?= htmlspecialchars($version) ?></small>
    </div>
</body>
</html>
