<?php
// الاتصال بقاعدة البيانات
date_default_timezone_set('Africa/Cairo');
$pdo = new PDO('mysql:host=localhost;dbname=cinema_db;charset=utf8mb4', 'root', '');
