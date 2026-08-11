<?php
session_start();
include_once('../dbConnection.php');

if(isset($_POST['CheckLogemail'])) {

    $adminLogEmail = isset($_POST['adminLogEmail']) ? trim($_POST['adminLogEmail']) : '';
    $adminLogPass  = isset($_POST['adminLogPass']) ? trim($_POST['adminLogPass']) : '';

    if($adminLogEmail == "" || $adminLogPass == "") {
        echo 0;
        exit;
    }

    // Convert email to lowercase to match consistently
    $adminLogEmailLower = strtolower($adminLogEmail);

    // ✅ Prepared statement
    $stmt = $conn->prepare("SELECT admin_email, admin_pass FROM admin WHERE LOWER(admin_email) = ? AND admin_pass = ?");
    $stmt->bind_param("ss", $adminLogEmailLower, $adminLogPass);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $_SESSION['is_admin_login'] = true;
        $_SESSION['adminLogEmail'] = $adminLogEmailLower; // always store lowercase email in session
        echo 1; // success
        exit;
    } else {
        echo 0; // fail
        exit;
    }

    $stmt->close();
    $conn->close();
}
?>


