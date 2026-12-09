<?php
require_once "auth.php";
require_once "db.php";

$message = "";
$error = "";

/* Club names */
$clubSlugs = [
    "programming" => "Computer & Programming Club",
    "cultural" => "Cultural Club",
    "environment" => "Environment Club",
    "sports" => "Sports Club"
];

$clubInput = trim($_GET["club"] ?? $_POST["club_name"] ?? "");
$club = $clubSlugs[$clubInput] ?? $clubInput;

if (!in_array($club, array_values($clubSlugs), true)) {
    die("Invalid Club Selected!");
}

/* Logged-in student's account ID */
$login_id = $_SESSION["student_id"];

/* Get the actual Student ID of the logged-in account */
$studentStmt = $conn->prepare(
    "SELECT student_id FROM students WHERE id = ? LIMIT 1"
);
$studentStmt->bind_param("i", $login_id);
$studentStmt->execute();

$studentAccount = $studentStmt->get_result()->fetch_assoc();
$studentStmt->close();

if (!$studentAccount) {
    die("Student account not found.");
}

$accountStudentId = $studentAccount["student_id"];

/* Check club registration status */
$stmt = $conn->prepare(
    "SELECT registration_status
     FROM campus_clubs
     WHERE club_name = ?
     LIMIT 1"
);
$stmt->bind_param("s", $club);
$stmt->execute();

$clubInfo = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$clubInfo) {
    die("Club not found.");
}

$registrationOpen = ($clubInfo["registration_status"] === "Open");

/* Form values */
$name = trim($_POST["student_name"] ?? "");
$student_id = trim($_POST["student_id"] ?? "");
$department = trim($_POST["department"] ?? "");
$email = trim($_POST["email"] ?? "");
$phone = trim($_POST["phone"] ?? "");
$reason = trim($_POST["reason"] ?? "");

/* Get registration for this student and this club */
function getClubRegistration($conn, $club, $studentId)
{
    $stmt = $conn->prepare(
        "SELECT *
         FROM club_registrations
         WHERE club_name = ? AND student_id = ?
         LIMIT 1"
    );

    $stmt->bind_param("ss", $club, $studentId);
    $stmt->execute();

    $registration = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $registration;
}

/* Status lookup is based on logged-in account */
$existingRegistration = getClubRegistration(
    $conn,
    $club,
    $accountStudentId
);

