<?php

class User {
    private $db;


    public function __construct($conn) {
        $this->db = $conn;
    }


    public function register($username, $email, $password) {
        try {

        $hashed_pass = password_hash($password, PASSWORD_DEFAULT);
            

        $stmt = $this->db->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_pass);


            return $stmt->execute(); 

        } catch (mysqli_sql_exception $e) {

        if ($e->getCode() == 1062) {
                return "exists"; // 
            }
            
            throw $e;
        }
    }

    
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


    public function getUserById($id) {
        $stmt = $this->db->prepare("SELECT id, username, email FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}