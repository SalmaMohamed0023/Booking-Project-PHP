<?php

class Booking {
    private $db;

    public function __construct($conn) {
        $this->db = $conn;
    }

    /**
     * ميثود الإضافة (Create)
     */
    public function create($userId, $title, $description, $date) {
        $stmt = $this->db->prepare("INSERT INTO bookings (user_id, title, description, booking_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $userId, $title, $description, $date);
        return $stmt->execute();
    }

    /**
     * ميثود القراءة (Read) - جلب كل حجوزات المستخدم
     */
    public function getUserBookings($userId) {
        $stmt = $this->db->prepare("SELECT * FROM bookings WHERE user_id = ? ORDER BY booking_date ASC");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        return $stmt->get_result();
    }

    /**
     * ميثود جلب حجز واحد (لسهولة التعديل لاحقاً)
     */
    public function getById($id, $userId) {
        $stmt = $this->db->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * ميثود التحديث (Update) - تعديل البيانات والميعاد
     */
    public function update($id, $userId, $title, $description, $date) {
        $stmt = $this->db->prepare("UPDATE bookings SET title = ?, description = ?, booking_date = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("sssii", $title, $description, $date, $id, $userId);
        return $stmt->execute();
    }

    /**
     * ميثود تحديث الحالة فقط (Update Status)
     */
    public function updateStatus($id, $userId, $status) {
        $stmt = $this->db->prepare("UPDATE bookings SET status = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("sii", $status, $id, $userId);
        return $stmt->execute();
    }

    /**
     * ميثود الحذف (Delete)
     */
    public function delete($id, $userId) {
        $stmt = $this->db->prepare("DELETE FROM bookings WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $userId);
        return $stmt->execute();
    }
}
