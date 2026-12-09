<?php
require_once "admin_auth.php";
require_once "db.php";

$adminName = htmlspecialchars(
    $_SESSION["admin_name"] ?? "Admin",
    ENT_QUOTES,
    "UTF-8"
);

// Safely count records from an existing database table
function getTableCount($conn, $tableName) {

    $allowedTables = [
        "students",
        "announcements",
        "exams",
        "events"
    ];

    if (!in_array($tableName, $allowedTables, true)) {
        return 0;
    }

    $check = $conn->query("SHOW TABLES LIKE '$tableName'");

    if (!$check || $check->num_rows === 0) {
        return 0;
    }

    $result = $conn->query(
        "SELECT COUNT(*) AS total FROM `$tableName`"
    );

    if ($result) {
        return (int) $result->fetch_assoc()["total"];
    }

    return 0;
}

// Dashboard statistics
$totalStudents = getTableCount($conn, "students");
$totalAnnouncements = getTableCount($conn, "announcements");
$totalExams = getTableCount($conn, "exams");
$totalEvents = getTableCount($conn, "events");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard | UMS</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f6fb;
    color: #26334a;
}

.sidebar {
    width: 240px;
    height: 100vh;
    background: #172b4d;
    color: white;
    position: fixed;
    padding: 28px 20px;
    overflow-y: auto;
}

.sidebar h2 {
    margin-bottom: 35px;
}

.sidebar a {
    display: block;
    color: #dce5f5;
    text-decoration: none;
    padding: 14px;
    margin-bottom: 10px;
    border-radius: 8px;
}

.sidebar a:hover {
    background: #2d568d;
}

.main {
    margin-left: 240px;
    padding: 30px;
}

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 35px;
    flex-wrap: wrap;
    gap: 15px;
}

.topbar p {
    color: #7d899d;
    margin-top: 7px;
}

.logout {
    background: #e74c3c;
    color: white;
    text-decoration: none;
    padding: 11px 18px;
    border-radius: 7px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
}

.card h3 {
    color: #6d7a90;
    font-size: 15px;
    margin-bottom: 18px;
}

.card h1 {
    color: #245fbd;
    font-size: 32px;
}

.card p {
    color: #8491a5;
    margin-top: 12px;
    font-size: 13px;
}

.section-title {
    margin: 35px 0 20px;
}

@media(max-width:700px) {

    .sidebar {
        width: 100%;
        height: auto;
        position: static;
    }

    .main {
        margin-left: 0;
        padding: 20px;
    }

}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <h2>UMS Admin</h2>

    <a href="admin_dashboard.php">
        Dashboard
    </a>

    <a href="Student_Management.php">
        Student Management
    </a>

    <a href="announcement_management.php">
        Announcement Management
    </a>

    <a href="exam_information_management.php">
        Examination Information Management
    </a>

    <a href="exam_management.php">
        Exam & Academic Management
    </a>

    <a href="course_management.php">
        Course Information Management
    </a>
    <a href="department_management.php">
    Department Management
</a>
<a href="university_management.php">
    University Overview Management
</a>
<a href="facility_management.php">
    Campus Facilities Management
</a>
<a href="important_contact_management.php">
    Important Contacts Management
</a>
<a href="campus_club_management.php">
    Campus Club Management
</a>
<a href="admin_club_register.php">
    <i class="fas fa-users"></i>
    <span>Club Registration Management</span>
</a>
<a href="admin_events.php">
    <i class="fas fa-calendar-alt"></i>
    <span>Event Management</span>
</a>

<a href="admin_event_registrations.php">
    <i class="fas fa-users"></i>
    <span>Event Registration Management</span>
</a>
<a href="admin_workshops.php">Workshops & Seminars</a>

    <a href="assignment_management.php">
        Assignment & Assessment Management
    </a>

    <a href="academic_policy_management.php">
        Academic Policy Management
    </a>

    <a href="study_resource_management.php">
        Study Resources Management
    </a>

    <a href="#">
        Event Management
    </a>

</div>


<!-- MAIN CONTENT -->

<div class="main">

    <div class="topbar">

        <div>
            <h2>Admin Dashboard</h2>

            <p>
                Welcome back, <?php echo $adminName; ?>!
            </p>
        </div>

        <a href="admin_logout.php" class="logout">
            Logout
        </a>

    </div>


    <!-- OVERVIEW -->

    <h2 class="section-title">
        Overview
    </h2>

    <div class="cards">

        <div class="card">

            <h3>Total Students</h3>

            <h1>
                <?php echo $totalStudents; ?>
            </h1>

            <p>Registered students</p>

        </div>


        <div class="card">

            <h3>Announcements</h3>

            <h1>
                <?php echo $totalAnnouncements; ?>
            </h1>

            <p>Total announcements</p>

        </div>


        <div class="card">

            <h3>Examinations</h3>

            <h1>
                <?php echo $totalExams; ?>
            </h1>

            <p>Total examinations</p>

        </div>


        <div class="card">

            <h3>Events</h3>

            <h1>
                <?php echo $totalEvents; ?>
            </h1>

            <p>Total events</p>

        </div>

    </div>

</div>

</body>
</html>