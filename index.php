<?php
// استدعاء ملف الـ init لضمان قراءة السيشن والـ Navbar
require_once 'init.php'; 
include 'pages/layout/header.php';
?>

<!-- قسم الترحيب الرئيسي (Hero Section) -->
<div class="container text-center my-5 py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <h1 class="display-4 fw-bold mb-3" style="color: #2c3e50;">Welcome to Ehgezhaa</h1>
            <p class="lead text-muted mb-4">The easiest system to manage your bookings and track your activity seamlessly.</p>
            
            <?php if (!isset($_SESSION['user_id'])): ?>
                <p class="text-secondary mb-4">Get started by creating a new account or logging in.</p>
<a href="pages/signup.php" class="btn text-white btn-lg px-4 py-2 shadow-sm" style="background-color: #6ec6ca; border: none; font-weight: 500;">
    Get Started - Sign Up
</a>
                </a>
            <?php else: ?>
                <p class="text-success mb-4">You are currently logged in!</p>
<a href="pages/dashboard.php" class="btn text-white btn-lg px-4 py-2 shadow-sm" style="background-color: #6ec6ca; border: none; font-weight: 500;">                    Go to Dashboard
                </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<hr class="my-5 text-muted opacity-25">

<!-- قسم المميزات الجديد (Features Section) اللي هيملى الفراغ بشكل شيك -->
<div class="container pb-5">
    <h2 class="text-center mb-5 fw-bold" style="color: #2c3e50;">Why Choose Ehgezhaa?</h2>
    
    <div class="row g-4 text-center">
        <!-- الميزة الأولى -->
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-4 bg-white rounded-3">
                <div class="card-body">
                    <!-- أيقونة بسيطة بالـ CSS -->
                    <div class="mb-3 d-inline-block rounded-circle p-3" style="background-color: rgba(110, 198, 202, 0.1); color: #6ec6ca;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-calendar-check" viewBox="0 0 16 16">
                            <path d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
                            <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
                        </svg>
                    </div>
                    <h5 class="card-title fw-bold mb-2">Easy Booking</h5>
                    <p class="card-text text-muted small">Book your appointments in less than a minute with our simplified and intuitive user interface.</p>
                </div>
            </div>
        </div>

        <!-- Mيزة الثانية -->
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-4 bg-white rounded-3">
                <div class="card-body">
                    <div class="mb-3 d-inline-block rounded-circle p-3" style="background-color: rgba(110, 198, 202, 0.1); color: #6ec6ca;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-shield-lock" viewBox="0 0 16 16">
                            <path d="M5.338 1.59a61.44 61.44 0 0 0-2.837.856.481.481 0 0 0-.328.39c-.554 4.117.724 7.23 2.474 9.317a10.518 10.518 0 0 0 2.254 2.14a.243.243 0 0 0 .243 0 10.512 10.512 0 0 0 2.254-2.14c1.75-2.087 3.028-5.2 2.474-9.317a.48.48 0 0 0-.328-.39 61.532 61.532 0 0 0-2.837-.856.481.481 0 0 0-.312 0zm2.8 1.17c1.6.444 3.127.852 4.454 1.225.434 4.107-.452 6.818-1.93 8.58a8.52 8.52 0 0 1-1.664 1.578 8.52 8.52 0 0 1-1.664-1.578c-1.477-1.762-2.364-4.473-1.93-8.58 1.327-.373 2.854-.78 4.454-1.224z"/>
                            <path d="M9.5 6a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm-1 3a2 2 0 0 1 2 2v.5a.5.5 0 0 1-1 0v-.5a1 1 0 0 0-1-1h-1a1 1 0 0 0-1 1v.5a.5.5 0 0 1-1 0v-.5a2 2 0 0 1 2-2h1z"/>
                        </svg>
                    </div>
                    <h5 class="card-title fw-bold mb-2">Secure Accounts</h5>
                    <p class="card-text text-muted small">Your data is safe with us. We use advanced secure hashing to protect passwords and sessions.</p>
                </div>
            </div>
        </div>

        <!-- الميزة الثالثة -->
        <div class="col-md-4">
            <div class="card h-100 border-0 shadow-sm p-4 bg-white rounded-3">
                <div class="card-body">
                    <div class="mb-3 d-inline-block rounded-circle p-3" style="background-color: rgba(110, 198, 202, 0.1); color: #6ec6ca;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-speedometer2" viewBox="0 0 16 16">
                            <path d="M8 4a.5.5 0 0 1 .5.5V6a.5.5 0 0 1-1 0V4.5A.5.5 0 0 1 8 4zM3.732 5.732a.5.5 0 0 1 .707 0l.915.914a.5.5 0 1 1-.708.708l-.914-.915a.5.5 0 0 1 0-.707zM2 10a.5.5 0 0 1 .5-.5h1.586a.5.5 0 0 1 0 1H2.5A.5.5 0 0 1 2 10zm9.5 0a.5.5 0 0 1 .5-.5h1.5a.5.5 0 0 1 0 1H12a.5.5 0 0 1-.5-.5zm-7-5.5a.5.5 0 0 1 0 .708l-.915.914a.5.5 0 1 1-.708-.708l.914-.915a.5.5 0 0 1 .707 0zm8.616 1.184a.5.5 0 0 1 .707 0l.914.915a.5.5 0 1 1-.707.708l-.915-.914a.5.5 0 0 1 0-.708zM10 12a2 2 0 1 1-4 0 2 2 0 0 1 4 0z"/>
                        </svg>
                    </div>
                    <h5 class="card-title fw-bold mb-2">Live Tracking</h5>
                    <p class="card-text text-muted small">Monitor your dashboard dynamically. Edit, view, or cancel your bookings efficiently at any time.</p>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>