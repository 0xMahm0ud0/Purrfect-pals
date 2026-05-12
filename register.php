<?php
require_once 'php/db.php';
if (isLoggedIn()) redirect('dashboard.php');
$pageTitle = 'Register - Purrfect Pals';
include 'partials/header.php';
?>

<div class="container my-5">
    <div class="card shadow-sm mx-auto" style="max-width:450px;">
        <div class="card-body p-4">
            <h3 class="text-center mb-4">📝 Create an Account</h3>
            <form action="php/register.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">👤 Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">📧 Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">🔒 Password (min 6 chars)</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">🔒 Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-pink text-white w-100 py-2">Register →</button>
                <p class="text-center mt-3 mb-0">
                    Already have an account? <a href="login.php">Login here</a>
                </p>
            </form>
        </div>
    </div>
</div>

<?php include 'partials/footer.php'; ?>
