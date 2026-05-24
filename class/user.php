<?php

class User {
    private $db;

    // بنمرر الـ $conn للكلاس عند إنشاء الكائن
    public function __construct($conn) {
        $this->db = $conn;
    }

    /**
     * ميثود تسجيل مستخدم جديد مع معالجة الأخطاء
     */
    public function register($username, $email, $password) {
        try {
            // 1. تشفير الباسورد
            $hashed_pass = password_hash($password, PASSWORD_DEFAULT);
            
            // 2. تجهيز الاستعلام
            $stmt = $this->db->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_pass);

            // 3. محاولة التنفيذ
            return $stmt->execute(); 

        } catch (mysqli_sql_exception $e) {
            // 4. فحص نوع الخطأ: إذا كان الإيميل مسجل مسبقاً (رقم الخطأ 1062)
            if ($e->getCode() == 1062) {
                return "exists"; // بنرجع كلمة نميز بيها الخطأ في صفحة الـ Signup
            }
            // لو أي خطأ تاني غير التكرار، نوقفه عشان نعرف المشكلة فين
            throw $e;
        }
    }

    /**
     * ميثود تسجيل الدخول
     */
    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT id, username, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            if (password_verify($password, $user['password'])) {
                return $user; 
            }
        }
        return false;
    }

    /**
     * ميثود لجلب بيانات يوزر بالـ ID
     */
    public function getUserById($id) {
        $stmt = $this->db->prepare("SELECT id, username, email FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}