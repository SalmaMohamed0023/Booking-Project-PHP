<?php
require_once '../init.php';
Authenticate::restrict(); 

// 1. التأكد من وجود ID الحجز في الرابط
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$bookingId = $_GET['id'];
$userId    = $_SESSION['user_id'];

// 2. جلب بيانات الحجز الحالية عشان نعرضها في الفورم (باستخدام الميثود اللي ضفناها في الكلاس)
$booking = $bookingObj->getById($bookingId, $userId);

// لو الحجز مش موجود أو مش بتاع اليوزر ده
if (!$booking) {
    header("Location: dashboard.php");
    exit();
}

// 3. معالجة البيانات لما اليوزر يضغط "Update"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title       = $_POST['title'];
    $description = $_POST['description'];
    $date        = $_POST['booking_date'];

    // نداء ميثود التحديث الشاملة
    if ($bookingObj->update($bookingId, $userId, $title, $description, $date)) {
        header("Location: dashboard.php?msg=updated");
        exit();
    } else {
        $error = "Something went wrong. Please try again.";
    }
}

include 'layout/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="mb-4">Edit Your Appointment</h3>

                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Appointment Title</label>
                            <input type="text" name="title" class="form-control" 
                                   value="<?php echo htmlspecialchars($booking['title']); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3"><?php echo htmlspecialchars($booking['description']); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Booking Date</label>
                            <input type="date" name="booking_date" class="form-control" 
                                   value="<?php echo $booking['booking_date']; ?>" required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn text-white" style="background-color: #6ec6ca;">Save Changes</button>
                            <a href="dashboard.php" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>