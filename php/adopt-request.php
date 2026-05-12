<?php
require_once 'db.php';
if (!isLoggedIn()) redirect('../login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../adopt.php');
}

// Collect + clean POST data
$user_id       = $_SESSION['user_id'];
$cat_id        = intval(isset($_POST['cat_id']) ? $_POST['cat_id'] : 0);
$fullname      = clean(isset($_POST['fullname'])      ? $_POST['fullname']      : '');
$email         = clean(isset($_POST['email'])         ? $_POST['email']         : '');
$phone         = clean(isset($_POST['phone'])         ? $_POST['phone']         : '');
$address       = clean(isset($_POST['address'])       ? $_POST['address']       : '');
$other_pets    = clean(isset($_POST['other_pets'])    ? $_POST['other_pets']    : '');
$pet_details   = clean(isset($_POST['pet_details'])   ? $_POST['pet_details']   : '');
$has_children  = clean(isset($_POST['has_children'])  ? $_POST['has_children']  : '');
$children_ages = clean(isset($_POST['children_ages']) ? $_POST['children_ages'] : '');
$home_type     = clean(isset($_POST['home_type'])     ? $_POST['home_type']     : '');
$landlord_info = clean(isset($_POST['landlord_info']) ? $_POST['landlord_info'] : '');
$reason        = clean(isset($_POST['reason'])        ? $_POST['reason']        : '');

// Make sure the cat is still available
$cat = getCatById($cat_id);
if (!$cat) {
    $_SESSION['error'] = 'Selected cat is not available for adoption.';
    redirect('../adopt.php');
}

// Insert the application
$sql = 'INSERT INTO adoptions
        (user_id, cat_id, fullname, email, phone, address,
         other_pets, pet_details, has_children, children_ages,
         home_type, landlord_info, reason)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)';
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param(
    $stmt, 'iisssssssssss',
    $user_id, $cat_id, $fullname, $email, $phone, $address,
    $other_pets, $pet_details, $has_children, $children_ages,
    $home_type, $landlord_info, $reason
);

if (mysqli_stmt_execute($stmt)) {
    // Mark the cat as adopted so nobody else can apply
    $upd = mysqli_prepare($conn, "UPDATE cats SET status = 'adopted' WHERE id = ?");
    mysqli_stmt_bind_param($upd, 'i', $cat_id);
    mysqli_stmt_execute($upd);

    $_SESSION['success'] = 'Application submitted! We will contact you soon.';
    redirect('../dashboard.php');
} else {
    $_SESSION['error'] = 'Failed to submit your application. Please try again.';
    redirect('../adopt.php');
}
?>
