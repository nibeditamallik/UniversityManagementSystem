<?php
require_once "admin_auth.php";
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: student_management.php");
    exit();
}

if (!isset($_POST["id"]) || !is_numeric($_POST["id"])) {
    die("Invalid student ID.");
}

$id = (int) $_POST["id"];

$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: student_management.php");
    exit();
} else {
    echo "Unable to delete student.";
}
?>