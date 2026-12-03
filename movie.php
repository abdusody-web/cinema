<?php
require 'db.php';

// 1) بنجيب الفيلم اللي جاي في اللينك
$stmt = $pdo->prepare('SELECT * FROM movies WHERE id = ?');
$stmt->execute([(int) $_GET['id']]);
$movie = $stmt->fetch();

// لو الفيلم مش موجود نرجع للصفحة الرئيسية
if (!$movie) {
    header('Location: index.php');
    exit;
}

// 2) الممثلين متخزنين في عمود واحد مفصولين بفاصلة، فبنقسمهم
$actors = array_filter(array_map('trim', explode(',', $movie['actors'])));
$actors = array_merge($actors, $actors); // بنكررهم مرتين عشان شريط الممثلين يلف من غير ما يقطع
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($movie['title']) ?> - سينما كلية علوم</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1><?= htmlspecialchars($movie['title']) ?></h1>
    <p><a href="index.php">← رجوع للأفلام</a></p>
</header>

<main>
    <!-- تتر الفيلم من يوتيوب -->
    <?php if ($movie['trailer']): ?>
        <div class="trailer">
            <iframe src="https://www.youtube.com/embed/<?= htmlspecialchars($movie['trailer']) ?>" allowfullscreen></iframe>
        </div>
    <?php else: ?>
        <p class="no-trailer">🎬 التتر هيضاف قريبًا</p>
    <?php endif; ?>

    <!-- بيانات الفيلم -->
    <p class="meta">
        ⭐ <?= htmlspecialchars($movie['rating']) ?>/10 ·
        <?= htmlspecialchars($movie['country']) ?> ·
        <?= htmlspecialchars($movie['genre']) ?> ·
        <?= htmlspecialchars($movie['showtime']) ?>
    </p>

    <h2>قصة الفيلم</h2>
    <p><?= nl2br(htmlspecialchars($movie['description'])) ?></p>

    <h2>أهم الممثلين</h2>
    <div class="cast-strip">
        <div class="cast-track">
            <?php foreach ($actors as $actor): ?>
                <span class="actor"><?= htmlspecialchars($actor) ?></span>
            <?php endforeach; ?>
        </div>
    </div>

    <p class="book-now">
        <a class="btn" href="index.php?movie=<?= $movie['id'] ?>#booking">احجز الآن</a>
    </p>
</main>
</body>
</html>
