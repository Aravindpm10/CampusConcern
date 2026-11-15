<?php

session_start();

include "db.php";

$user_id = $_POST['user_id'];
$password = $_POST['password'];

// Check if user_id starts with 'A' (Admin)
if (strpos($user_id, 'A') === 0) {
    $sql = "SELECT * FROM Admin WHERE AdminId = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        header("Location: index.php?error=invalid");
        exit();
    }

    $admin = $result->fetch_assoc();

    if ($password != $admin['Password']) {
        header("Location: index.php?error=invalid");
        exit();
    }

    $_SESSION['admin_id'] = $admin['AdminId'];
    header("Location: admin_welcome.php");
    exit();
// Check if user_id starts with 'S' (Staff)
} elseif (strpos($user_id, 'S') === 0) {
    // Check Staff table
    $sql = "SELECT * FROM Staff WHERE StaffId = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        header("Location: index.php?error=invalid");
        exit();
    }

    $user = $result->fetch_assoc();

    if ($password != $user['Password']) {
        header("Location: index.php?error=invalid");
        exit();
    }

    // Login successful
    $_SESSION['staff_id'] = $user['StaffId'];

    // Check if password is default
    if ($user['Password'] == 'kju@456') {
        header("Location: staff_change_password.php");
        exit();
    } else {
        header("Location: staff_welcome.php");
        exit();
    }
} else {
    // Check Students table
    $sql = "SELECT * FROM Students WHERE StudentId = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        header("Location: index.php?error=invalid");
        exit();
    }

    $user = $result->fetch_assoc();

    if ($password != $user['Password']) {
        header("Location: index.php?error=invalid");
        exit();
    }

    // Login successful
    $_SESSION['student_id'] = $user['StudentId'];

    // Check if password is default
    if ($user['Password'] == 'kjc@123') {
        header("Location: change_password.php");
        exit();
    } else {
        header("Location: welcome.php");
        exit();
    }
}

?>