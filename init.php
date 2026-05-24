<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('ROOT_PATH', __DIR__);

require_once ROOT_PATH . '/class/db.php';
require_once ROOT_PATH . '/class/user.php';
require_once ROOT_PATH . '/class/Alert.php';
require_once ROOT_PATH . '/class/Authenticate.php';
require_once ROOT_PATH . '/class/Booking.php';

$database = new DB(); 
$conn = $database->conn; 

$userObj    = new User($conn); 
$bookingObj = new Booking($conn);