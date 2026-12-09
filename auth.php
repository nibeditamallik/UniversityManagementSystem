<?php

// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check whether student is logged in
if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit();
}

// Connect to database
require_once "db.php";

// Check verification status from MySQL
$student_id = $_SESSION["student_id"];

$stmt = mysqli_prepare(
    $conn,
    "SELECT is_verified FROM students WHERE id = ? LIMIT 1"
);

if (!$stmt) {
    session_unset();
    session_destroy();

    header("Location: login.php");
    exit();
}

mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Block unverified or deleted accounts
if (!$student || (int)$student["is_verified"] !== 1) {

    session_unset();
    session_destroy();

    header("Location: login.php");
    exit();
}

?>