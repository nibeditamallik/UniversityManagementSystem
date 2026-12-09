<?php
require_once "auth.php";
require_once "db.php";

$message = "";
$message_type = "";

$event_id = intval($_GET["id"] ?? $_POST["event_id"] ?? 0);

// Get logged-in student's account ID
$login_id = $_SESSION["student_id"];

// Get Event Information
$stmt = $conn->prepare(
    "SELECT * FROM campus_events WHERE id = ? LIMIT 1"
);

$stmt->bind_param("i", $event_id);
$stmt->execute();

$event = $stmt->get_result()->fetch_assoc();

if (!$event) {
    die("Event not found.");
}

// Get logged-in student's actual Student ID
$student_stmt = $conn->prepare(
    "SELECT student_id FROM students WHERE id = ? LIMIT 1"
);

$student_stmt->bind_param("i", $login_id);
$student_stmt->execute();

$logged_student = $student_stmt->get_result()->fetch_assoc();

if (!$logged_student) {
    die("Student account not found.");
}

$logged_student_id = $logged_student["student_id"];

// Check registration date
$today = date("Y-m-d");

$registration_open =
    $event["registration_status"] == "Open" &&
    (empty($event["registration_start"]) ||
    $event["registration_start"] <= $today) &&
    (empty($event["registration_deadline"]) ||
    $event["registration_deadline"] >= $today);

// Form values
$name = trim($_POST["student_name"] ?? "");
$sid = trim($_POST["student_id"] ?? "");
$email = trim($_POST["email"] ?? "");
$department = trim($_POST["department"] ?? "");
$phone = trim($_POST["phone"] ?? "");

// Find this logged-in student's registration for this event
function getRegistration($conn, $event_id, $sid) {

    $stmt = $conn->prepare(
        "SELECT * FROM event_registrations
         WHERE event_id = ? AND student_id = ?
         LIMIT 1"
    );

    $stmt->bind_param("is", $event_id, $sid);
    $stmt->execute();

    return $stmt->get_result()->fetch_assoc();
}

