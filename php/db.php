<?php
// Database connection + helper functions
// Used by every page in the project

$db_host = 'localhost';
$db_user = 'mahmoud';
$db_pass = '0xMahm0ud@';
$db_name = 'purrfect_pals';

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// trim() removes spaces from start/end of user input
function clean($data) {
    return trim($data);
}

// send the browser to another URL and stop execution
function redirect($url) {
    header("Location: $url");
    exit();
}

// true when the current session belongs to a user
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}


// fetch the row of the logged-in user (or null)
function getCurrentUser() {
    global $conn;
    if (!isLoggedIn()) return null;
    $stmt = mysqli_prepare($conn, 'SELECT id, username, email FROM users WHERE id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $_SESSION['user_id']);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}


// list every cat currently available for adoption
function getAllCats() {
    global $conn;
    $sql = "SELECT * FROM cats WHERE status = 'available' ORDER BY id DESC";
    return mysqli_fetch_all(mysqli_query($conn, $sql), MYSQLI_ASSOC);
}

// fetch a single available cat by id
function getCatById($id) {
    global $conn;
    $stmt = mysqli_prepare($conn, "SELECT * FROM cats WHERE id = ? AND status = 'available'");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}


// every application the user submitted (with cat info)
function getUserAdoptions($user_id) {
    global $conn;
    $sql  = 'SELECT a.*, c.name AS cat_name, c.age, c.image
             FROM adoptions a
             JOIN cats c ON a.cat_id = c.id
             WHERE a.user_id = ?
             ORDER BY a.application_date DESC';
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}
?>
