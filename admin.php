<?php
session_start();
require 'db.php';
require_once 'config.php';

// تسجيل الدخول
if (isset($_POST['login'])) {
    if ($_POST['user'] == $adminUser && $_POST['pass'] == $adminPass) {
        $_SESSION['admin'] = true;
        header('Location: admin.php');
        exit;
    }
    $loginError = 'بيانات الدخول غير صحيحة';
}

// تسجيل الخروج
if (isset($_GET['logout'])) {
    unset($_SESSION['admin']);
    header('Location: admin.php');
    exit;
}

// لو مش مسجل دخول: اعرض فورم الدخول
if (empty($_SESSION['admin'])) {
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>دخول الأدمن</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="confirm-page">
<main class="confirm">
    <h1>لوحة التحكم</h1>
    <form method="post">
        <label>اسم المستخدم
            <input type="text" name="user">
        </label>
        <label>كلمة المرور
            <input type="password" name="pass">
        </label>
        <?php if (!empty($loginError)): ?>
            <p class="error"><?= $loginError ?></p>
        <?php endif; ?>
        <button type="submit" name="login">دخول</button>
    </form>
    <p><a href="index.php">رجوع للموقع</a></p>
</main>
</body>
</html>
<?php
    exit;
}

// إضافة فيلم
if (isset($_POST['add'])) {
    $poster = basename($_FILES['poster']['name']);
    move_uploaded_file($_FILES['poster']['tmp_name'], 'images/' . $poster);
    $showtime = date('g:i', strtotime($_POST['showtime'])) . (date('G', strtotime($_POST['showtime'])) < 12 ? ' ص' : ' م');
    $stmt = $pdo->prepare('INSERT INTO movies (title, genre, showtime, price, poster, color1, color2, duration) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([$_POST['title'], $_POST['genre'], $showtime, (int)$_POST['price'], $poster, '#0f2027', '#2c5364', (int)$_POST['duration']]);
    header('Location: admin.php');
    exit;
}

// تعديل مدة العرض
if (isset($_POST['update'])) {
    $stmt = $pdo->prepare('UPDATE movies SET duration = ? WHERE id = ?');
    $stmt->execute([(int)$_POST['duration'], (int)$_POST['edit_id']]);
    header('Location: admin.php');
    exit;
}

// حذف فيلم
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $pdo->prepare('DELETE FROM bookings WHERE movie_id = ?')->execute([$id]);
    $pdo->prepare('DELETE FROM movies WHERE id = ?')->execute([$id]);
    header('Location: admin.php');
    exit;
}

$movies = $pdo->query('SELECT * FROM movies ORDER BY id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة التحكم</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>🎬 لوحة تحكم الأدمن</h1>
    <p><a href="index.php">الموقع</a> | <a href="admin.php?logout=1">تسجيل الخروج</a></p>
</header>
<main>
    <h2>إضافة فيلم</h2>
    <form method="post" enctype="multipart/form-data">
        <label>العنوان
            <input type="text" name="title" required>
        </label>
        <label>النوع
            <input type="text" name="genre" required>
        </label>
        <label>الميعاد
            <input type="time" name="showtime" required>
        </label>
        <label>السعر
            <input type="number" name="price" min="1" required>
        </label>
        <label>صورة البوستر
            <input type="file" name="poster" accept="image/*" required>
        </label>
        <label>مدة العرض (أيام)
            <input type="number" name="duration" min="1" value="3" required>
        </label>
        <button type="submit" name="add">إضافة الفيلم</button>
    </form>

    <h2>الأفلام الحالية</h2>
    <table class="admin-table">
        <tr>
            <th>الفيلم</th>
            <th>مدة العرض (أيام)</th>
            <th>حذف</th>
        </tr>
        <?php foreach ($movies as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['title']) ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="edit_id" value="<?= $m['id'] ?>">
                    <input type="number" name="duration" value="<?= $m['duration'] ?>" min="1">
                    <button type="submit" name="update">حفظ</button>
                </form>
            </td>
            <td>
                <a class="delete" href="admin.php?delete=<?= $m['id'] ?>" onclick="return confirm('تأكيد الحذف؟')">حذف</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</main>
</body>
</html>
