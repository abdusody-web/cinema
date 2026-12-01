# 🎬 سينما كلية علوم

مشروع موقع حجز تذاكر سينما باستخدام **HTML + CSS + PHP + JavaScript + MySQL**.

## التشغيل على XAMPP

1. حط المشروع في `C:\xampp\htdocs\cinema`.
2. شغّل **Apache** و **MySQL** من XAMPP Control Panel.
3. استورد ملف `database.sql` من phpMyAdmin.
4. افتح: `http://localhost/cinema/`

## الإعدادات

- افتح `config.php` واكتب:
  - `$gmail`: إيميل Gmail.
  - `$appPassword`: App Password (مش باسورد الجيميل العادي).
- بيانات الأدمن الافتراضية:
  - المستخدم: `admin`
  - الباسورد: `1234`
- صفحة الأدمن: `http://localhost/cinema/admin.php`

> ⚠️ لو هتحط باسورد الإيميل الحقيقي، متعملهوش commit على GitHub.

## ملاحظة مهمة

GitHub Pages بيشغّل HTML و CSS و JavaScript بس، **مش PHP أو MySQL**.
الريبو ده لعرض الكود، ولتشغيل الموقع فعليًا لازم XAMPP أو استضافة تدعم PHP.