// Check existing registration using logged-in student's ID
$existing_registration = getRegistration(
    $conn,
    $event_id,
    $logged_student_id
);

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!$registration_open) {

        $message = "Registration is currently closed.";
        $message_type = "error";

    } elseif (
        empty($name) ||
        empty($sid) ||
        empty($email) ||
        empty($department) ||
        empty($phone)
    ) {

        $message = "Please fill in all fields.";
        $message_type = "error";

    } elseif ($sid !== $logged_student_id) {

        $message = "Please enter your own Student ID.";
        $message_type = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "error";

    } elseif (!preg_match('/^[0-9+ -]{10,20}$/', $phone)) {

        $message = "Please enter a valid phone number.";
        $message_type = "error";

    } else {

        // Check duplicate for this event only
        $existing_registration = getRegistration(
            $conn,
            $event_id,
            $logged_student_id
        );

        if ($existing_registration) {

            $message = "You have already registered for this event!";
            $message_type = "error";

        } else {

            // Default registration status
            $status = "Pending";

            // Insert registration
            $insert = $conn->prepare(
                "INSERT INTO event_registrations
                (event_id, student_id, student_name,
                 department, email, phone, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $insert->bind_param(
                "issssss",
                $event_id,
                $logged_student_id,
                $name,
                $department,
                $email,
                $phone,
                $status
            );

            if ($insert->execute()) {

                $message = "Registration submitted successfully!";
                $message_type = "success";

            } else {

                $message = "Registration failed. Please try again.";
                $message_type = "error";
            }
        }
    }

    // Refresh registration information
    $existing_registration = getRegistration(
        $conn,
        $event_id,
        $logged_student_id
    );
}

// Determine current status
$status_text = "";
$status_class = "";

if ($existing_registration) {

    $current_status = strtolower(
        trim($existing_registration["status"])
    );

    if ($current_status == "approved") {

        $status_text = "Approved";
        $status_class = "approved";

    } elseif ($current_status == "rejected") {

        $status_text = "Rejected";
        $status_class = "rejected";

    } else {

        $status_text = "Pending";
        $status_class = "pending";
    }
}

// If already registered, show the saved information in the form
if ($existing_registration) {

    $name = $existing_registration["student_name"];
    $sid = $existing_registration["student_id"];
    $email = $existing_registration["email"];
    $department = $existing_registration["department"];
    $phone = $existing_registration["phone"];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Event Registration | UMS</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 30px 15px;
    font-family: Arial, sans-serif;
    background: #f1f5f9;
    color: #1e293b;
}

.container {
    max-width: 750px;
    margin: auto;
    padding: 35px;
    background: white;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
}

h1 {
    text-align: center;
    color: #1e3a8a;
}

.subtitle {
    text-align: center;
    color: #64748b;
    margin-bottom: 30px;
}

.event-box {
    background: #eff6ff;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 25px;
}

.event-box h2 {
    color: #2563eb;
}

.event-box p {
    margin: 8px 0;
}

.form-group {
    margin-bottom: 18px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
}

.form-group input {
    width: 100%;
    padding: 13px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 15px;
    outline: none;
}

.form-group input:focus {
    border-color: #2563eb;
}

button {
    width: 100%;
    padding: 14px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    background: #1d4ed8;
}

.message {
    padding: 18px;
    margin: 20px 0;
    border-radius: 8px;
}

.success {
    background: #dcfce7;
    color: #166534;
}

.error {
    background: #fee2e2;
    color: #991b1b;
}

.message p {
    margin: 10px 0;
}

.status-box {
    margin-top: 30px;
    padding: 25px;
    border-radius: 12px;
    text-align: center;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
}

.status-box h2 {
    margin-top: 0;
    color: #1e3a8a;
}

.status {
    display: inline-block;
    padding: 10px 25px;
    border-radius: 30px;
    font-weight: bold;
    font-size: 17px;
}

.pending {
    background: #fef3c7;
    color: #92400e;
}

.approved {
    background: #dcfce7;
    color: #166534;
}

.rejected {
    background: #fee2e2;
    color: #991b1b;
}

.no-status {
    color: #64748b;
}

.back {
    display: block;
    text-align: center;
    margin-top: 25px;
    color: #2563eb;
    text-decoration: none;
}

</style>

</head>

<body>

<div class="container">

<h1>Event Registration</h1>

<p class="subtitle">
Register for your university event
</p>

<!-- Event Information -->

<div class="event-box">

<h2>
<?php echo htmlspecialchars($event["event_title"]); ?>
</h2>

<p>
<strong>Date:</strong>
<?php echo htmlspecialchars($event["event_date"] ?? ""); ?>
</p>

<p>
<strong>Time:</strong>
<?php echo htmlspecialchars($event["event_time"] ?? ""); ?>
</p>

<p>
<strong>Location:</strong>
<?php echo htmlspecialchars($event["event_location"] ?? ""); ?>
</p>

</div>

<!-- Success or Error Message -->

<?php if ($message): ?>

<div class="message <?php echo $message_type; ?>">

<strong>
<?php echo htmlspecialchars($message); ?>
</strong>

<?php if ($existing_registration): ?>

<p>
<strong>Student Name:</strong>
<?php echo htmlspecialchars($existing_registration["student_name"]); ?>
</p>

<p>
<strong>Student ID:</strong>
<?php echo htmlspecialchars($existing_registration["student_id"]); ?>
</p>

<p>
<strong>Email:</strong>
<?php echo htmlspecialchars($existing_registration["email"]); ?>
</p>

<p>
<strong>Department:</strong>
<?php echo htmlspecialchars($existing_registration["department"]); ?>
</p>

<p>
<strong>Phone Number:</strong>
<?php echo htmlspecialchars($existing_registration["phone"]); ?>
</p>

<?php endif; ?>

</div>

<?php endif; ?>

<!-- Registration Form: Always Visible When Open -->

<?php if ($registration_open): ?>

<form method="POST">

<input type="hidden"
name="event_id"
value="<?php echo $event_id; ?>">

<div class="form-group">

<label>Student Name</label>

<input type="text"
name="student_name"
value="<?php echo htmlspecialchars($name); ?>"
placeholder="Enter your name"
required>

</div>

<div class="form-group">

<label>Student ID</label>

<input type="text"
name="student_id"
value="<?php echo htmlspecialchars($sid); ?>"
placeholder="Enter your Student ID"
required>

</div>

<div class="form-group">

<label>Email</label>

<input type="email"
name="email"
value="<?php echo htmlspecialchars($email); ?>"
placeholder="Enter your email"
required>

</div>

<div class="form-group">

<label>Department</label>

<input type="text"
name="department"
value="<?php echo htmlspecialchars($department); ?>"
placeholder="Enter your department"
required>

</div>

<div class="form-group">

<label>Phone Number</label>

<input type="tel"
name="phone"
value="<?php echo htmlspecialchars($phone); ?>"
placeholder="Enter your phone number"
pattern="[0-9+ -]{10,20}"
required>

</div>

<button type="submit">
Submit Registration
</button>

</form>

<?php else: ?>

<div class="message error">
Registration is currently closed.
</div>

<?php endif; ?>

<!-- Registration Status -->

<div class="status-box">

<h2>Your Registration Status</h2>

<?php if ($existing_registration): ?>

<p>
<strong>Student Name:</strong>
<?php echo htmlspecialchars($existing_registration["student_name"]); ?>
</p>

<p>
<strong>Student ID:</strong>
<?php echo htmlspecialchars($existing_registration["student_id"]); ?>
</p>

<p>
<strong>Email:</strong>
<?php echo htmlspecialchars($existing_registration["email"]); ?>
</p>

<p>
<strong>Department:</strong>
<?php echo htmlspecialchars($existing_registration["department"]); ?>
</p>

<p>
<strong>Phone Number:</strong>
<?php echo htmlspecialchars($existing_registration["phone"]); ?>
</p>

<div class="status <?php echo $status_class; ?>">
<?php echo htmlspecialchars($status_text); ?>
</div>

<?php if ($status_text == "Pending"): ?>

<p>Your registration is waiting for admin approval.</p>

<?php elseif ($status_text == "Approved"): ?>

<p>Congratulations! Your registration has been approved.</p>

<?php else: ?>

<p>Sorry, your registration has been rejected.</p>

<?php endif; ?>

<?php else: ?>

<p class="no-status">
You have not registered for this event yet.
</p>

<?php endif; ?>

</div>

<a class="back"
href="event_details.php?id=<?php echo $event_id; ?>">
← Back to Event Details
</a>

</div>

</body>
</html>