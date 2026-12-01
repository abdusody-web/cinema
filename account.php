<?php
session_start();
require 'db.php';

// تسجيل الخروج
if (isset($_GET['logout'])) {
    unset($_SESSION['user_id'], $_SESSION['user_name'], $_SESSION['user_email']);
    header('Location: index.php');
    exit;
}

$error = '';

// إنشاء حساب جديد
if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    if (mb_strlen($name) < 3) $error = 'اكتب الاسم رباعي';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'الإيميل غير صحيح';
    elseif (strlen($pass) < 4) $error = 'الباسورد 4 حروف على الأقل';
    else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'الإيميل مسجل قبل كده';
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            header('Location: index.php');
            exit;
        }
    }
}

// تسجيل الدخول
if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        header('Location: index.php');
        exit;
    }
    $error = 'الإيميل أو الباسورد غلط';
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>حسابي - سينما كلية علوم</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>🎬 حسابي</h1>
    <p><a href="index.php">رجوع للموقع</a></p>
</header>
<main>
    <?php if (!empty($_SESSION['user_id'])): ?>
        <h2>أهلاً <?= htmlspecialchars($_SESSION['user_name']) ?></h2>
        <p><a class="btn" href="account.php?logout=1">تسجيل الخروج</a></p>
    <?php else: ?>
        <?php if ($error): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <h2 id="login">تسجيل الدخول</h2>
        <form method="post" class="auth-form">
            <label>الإيميل
                <input type="email" name="email" required>
            </label>
            <label>الباسورد
                <input type="password" name="password" required>
            </label>
            <button type="submit" name="login">دخول</button>
        </form>

        <h2 id="register">حساب جديد</h2>
        <form method="post" class="auth-form">
            <label>الاسم رباعي
                <input type="text" name="name" required>
            </label>
            <label>الإيميل
                <input type="email" name="email" required>
            </label>
            <label>الباسورد
                <input type="password" name="password" required>
            </label>
            <button type="submit" name="register">إنشاء الحساب</button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
