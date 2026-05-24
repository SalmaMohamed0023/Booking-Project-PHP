<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ehgezhaa</title>
    <!-- استدعاء البوتستراب -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- الـ Navbar المعدل بالكامل (حجم أكبر، خطوط أعرض، وظل خفيف) -->
    <nav class="navbar navbar-expand-lg navbar-dark py-3" style="background-color: #6ec6ca; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
        <div class="container">
            <!-- اسم الموقع كلوجو واضح وسميك -->
            <a class="navbar-brand" href="index.php" style="font-size: 1.6rem; font-weight: 700; letter-spacing: 0.5px;">
                Ehgezhaa
            </a>
            
            <!-- اللينكات الجانبية بحجم مريح ومسافات متناسقة -->
           <div class="navbar-nav ms-auto" style="font-size: 1.1rem; font-weight: 500;">
    <?php if (isset($_SESSION['user_id'])): ?>
        <!-- الروابط بعد تسجيل الدخول -->
        <a class="nav-link px-3" href="/booking_project/pages/dashboard.php" style="color: rgba(255,255,255,0.95);">Dashboard</a>
        <a class="nav-link px-3" href="/booking_project/pages/logout.php" style="color: rgba(255,255,255,0.95);">Logout</a>
    <?php else: ?>
        <!-- الروابط قبل تسجيل الدخول -->
        <a class="nav-link px-3" href="/booking_project/pages/signup.php" style="color: rgba(255,255,255,0.95);">Create Account</a>
        <a class="nav-link px-3" href="/booking_project/pages/signin.php" style="color: rgba(255,255,255,0.95);">Sign In</a>
    <?php endif; ?>
</div>
        </div>
    </nav>

    <!-- بداية الحاوية الرئيسية للمحتوى اللي بيقفلها الـ footer بعدين -->
    <div class="container">
