<?php
// 1. استدعاء المحرك الرئيسي للمشروع (الجلسات، قاعدة البيانات، الكلاسات)
require_once '../init.php';

// 2. حماية الصفحة: لو مفيش جلسة دخول (Session) يرجعه فوراً لصفحة الدخول
Authenticate::restrict(); 

// 3. جلب بيانات الحجوزات الخاصة بالمستخدم الحالي من قاعدة البيانات
$userId = $_SESSION['user_id'];
$myBookings = $bookingObj->getUserBookings($userId);

// 4. استدعاء الهيدر (Bootstrap, CSS, Navbar)
include 'layout/header.php';
?>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            
            <?php if(isset($_GET['msg'])): ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <strong>Success!</strong> Operation completed successfully.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-5">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="mb-1">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>! 👋</h2>
                            <p class="text-muted">Manage your appointments at Ehgezhaa Website.</p>
                        </div>
                        <a href="booking_create.php" class="btn text-white px-4" style="background-color: #6ec6ca;">
                            + Book New Appointment
                        </a>
                    </div>
                    
                    <hr>

                    <div class="mt-4">
                        <h4 class="mb-3">Your Appointments:</h4>

                        <div class="table-responsive mt-3">
                            <table class="table table-hover border align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Title</th>
                                        <th>Date</th>
                                        <th>Description</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($myBookings && $myBookings->num_rows > 0): ?>
                                        <?php while($row = $myBookings->fetch_assoc()): ?>
                                            <tr>
                                                <td><strong><?php echo htmlspecialchars($row['title']); ?></strong></td>
                                                <td><span class="badge bg-light text-dark border"><?php echo $row['booking_date']; ?></span></td>
                                                <td class="text-muted"><?php echo htmlspecialchars($row['description']); ?></td>
                                                <td class="text-center">
                                                    <div class="d-flex gap-2 justify-content-center">
                                                        <a href="booking_edit.php?id=<?php echo $row['id']; ?>" 
                                                           class="btn btn-sm btn-outline-info">Edit</a>
                                                        
                                                        
                                                        <a href="booking_delete.php?id=<?php echo $row['id']; ?>" 
                                                           class="btn btn-sm btn-outline-danger"
                                                           onclick="return confirm('Warning: This will delete the record permanently. Proceed?')">Delete</a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="4" class="text-center p-5">
                                                <div class="text-muted">
                                                    <i class="bi bi-calendar-x" style="font-size: 2rem;"></i>
                                                    <p class="mt-2">No appointments found. Start by booking your first one!</p>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="mt-4 text-end">
                            <a href="logout.php" class="btn btn-sm btn-outline-secondary">Logout Safely</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>

