<?php
require_once "admin_auth.php";
require_once "db.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Invalid student ID.");
}

$id = (int) $_GET["id"];
$message = "";

// Update student information
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $student_id = trim($_POST["student_id"]);
    $department = trim($_POST["department"]);

    $stmt = $conn->prepare(
        "UPDATE students
         SET full_name = ?, email = ?, student_id = ?, department = ?
         WHERE id = ?"
    );

    $stmt->bind_param(
        "ssssi",
        $full_name,
        $email,
        $student_id,
        $department,
        $id
    );

    if ($stmt->execute()) {
        header("Location: student_management.php");
        exit();
    } else {
        $message = "Update failed. Please check the information.";
    }
}

// Get existing student information
$stmt = $conn->prepare(
    "SELECT full_name, email, student_id, department
     FROM students WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$student = $result->fetch_assoc();

if (!$student) {
    die("Student not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Student | UMS</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f6fb;
    margin: 0;
    padding: 30px 15px;
    color: #26334a;
}

.container {
    max-width: 600px;
    margin: 30px auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,.06);
}

h2 {
    margin-top: 0;
}

p {
    color: #8491a5;
}

label {
    display: block;
    margin: 17px 0 7px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 12px;
    border: 1px solid #dce2ec;
    border-radius: 7px;
    font-size: 15px;
}

button, .back {
    display: inline-block;
    margin-top: 22px;
    padding: 12px 18px;
    border: none;
    border-radius: 7px;
    background: #245fbd;
    color: white;
    text-decoration: none;
    cursor: pointer;
    font-size: 15px;
}

.back {
    background: #64748b;
    margin-left: 8px;
}

.error {
    color: #c62828;
}
</style>
</head>

<body>

<div class="container">

    <h2>Edit Student</h2>
    <p>Update the student's information below.</p>

    <?php if ($message): ?>
        <p class="error">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <label>Full Name</label>
        <input type="text" name="full_name"
        value="<?php echo htmlspecialchars($student["full_name"]); ?>"
        required>

        <label>Email</label>
        <input type="email" name="email"
        value="<?php echo htmlspecialchars($student["email"]); ?>"
        required>

        <label>Student ID</label>
        <input type="text" name="student_id"
        value="<?php echo htmlspecialchars($student["student_id"]); ?>"
        required>

        <label>Department</label>
        <input type="text" name="department"
        value="<?php echo htmlspecialchars($student["department"]); ?>"
        required>

        <button type="submit">Update Student</button>

        <a href="student_management.php" class="back">
            Cancel
        </a>

    </form>

</div>

</body>
</html>