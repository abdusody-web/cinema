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

// إضافة فيلم جديد أو تعديل فيلم موجود
if (isset($_POST['save'])) {
    $showtime = date('g:i', strtotime($_POST['showtime'])) . (date('G', strtotime($_POST['showtime'])) < 12 ? ' ص' : ' م');

    // بناخد كود الفيديو بس من لينك اليوتيوب (الجزء اللي بعد v= أو بعد /)
    $trailer = preg_replace('/^.*(?:v=|\/)([\w-]{11}).*$/', '$1', trim($_POST['trailer']));

    $data = [$_POST['title'], $_POST['genre'], $showtime, (int)$_POST['price'], $trailer,
             $_POST['description'], $_POST['rating'], $_POST['country'], $_POST['actors'], (int)$_POST['duration']];

    if (!empty($_POST['edit_id'])) {
        // تعديل
        $sql = 'UPDATE movies SET title=?, genre=?, showtime=?, price=?, trailer=?, description=?, rating=?, country=?, actors=?, duration=? WHERE id=?';
        $pdo->prepare($sql)->execute(array_merge($data, [(int)$_POST['edit_id']]));
    } else {
        // إضافة: بنرفع الصورة الأول
        $poster = basename($_FILES['poster']['name']);
        move_uploaded_file($_FILES['poster']['tmp_name'], 'images/' . $poster);
        $sql = 'INSERT INTO movies (title, genre, showtime, price, poster, color1, color2, trailer, description, rating, country, actors, duration)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $pdo->prepare($sql)->execute(array_merge([$data[0], $data[1], $data[2], $data[3], $poster, '#0f2027', '#2c5364'], array_slice($data, 4)));
    }
    header('Location: admin.php');
    exit;
}

// لو جاي من زرار "تعديل" بنجيب بيانات الفيلم ونعرضها في الفورم
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM movies WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch();
}
$e = $edit ?: ['title' => '', 'genre' => '', 'showtime' => '', 'price' => '',
               'trailer' => '', 'description' => '', 'rating' => '', 'country' => '', 'actors' => '', 'duration' => 3];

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
    <h2><?= $edit ? 'تعديل فيلم' : 'إضافة فيلم' ?></h2>
    <form method="post" enctype="multipart/form-data">
        <?php if ($edit): ?>
            <input type="hidden" name="edit_id" value="<?= $edit['id'] ?>">
        <?php endif; ?>
        <label>اسم الفيلم
            <input type="text" name="title" value="<?= htmlspecialchars($e['title']) ?>" required>
        </label>
        <label>النوع
            <input type="text" name="genre" value="<?= htmlspecialchars($e['genre']) ?>" required>
        </label>
        <label>الميعاد
            <input type="time" name="showtime" value="<?= $e['showtime'] ? date('H:i', strtotime(str_replace([' ص', ' م'], [' AM', ' PM'], $e['showtime']))) : '' ?>" required>
        </label>
        <label>السعر
            <input type="number" name="price" min="1" value="<?= htmlspecialchars($e['price']) ?>" required>
        </label>
        <label>صورة البوستر
            <input type="file" name="poster" accept="image/*" <?= $edit ? '' : 'required' ?>>
        </label>
        <label>مدة العرض (أيام)
            <input type="number" name="duration" min="1" value="<?= htmlspecialchars($e['duration']) ?>" required>
        </label>
        <label>لينك التتر (يوتيوب)
            <input type="text" name="trailer" value="<?= htmlspecialchars($e['trailer']) ?>" placeholder="https://youtu.be/xxxxxxxxxxx">
        </label>
        <label>التقييم (من 10)
            <input type="text" name="rating" value="<?= htmlspecialchars($e['rating']) ?>" placeholder="8.5">
        </label>
        <label>مصري ولا أجنبي
            <select name="country">
                <option value="مصري" <?= $e['country'] == 'مصري' ? 'selected' : '' ?>>مصري</option>
                <option value="أجنبي" <?= $e['country'] == 'أجنبي' ? 'selected' : '' ?>>أجنبي</option>
            </select>
        </label>
        <label>الممثلين (بينهم فاصلة)
            <input type="text" name="actors" value="<?= htmlspecialchars($e['actors']) ?>" placeholder="أحمد, محمد, سارة">
        </label>
        <label>قصة الفيلم
            <textarea name="description" rows="4"><?= htmlspecialchars($e['description']) ?></textarea>
        </label>
        <button type="submit" name="save"><?= $edit ? 'حفظ التعديل' : 'إضافة الفيلم' ?></button>
    </form>
    <?php if ($edit): ?>
        <p><a href="admin.php">إلغاء التعديل</a></p>
    <?php endif; ?>

    <h2>الأفلام الحالية</h2>
    <table class="admin-table">
        <tr>
            <th>الفيلم</th>
            <th>مدة العرض (أيام)</th>
            <th>تعديل</th>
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
                <a class="edit" href="admin.php?edit=<?= $m['id'] ?>">تعديل</a>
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