/* Handle form submission */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["register"])) {

    if (!$registrationOpen) {

        $error = "Registration is currently closed.";

    } elseif (
        $name === "" ||
        $student_id === "" ||
        $department === "" ||
        $email === "" ||
        $phone === "" ||
        $reason === ""
    ) {

        $error = "Please fill in all fields.";

    } elseif ($student_id !== $accountStudentId) {

        $error = "Please enter your own Student ID.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (!preg_match('/^[0-9+ -]{10,20}$/', $phone)) {

        $error = "Please enter a valid phone number.";

    } else {

        /* Check duplicate for this club only */
        $existingRegistration = getClubRegistration(
            $conn,
            $club,
            $accountStudentId
        );

        if ($existingRegistration) {

            $error = "You have already registered for this club.";

        } else {

            $status = "Pending";

            $insert = $conn->prepare(
                "INSERT INTO club_registrations
                (club_name, student_name, student_id, department,
                 email, phone, reason, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $insert->bind_param(
                "ssssssss",
                $club,
                $name,
                $accountStudentId,
                $department,
                $email,
                $phone,
                $reason,
                $status
            );

            if ($insert->execute()) {
                $message = "Registration submitted successfully!";
            } else {
                $error = "Could not submit registration.";
            }

            $insert->close();
        }
    }

    /* Get the latest status after submission */
    $existingRegistration = getClubRegistration(
        $conn,
        $club,
        $accountStudentId
    );
}

/* Show saved information after registration */
if ($existingRegistration) {
    $name = $existingRegistration["student_name"];
    $student_id = $existingRegistration["student_id"];
    $department = $existingRegistration["department"];
    $email = $existingRegistration["email"];
    $phone = $existingRegistration["phone"];
    $reason = $existingRegistration["reason"];
}

/* Prepare status label */
$statusText = "";
$statusClass = "";

if ($existingRegistration) {

    $currentStatus = strtolower(
        trim($existingRegistration["status"])
    );

    if ($currentStatus === "approved") {
        $statusText = "Approved";
        $statusClass = "approved";
    } elseif ($currentStatus === "rejected") {
        $statusText = "Rejected";
        $statusClass = "rejected";
    } else {
        $statusText = "Pending";
        $statusClass = "pending";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Club Registration</title>

    <link rel="stylesheet" href="style.css">

    <style>
        .registration-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,.1);
        }

        .registration-container h2 {
            text-align: center;
            color: #1e3a8a;
        }

        .registration-container label {
            display: block;
            margin-top: 15px;
            font-weight: 600;
        }

        .registration-container input,
        .registration-container textarea {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 7px;
            box-sizing: border-box;
        }

        .registration-container button {
            width: 100%;
            padding: 13px;
            margin-top: 22px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        .registration-container button:hover {
            background: #1d4ed8;
        }

        .success {
            color: #166534;
            background: #dcfce7;
            padding: 12px;
            border-radius: 7px;
        }

        .error {
            color: #991b1b;
            background: #fee2e2;
            padding: 12px;
            border-radius: 7px;
        }

        .status-box {
            margin-top: 25px;
            padding: 20px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            text-align: center;
        }

        .status {
            display: inline-block;
            padding: 9px 22px;
            border-radius: 25px;
            font-weight: bold;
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
    </style>
</head>

<body>

<div class="registration-container">

    <h2>Club Registration Form</h2>

    <?php if ($message): ?>
        <p class="success">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="error">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <?php if ($registrationOpen): ?>

        <!-- Form stays visible while registration is open -->
        <form method="POST">

            <input
                type="hidden"
                name="club_name"
                value="<?php echo htmlspecialchars($club); ?>"
            >

            <label>Club Name</label>
            <input
                type="text"
                value="<?php echo htmlspecialchars($club); ?>"
                readonly
            >

            <label>Student Name</label>
            <input
                type="text"
                name="student_name"
                value="<?php echo htmlspecialchars($name); ?>"
                placeholder="Enter your name"
                required
            >

            <label>Student ID</label>
            <input
                type="text"
                name="student_id"
                value="<?php echo htmlspecialchars($student_id); ?>"
                placeholder="Enter your Student ID"
                required
            >

            <label>Department</label>
            <input
                type="text"
                name="department"
                value="<?php echo htmlspecialchars($department); ?>"
                placeholder="Enter your department"
                required
            >

            <label>Email</label>
            <input
                type="email"
                name="email"
                value="<?php echo htmlspecialchars($email); ?>"
                placeholder="Enter your email"
                required
            >

            <label>Phone Number</label>
            <input
                type="tel"
                name="phone"
                value="<?php echo htmlspecialchars($phone); ?>"
                placeholder="Enter your phone number"
                required
            >

            <label>Why do you want to join this club?</label>
            <textarea
                name="reason"
                rows="4"
                placeholder="Write your reason"
                required
            ><?php echo htmlspecialchars($reason); ?></textarea>

            <button type="submit" name="register">
                Submit Registration
            </button>

        </form>

    <?php else: ?>

        <p class="error">
            Registration is currently closed!
        </p>

    <?php endif; ?>

    <!-- Registration status -->
    <div class="status-box">

        <h3>Your Registration Status</h3>

        <?php if ($existingRegistration): ?>

            <p>
                <strong>Club:</strong>
                <?php echo htmlspecialchars($club); ?>
            </p>

            <p>
                <strong>Student Name:</strong>
                <?php echo htmlspecialchars($existingRegistration["student_name"]); ?>
            </p>

            <p>
                <strong>Student ID:</strong>
                <?php echo htmlspecialchars($existingRegistration["student_id"]); ?>
            </p>

            <div class="status <?php echo $statusClass; ?>">
                <?php echo htmlspecialchars($statusText); ?>
            </div>

            <?php if ($statusText === "Pending"): ?>
                <p>Your application is waiting for admin approval.</p>
            <?php elseif ($statusText === "Approved"): ?>
                <p>Your application has been approved.</p>
            <?php else: ?>
                <p>Your application has been rejected.</p>
            <?php endif; ?>

        <?php else: ?>

            <p>You have not registered for this club yet.</p>

        <?php endif; ?>

    </div>

</div>

</body>
</html>