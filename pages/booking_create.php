<?php
require_once '../init.php';

// حماية الصفحة: لازم يكون مسجل دخول
Authenticate::restrict();

$message = "";
$messageType = "danger";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title       = $_POST['title'];
    $description = $_POST['description'];
    $date        = $_POST['booking_date'];
    $userId      = $_SESSION['user_id']; // بناخد الـ ID من السيسشن أوتوماتيك

    if ($bookingObj->create($userId, $title, $description, $date)) {
        $message = "Success! Your appointment has been booked.";
        $messageType = "success";
    } else {
        $message = "Error! Something went wrong, please try again.";
    }
}

include 'layout/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <?php echo Alert::display($message, $messageType); ?>

            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <h3 class="mb-4">Book a New Appointment</h3>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Appointment Title</label>
                            <input type="text" name="title" class="form-control" placeholder="e.g., Dental Checkup" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description (Optional)</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Tell us more..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Preferred Date</label>
                            <input type="date" name="booking_date" class="form-control" required>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn text-white" style="background-color: #6ec6ca;">Confirm Booking</button>
                            <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>