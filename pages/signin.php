<?php
require_once '../init.php';

// بنعرف الـ VS Code إن المتغيرات دي جاية من ملف init.php الرئيسي
global $database, $conn;

// كخطوة أمان إضافية للتأكد من القيمة
if (isset($database) && !isset($conn)) {
    $conn = $database->conn;
}

include 'layout/header.php';

// هنا الخط الأصفر المتعرج تحت $conn هيختفي تماماً
$userObj = new User($conn);

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $user = $userObj->login($email, $pass);

    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        
        header("Location: dashboard.php");
        exit();
    } else {
        $message = "Invalid Email or Password!";
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            
            <?php if(isset($_GET['doneRegister'])): ?>
                <div class="alert alert-success">Registration successful! Please Sign in.</div>
            <?php endif; ?>

            <?php if($message): ?>
                <div class="alert alert-danger"><?php echo $message; ?></div>
            <?php endif; ?>

            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <h3 class="card-title text-center mb-4">Sign In</h3>
                    
                    <form method="POST" action="signin.php">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button type="submit" class="btn w-100 text-white" style="background-color: #6ec6ca; border: none; padding: 10px;">
                            Sign in
                        </button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <p>Don't have an account? <a href="signup.php" style="color: #6ec6ca;">Register here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

