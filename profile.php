<?php
require_once "auth.php";
require_once "db.php";

// Get logged-in student's information
$student_id = $_SESSION["student_id"];

$sql = "SELECT full_name, email, student_id, department
        FROM students WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

// Check student information
if (!$student) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

// Student information
$studentName = htmlspecialchars($student["full_name"]);
$firstLetter = strtoupper(substr($student["full_name"], 0, 1));
$studentID = htmlspecialchars($student["student_id"]);
$studentEmail = htmlspecialchars($student["email"]);
$studentDepartment = htmlspecialchars($student["department"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | University Management System</title>

    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body class="ums-pro-dashboard">

<!-- Sidebar -->
<aside class="pro-sidebar">

    <div class="pro-brand">

        <div class="pro-brand-icon">U</div>

        <div>
            <h2>UNIVERSITY</h2>
            <span>MANAGEMENT SYSTEM</span>
        </div>

    </div>

    <div class="pro-menu-label">MAIN MENU</div>

    <nav class="pro-sidebar-menu">

        <!-- My Profile First and Active -->
        <a href="profile.php" class="pro-active">
            <i class="fa-solid fa-user-circle"></i>
            <span>My Profile</span>
        </a>

        <!-- Dashboard Second -->
        <a href="dashboard.php">
            <i class="fa-solid fa-grip"></i>
            <span>Dashboard</span>
        </a>

        <a href="academics.php">
            <i class="fa-solid fa-book-open"></i>
            <span>Academic Management</span>
        </a>

        <a href="campus.php">
            <i class="fa-solid fa-building-columns"></i>
            <span>Campus Information</span>
        </a>

        <a href="clubs.php">
            <i class="fa-solid fa-users"></i>
            <span>Clubs & Events</span>
        </a>

    </nav>

    <!-- Sidebar Bottom -->
    <div class="pro-sidebar-bottom">

        <div class="pro-bottom-menu">

            <a href="settings.html">
                <i class="fa-solid fa-gear"></i>
                <span>Settings</span>
            </a>

            <a href="campus.php">
                <i class="fa-solid fa-circle-question"></i>
                <span>Help & Support</span>
            </a>

            <a href="logout.php" class="pro-logout">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>

        </div>

    </div>

</aside>

<!-- Main Content -->
<main class="pro-main">

    <!-- Top Header -->
    <header class="pro-topbar">

        <div class="pro-page-title">
            <h1>My Profile</h1>
            <p>University Portal / My Profile</p>
        </div>

        <div class="pro-top-actions">

            <div class="pro-profile">

                <div class="pro-avatar">
                    <?php echo htmlspecialchars($firstLetter); ?>
                </div>

                <div>
                    <h4><?php echo $studentName; ?></h4>
                    <p>Student Account</p>
                </div>

            </div>

        </div>

    </header>

    <!-- Page Content -->
    <div class="pro-content">

        <!-- Profile Section -->
        <section class="pro-section">

            <div class="pro-section-heading">
                <h2>Personal Information</h2>
                <p>View your registered student information</p>
            </div>

            <!-- Profile Card -->
            <div class="pro-panel">

                <!-- Profile Heading -->
                <div class="pro-card-top">

                    <div class="pro-card-icon icon-blue">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>

                    <span>STUDENT PROFILE</span>

                </div>

                <!-- Student Avatar and Name -->
                <div style="text-align: center; padding: 25px 10px;">

                    <div class="pro-avatar"
                         style="width: 75px; height: 75px; margin: 0 auto 15px; font-size: 28px; display: flex; align-items: center; justify-content: center;">

                        <?php echo htmlspecialchars($firstLetter); ?>

                    </div>

                    <h2><?php echo $studentName; ?></h2>

                    <p>Student Account</p>

                </div>

                <!-- Student Details -->
                <div style="padding: 20px 0;">

                    <div style="padding: 15px 0; border-bottom: 1px solid #eeeeee;">

                        <strong>
                            <i class="fa-solid fa-user"></i>
                            Full Name
                        </strong>

                        <p style="margin-top: 8px;">
                            <?php echo $studentName; ?>
                        </p>

                    </div>

                    <div style="padding: 15px 0; border-bottom: 1px solid #eeeeee;">

                        <strong>
                            <i class="fa-solid fa-id-card"></i>
                            Student ID
                        </strong>

                        <p style="margin-top: 8px;">
                            <?php echo $studentID; ?>
                        </p>

                    </div>

                    <div style="padding: 15px 0; border-bottom: 1px solid #eeeeee;">

                        <strong>
                            <i class="fa-solid fa-envelope"></i>
                            Email Address
                        </strong>

                        <p style="margin-top: 8px;">
                            <?php echo $studentEmail; ?>
                        </p>

                    </div>

                    <div style="padding: 15px 0;">

                        <strong>
                            <i class="fa-solid fa-building"></i>
                            Department
                        </strong>

                        <p style="margin-top: 8px;">
                            <?php echo $studentDepartment; ?>
                        </p>

                    </div>

                </div>

                <!-- Back to Dashboard -->
                <a href="dashboard.php" class="pro-welcome-btn">

                    <i class="fa-solid fa-arrow-left"></i>
                    Back to Dashboard

                </a>

            </div>

        </section>

        <!-- Footer -->
        <footer class="pro-footer">

            <p>University Management System</p>
            <span>Student Academic Portal</span>

        </footer>

    </div>

</main>

</body>
</html>