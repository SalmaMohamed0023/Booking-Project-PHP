<?php
// 1. لازم نستدعي init عشان هو اللي بيبدأ السيسشن أصلاً
require_once '../init.php';

// 2. تصفير مصفوفة السيسشن تماماً (زي مسح السبورة)
$_SESSION = array();

// 3. تدمير السيسشن من السيرفر
session_destroy();

// 4. التوجه لصفحة تسجيل الدخول
header("Location: signin.php");
exit();