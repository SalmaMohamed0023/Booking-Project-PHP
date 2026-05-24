<?php
require_once '../init.php';
Authenticate::restrict();

if (isset($_GET['id'])) {
    $id     = $_GET['id'];
    $userId = $_SESSION['user_id'];

    if ($bookingObj->delete($id, $userId)) {
        header("Location: dashboard.php?msg=deleted");
        exit();
    } else {
        echo "Error deleting booking";
    }
}