<?php

class Authenticate {
    
    /**
     * ميثود للتأكد من أن المستخدم مسجل دخول
     * لو مش مسجل دخول، بيحوله فوراً لصفحة الـ Sign In
     */
    public static function restrict() {
        // لو مفيش user_id في السيسشن، يعني مش عامل Login
        if (!isset($_SESSION['user_id'])) {
            header("Location: signin.php");
            exit();
        }
    }

    /**
     * ميثود اختيارية: لو اليوزر عامل Login بالفعل وحاول يفتح صفحة الـ Sign up
     * بنرجعه للـ Dashboard عشان ميسجلش تاني وهو جوه
     */
    public static function redirectIfLoggedIn() {
        if (isset($_SESSION['user_id'])) {
            header("Location: dashboard.php");
            exit();
        }
    }
}