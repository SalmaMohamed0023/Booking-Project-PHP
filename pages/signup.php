<?php
require_once '../init.php'; 

$message = "";
$messageType = "danger"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password'];

    if ($pass !== $confirm_pass) {
        $message = "Error: Passwords do not match!";
    } else {
        $result = $userObj->register($user, $email, $pass);

        if ($result === true) {
            header("Location: signin.php?doneRegister=1");
            exit();
        } elseif ($result === "exists") {
            $message = "This email is already registered. Please try to Sign in.";
        } else {
            $message = "An unexpected error occurred. Please try again later.";
        }
    }
}

include 'layout/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            <?php echo Alert::display($message, $messageType); ?>

            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <h3 class="card-title text-center mb-4">Create New Account</h3>
                    
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="example@domain.com" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
                        </div>
                        
                        <button type="submit" class="btn w-100 text-white" style="background-color: #6ec6ca; border: none; padding: 10px; font-weight: bold;">
                            Register Now
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <p class="small text-muted">Already have an account? <a href="signin.php" style="color: #6ec6ca;">Sign In</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




