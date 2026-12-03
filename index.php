<?php
session_start();
require 'db.php';
$movies = $pdo->query('SELECT * FROM movies ORDER BY id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سينما كلية علوم</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- فيديو تعريفي عن السينما بيظهر أول دخول بس، وتقدر تتخطاه -->
<div id="intro" style="display: none">
    <iframe id="introFrame" data-src="https://www.youtube.com/embed/AW60LEJOkiY?autoplay=1&mute=1&controls=0&rel=0&loop=1&playlist=AW60LEJOkiY&playsinline=1&modestbranding=1&disablekb=1"
            allow="autoplay; encrypted-media" allowfullscreen></iframe>
    <button type="button" id="skipIntro">تخطي ←</button>
</div>
<script>
// الفيديو يظهر أول دخول بس (مش ريفرش ولا رجوع من صفحة جوه الموقع)
if (!sessionStorage.getItem('introSeen')) {
    sessionStorage.setItem('introSeen', '1');
    document.getElementById('intro').style.display = 'block';
    document.getElementById('introFrame').src = document.getElementById('introFrame').dataset.src;
    document.body.style.overflow = 'hidden';
    document.getElementById('skipIntro').onclick = function () {
        document.getElementById('intro').remove();
        document.body.style.overflow = '';
    };
}
</script>

<div class="topbar">
    <div>
        <?php if (!empty($_SESSION['user_id'])): ?>
            أهلاً <?= htmlspecialchars($_SESSION['user_name']) ?> |
            <button type="button" class="top-btn" data-href="account.php?logout=1">تسجيل الخروج</button>
        <?php else: ?>
            <button type="button" class="top-btn" data-href="account.php#login">تسجيل الدخول</button>
            <button type="button" class="top-btn" data-href="account.php#register">حساب جديد</button>
        <?php endif; ?>
    </div>
    <?php if (empty($_SESSION['user_id'])): ?>
        <div>
            <button type="button" class="top-btn" data-href="admin.php">تسجيل الدخول كأدمن</button>
        </div>
    <?php endif; ?>
</div>
<header>
    <h1>🎬 سينما كلية علوم</h1>
    <p>احجز تذكرتك أونلاين ويوصلك التأكيد على جيميلك</p>
</header>
<main>
    <h2>الأفلام المعروضة الآن</h2>
    <div class="movies">
        <?php foreach ($movies as $movie): ?>
        <div class="card">
            <a class="poster" href="movie.php?id=<?= $movie['id'] ?>" style="background: linear-gradient(145deg, <?= $movie['color1'] ?>, <?= $movie['color2'] ?>)">
                <?php if ($movie['poster']): ?>
                    <img src="images/<?= htmlspecialchars($movie['poster']) ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
                <?php else: ?>
                    <span class="poster-title"><?= htmlspecialchars($movie['title']) ?></span>
                <?php endif; ?>
            </a>
            <div class="info">
                <h3><a href="movie.php?id=<?= $movie['id'] ?>"><?= htmlspecialchars($movie['title']) ?></a></h3>
                <p><?= $movie['genre'] ?> · <?= $movie['showtime'] ?> · مدة العرض <?= $movie['duration'] ?> أيام</p>
                <p class="price"><?= $movie['price'] ?> جنيه</p>
                <button type="button" class="book-btn" data-id="<?= $movie['id'] ?>">احجز الآن</button>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <section id="booking">
        <h2>حجز تذكرة</h2>
        <form action="book.php" method="post" id="bookingForm" novalidate>
            <label>الفيلم
                <select name="movie_id" id="movieSelect">
                    <?php foreach ($movies as $movie): ?>
                    <option value="<?= $movie['id'] ?>" data-days="<?= $movie['duration'] ?>" <?= (isset($_GET['movie']) && $_GET['movie'] == $movie['id']) ? 'selected' : '' ?>><?= htmlspecialchars($movie['title']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <?php if (empty($_SESSION['user_id'])): ?>
                <label>الاسم رباعي
                    <input type="text" name="name" id="name" placeholder="مثال: أحمد محمد علي">
                </label>
                <label>الإيميل (Gmail)
                    <input type="email" name="email" id="email" placeholder="example@gmail.com">
                </label>
            <?php endif; ?>
            <label>تاريخ العرض
                <select name="show_date" id="show_date"></select>
            </label>
            <label>عدد التذاكر
                <input type="number" name="seats" id="seats" value="1" min="1" max="10">
            </label>
            <p class="error" id="error"></p>
            <button type="submit">تأكيد الحجز</button>
        </form>
    </section>
</main>
<footer>© 2026 سينما كلية علوم - جامعة بنها</footer>
<script src="script.js"></script>
</body>
</html>
