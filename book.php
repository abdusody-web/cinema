<?php
// إعدادات الإيميل والأدمن في config.php
session_start();
require 'db.php';
require 'mailer.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') { header('Location: index.php'); exit; }

// 1) قراءة البيانات من الفورم
$movie_id = (int) $_POST['movie_id'];
$date     = $_POST['show_date'];
$seats    = (int) $_POST['seats'];

// الاسم والإيميل: من الحساب لو مسجل، أو من الفورم لو زائر
if (!empty($_SESSION['user_id'])) {
    $name  = $_SESSION['user_name'];
    $email = $_SESSION['user_email'];
} else {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
}

// 2) التحقق من البيانات الأساسية
$error = '';
if ($movie_id < 1) $error = 'من فضلك اختر الفيلم';
elseif (mb_strlen($name) < 3) $error = 'الاسم يجب أن يكون 3 حروف على الأقل';
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'الإيميل غير صحيح';
elseif ($seats < 1 || $seats > 10) $error = 'عدد التذاكر من 1 إلى 10';

// 3) جلب الفيلم + التحقق من التاريخ حسب مدة العرض
if (!$error) {
    $stmt = $pdo->prepare('SELECT title, price, showtime, duration FROM movies WHERE id = ?');
    $stmt->execute([$movie_id]);
    $movie = $stmt->fetch();

    if (!$movie) {
        $error = 'الفيلم غير موجود';
    } else {
        $last = date('Y-m-d', strtotime('+' . ($movie['duration'] - 1) . ' days'));
        if ($date < date('Y-m-d') || $date > $last) {
            $error = 'اختر تاريخ خلال ' . $movie['duration'] . ' أيام من اليوم';
        }
    }
}

if ($error) {
    echo "<h2 style='text-align:center;font-family:Tahoma;margin-top:60px'>$error</h2>";
    echo "<p style='text-align:center'><a href='index.php'>رجوع للصفحة الرئيسية</a></p>";
    exit;
}

// 4) حفظ الحجز
$code  = 'CIN-' . rand(10000, 99999);
$total = $movie['price'] * $seats;
$stmt  = $pdo->prepare('INSERT INTO bookings (movie_id, customer_name, email, seats, show_date, booking_code) VALUES (?, ?, ?, ?, ?, ?)');
$stmt->execute([$movie_id, $name, $email, $seats, $date, $code]);

// 5) إرسال إيميل التأكيد
$mailError = sendMail($email, 'تأكيد حجز تذكرة - سينما كلية علوم',
    "مرحبا {$name}،\nتم تأكيد حجزك بنجاح!\n\nالفيلم: {$movie['title']}\nالميعاد: {$movie['showtime']}\nالتاريخ: $date\nعدد التذاكر: $seats\nالإجمالي: $total جنيه\nكود الحجز: $code");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تم الحجز - سينما كلية علوم</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="confirm-page">
<main class="confirm">
    <h1 class="success">✅ تم الحجز بنجاح</h1>
    <div class="ticket">
        <p>كود الحجز: <strong><?= $code ?></strong></p>
        <p>الفيلم: <strong><?= htmlspecialchars($movie['title']) ?></strong></p>
        <p>الميعاد: <?= $movie['showtime'] ?> — التاريخ: <?= htmlspecialchars($date) ?></p>
        <p>عدد التذاكر: <?= $seats ?> — الإجمالي: <?= $total ?> جنيه</p>
        <p>الاسم: <?= htmlspecialchars($name) ?> — الإيميل: <?= htmlspecialchars($email) ?></p>
    </div>
    <p class="mail-status">
        <?= $mailError == '' ? '📧 تم إرسال تأكيد الحجز إلى إيميلك' : '⚠️ ' . htmlspecialchars($mailError) ?>
    </p>
    <a class="btn" href="index.php">حجز تذكرة أخرى</a>
</main>
</body>
</html>
