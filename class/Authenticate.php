<?php

class Authenticate {


    public static function restrict() {

        if (!isset($_SESSION['user_id'])) {
            header("Location: signin.php");
            exit();
        }
    }

    
    public static function redirectIfLoggedIn() {
        if (isset($_SESSION['user_id'])) {
            header("Location: dashboard.php");
            exit();
        }
    }
}