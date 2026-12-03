-- قاعدة بيانات سينما كلية علوم
-- استوردي الملف ده من phpMyAdmin (Import) مرة واحدة

CREATE DATABASE IF NOT EXISTS cinema_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cinema_db;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS movies;

-- جدول الأفلام (البوسترات في مجلد images)
CREATE TABLE movies (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    title    VARCHAR(100) NOT NULL,
    genre    VARCHAR(50)  NOT NULL,
    showtime VARCHAR(20)  NOT NULL,
    price    INT          NOT NULL,
    poster   VARCHAR(100) NOT NULL,
    color1   VARCHAR(7)   NOT NULL,
    color2   VARCHAR(7)   NOT NULL,
    duration INT          NOT NULL DEFAULT 10,
    trailer     VARCHAR(20) NOT NULL DEFAULT '',  -- كود فيديو اليوتيوب
    description TEXT,                             -- قصة الفيلم
    rating      VARCHAR(10) NOT NULL DEFAULT '',  -- التقييم من 10
    country     VARCHAR(20) NOT NULL DEFAULT '',  -- مصري / أجنبي
    actors      TEXT                              -- الممثلين مفصولين بفاصلة
);

-- جدول المستخدمين (اليوزر العادي)
CREATE TABLE users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    email    VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- جدول الحجوزات
CREATE TABLE bookings (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    movie_id      INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL,
    seats         INT NOT NULL,
    show_date     DATE NOT NULL,
    booking_code  VARCHAR(20) NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (movie_id) REFERENCES movies(id)
);


-- 9 أفلام حديثة 2026: 3 مصري + 3 أجنبي + 3 أنيميشن
INSERT INTO movies (title, genre, showtime, price, poster, color1, color2, duration, trailer, description, rating, country, actors) VALUES

-- ===== مصري =====
('بحر', 'دراما اجتماعية', '6:30 م', 150, '', '#0f2027', '#2c5364', 10, 'jwehIWc7NUQ',
 'شاب في بورسعيد بيعاني من البطالة والضغوط المادية، لحد ما حياته بتتقلب بعد ما بيقع في حب فتاة بتشتغل في السيرك، وتبدأ رحلة من التحديات والمحاولات لتغيير واقعه.',
 '7.0', 'مصري', 'عصام عمر, جيهان الشماشرجي, آية سماحة, باسم سمرة, حاتم صلاح, رحمة أحمد فرج'),

('ليلة باظت خالص', 'كوميدي', '9:00 م', 150, '', '#f7971e', '#ffd200', 10, '94QlcOBw5F0',
 'علاء بيستعد لزفافه على رانيا، لكن هو وصديقه محمود بيواجهوا أزمة في تدبير مبلغ قاعة الفرح، ويدخلوا في سلسلة مفارقات ساخرة بتخلي ليلة الزفاف حالة من الفوضى.',
 '6.2', 'مصري', 'أحمد مالك, تارا عماد, ميشيل ميلاد بشاي, خالد الصاوي'),

('بنات فاتن', 'دراما اجتماعية', '8:00 م', 170, '', '#8e2de2', '#4a00e0', 10, 'J9wOdL-pZug',
 'أم بتعيش في حي شعبي وبتحاول تحمي بناتها وتواجه ظروف صعبة بتمر بيها أسرتها، في إطار اجتماعي مستوحى من أحداث حقيقية عن التحديات اللي بتواجهها للحفاظ على استقرار عيلتها.',
 '7.2', 'مصري', 'يسرا, هدى المفتي, باسم سمرة, مصطفى شحاتة, إسلام مبارك'),

-- ===== أجنبي =====
('Avengers: Doomsday', 'أكشن - خيال علمي', '7:00 م', 200, '', '#141e30', '#c31432', 10, 'Wb8Tq_HD4E8',
 'الأبطال بيواجهوا أخطر تهديد ليهم لحد دلوقتي، لما قوة جديدة بتظهر وبتغيّر موازين العالم، وبيضطروا يتحدوا من جديد في مواجهة مصيرية.',
 '8.1', 'أجنبي', 'Robert Downey Jr., Chris Hemsworth, Pedro Pascal, Vanessa Kirby'),

('Dune: Part Three', 'خيال علمي - مغامرة', '9:30 م', 200, '', '#e96443', '#904e95', 10, 'uJqaGLmZpGo',
 'الجزء الثالث من ملحمة كثيب، وبيكمّل رحلة بول أتريديز وسط صراع على السلطة والموارد على كوكب أراكيس الصحراوي.',
 '8.5', 'أجنبي', 'Timothée Chalamet, Zendaya, Rebecca Ferguson, Jason Momoa'),

('Spider-Man: Brand New Day', 'أكشن - مغامرة', '10:00 م', 190, '', '#1a2980', '#26d0ce', 10, 'WzBj6SWm-1I',
 'بيتر باركر بيرجع لحياة جديدة من غير ما حد يفتكره، وبيحاول يوازن بين حياته العادية ومسؤوليته كسبايدرمان، لحد ما تهديد جديد بيظهر.',
 '7.8', 'أجنبي', 'Tom Holland, Zendaya, Sadie Sink, Mark Ruffalo'),

-- ===== أنيميشن =====
('الغابة البرية', 'أنيميشن - فانتازيا', '4:00 م', 130, '', '#43cea2', '#185a9d', 10, 'dtr5JL1zkiM',
 'بعد اختطاف شقيقها الصغير، برو بتدخل غابة سحرية مع صديقها عشان تلاقيه، وبيتلاقوا في عالم بتحكمه مخلوقات غريبة وقوى متنافسة.',
 '7.5', 'أجنبي', 'بيتون إليزابيث لي, جاكوب ترمبلي, كاري موليغان, ماهرشالا علي, أوكوافينا'),

('مونستر ميا', 'أنيميشن - كوميدي', '5:30 م', 130, '', '#5f2c82', '#49a09d', 10, 'imXDYbz4560',
 'ميا الطالبة المطرودة بتروح مع فارها الأليف كوينتن لأكاديمية روتوود، وبتلاقي نفسها البشرية الوحيدة وسط وحوش، فبتضطر تتعاون معاهم عشان تحبط مخططات المدير فان فلاد.',
 '7.3', 'أجنبي', 'Lilian Gartner, Drew Sarich, Gioia Oshoff, Vincent Bueno'),

('القط ذو القبعة', 'أنيميشن - عائلي', '3:00 م', 120, '', '#f12711', '#f5af19', 10, 'Vuv0kqGWjno',
 'القط ذو القبعة بيوصل لبيت الأخوين غابي وسيباستيان اللي بيعانوا من صعوبة التأقلم بعد انتقالهم لمدينة جديدة، وبياخدهم في عالم مليان فوضى وسحر ومواقف غريبة.',
 '7.1', 'أجنبي', 'Bill Hader, Quinta Brunson, Bowen Yang, Xochitl Gomez');
