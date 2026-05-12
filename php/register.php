<?php
require_once 'db.php';
if (isLoggedIn()) redirect('../index.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean($_POST['username']);
    $email = clean($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (empty($username) || empty($email) || empty($password)) {
        $_SESSION['error'] = 'Please fill in all fields';
        redirect('../register.php');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Invalid email address';
        redirect('../register.php');
    }
    if (strlen($password) < 6) {
        $_SESSION['error'] = 'Password must be at least 6 characters';
        redirect('../register.php');
    }
    if ($password !== $confirm) {
        $_SESSION['error'] = 'Passwords do not match';
        redirect('../register.php');
    }

    $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? OR username = ?");
    mysqli_stmt_bind_param($stmt, "ss", $email, $username);
    mysqli_stmt_execute($stmt);
    $existing = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($existing) {
        $_SESSION['error'] = 'Username or email already exists';
        redirect('../register.php');
    }

    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashed);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['user_id'] = mysqli_insert_id($conn);
        $_SESSION['username'] = $username;
        redirect('../index.php');
    } else {
        $_SESSION['error'] = 'Registration failed';
        redirect('../register.php');
    }
}
?>
