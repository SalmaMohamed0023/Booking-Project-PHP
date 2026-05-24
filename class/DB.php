<?php

class DB {
    public $conn;

    public function __construct() {
        $this->conn = new mysqli("localhost", "root", "", "booking_project");

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }
}