<?php
require_once "auth.php";
require_once "db.php";

// Get logged-in student information
$student_id = $_SESSION["student_id"];

$sql = "SELECT full_name, email, student_id, department
        FROM students WHERE id = ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$studentName = htmlspecialchars($student["full_name"]);
$firstLetter = strtoupper(substr($student["full_name"], 0, 1));


// Get announcements from database
$announcementSql = "SELECT title, message, created_at
                    FROM announcements
                    ORDER BY id DESC";

$announcementResult = mysqli_query($conn, $announcementSql);
$announcementCount = $announcementResult
    ? mysqli_num_rows($announcementResult)
    : 0;


// Get upcoming examinations from database
$upcomingExamQuery = "SELECT course_name, exam_date, exam_time
                      FROM exams
                      WHERE exam_date >= CURDATE()
                      ORDER BY exam_date ASC
                      LIMIT 3";

$upcomingExamResult = mysqli_query($conn, $upcomingExamQuery);


// Get total upcoming examination count
$examCountQuery = "SELECT COUNT(*) AS total
                   FROM exams
                   WHERE exam_date >= CURDATE()";

$examCountResult = mysqli_query($conn, $examCountQuery);

$upcomingExamCount = 0;

if ($examCountResult) {
    $examCountData = mysqli_fetch_assoc($examCountResult);
    $upcomingExamCount = (int)$examCountData["total"];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard | University Management System</title>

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

        <a href="profile.php">
            <span>👤</span> My Profile
        </a>

        <a href="dashboard.php" class="pro-active">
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
            <h1>Student Dashboard</h1>
            <p>University Portal / Dashboard</p>
        </div>

        <div class="pro-top-actions">

            <div class="notification-wrapper">

                <button class="pro-notification" type="button"
                        id="notificationBtn"
                        aria-label="Notifications"
                        aria-expanded="false">

                    <i class="fa-regular fa-bell"></i>

                    <?php if ($announcementCount > 0): ?>
                        <span class="notification-badge">
                            <?php echo $announcementCount; ?>
                        </span>
                    <?php endif; ?>

                </button>

                <div class="notification-dropdown" id="notificationDropdown">

                    <h3>Notifications</h3>

                    <?php
                    $notices = mysqli_query($conn,
                        "SELECT title, message, created_at
                         FROM announcements
                         ORDER BY id DESC");
                    ?>

                    <?php if ($notices && mysqli_num_rows($notices) > 0): ?>

                        <?php while ($notice = mysqli_fetch_assoc($notices)): ?>

                            <div class="notification-item">

                                <div class="notification-icon">
                                    <i class="fa-solid fa-bullhorn"></i>
                                </div>

                                <div class="notification-text">

                                    <h4>
                                        <?php echo htmlspecialchars($notice["title"]); ?>
                                    </h4>

                                    <p>
                                        <?php echo nl2br(htmlspecialchars($notice["message"])); ?>
                                    </p>

                                    <small>
                                        <?php echo date("d M Y", strtotime($notice["created_at"])); ?>
                                    </small>

                                </div>

                            </div>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <p class="notification-empty">No announcements yet.</p>

                    <?php endif; ?>

                </div>

            </div>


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

        <!-- Welcome Banner -->
        <section class="pro-welcome">

            <div class="pro-welcome-text">

                <span>STUDENT PORTAL</span>

                <h2>Welcome, <?php echo $studentName; ?>!</h2>

                <p>
                    Manage your academic activities, stay informed
                    about university updates and explore campus life
                    from one place.
                </p>

                <a href="academics.php" class="pro-welcome-btn">
                    Explore Academics
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

            <div class="pro-welcome-art">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>

        </section>


        <!-- Academic Overview -->
        <section class="pro-section">

            <div class="pro-section-heading">
                <h2>Academic Overview</h2>
                
    
      
               
                <p>A quick summary of university activities</p>
            </div>

            <div class="pro-overview-grid">
               
</body>
</html>

                <div class="pro-overview-card">
                    <div class="pro-card-top">
                        <div class="pro-card-icon icon-blue">
                            <i class="fa-solid fa-book"></i>
                        </div>
                        <span>ACADEMIC</span>
                    </div>
                    <h3>04</h3>
                    <p>Enrolled Courses</p>
                    <small>Current academic term</small>
                </div>

                <div class="pro-overview-card">
                    <div class="pro-card-top">
                        <div class="pro-card-icon icon-orange">
                            <i class="fa-solid fa-calendar-days"></i>
                        </div>
                        <span>EXAMINATION</span>
                    </div>
                    <h3><?php echo $upcomingExamCount; ?></h3>
                    <p>Upcoming Exams</p>
                    <small>Scheduled examinations</small>
                </div>

                <div class="pro-overview-card">
                    <div class="pro-card-top">
                        <div class="pro-card-icon icon-green">
                            <i class="fa-solid fa-bullhorn"></i>
                        </div>
                        <span>UPDATES</span>
                    </div>
                    <h3><?php echo $announcementCount; ?></h3>
                    <p>Academic Notices</p>
                    <small>University announcements</small>
                </div>

                <div class="pro-overview-card">
                    <div class="pro-card-top">
                        <div class="pro-card-icon icon-purple">
                            <i class="fa-solid fa-calendar-check"></i>
                        </div>
                        <span>CAMPUS LIFE</span>
                    </div>
                    <h3>03</h3>
                    <p>Upcoming Events</p>
                    <small>Clubs and campus activities</small>
                </div>

            </div>

        </section>


        <!-- Examination and Notice -->
        <section class="pro-middle-grid">

            <!-- Examination Schedule -->
            <div class="pro-panel">

                <div class="pro-panel-heading">
                    <div>
                        <h3>Upcoming Examination</h3>
                        <p>Important examination schedule</p>
                    </div>

                    <a href="academics.php#exam-schedule">View All</a>
                </div>


                <?php if ($upcomingExamResult && mysqli_num_rows($upcomingExamResult) > 0): ?>

                    <?php while ($exam = mysqli_fetch_assoc($upcomingExamResult)): ?>

                        <div class="pro-exam-row">

                            <div class="pro-exam-date">

                                <strong>
                                    <?php echo date("d", strtotime($exam["exam_date"])); ?>
                                </strong>

                                <span>
                                    <?php echo strtoupper(date("M", strtotime($exam["exam_date"]))); ?>
                                </span>

                            </div>

                            <div class="pro-exam-info">

                                <h4>
                                    <?php echo htmlspecialchars($exam["course_name"]); ?>
                                </h4>

                                <p>
                                    <i class="fa-regular fa-clock"></i>

                                    <?php
                                    echo date("h:i A", strtotime($exam["exam_time"]));
                                    ?>
                                </p>

                            </div>

                            <span class="pro-status">Scheduled</span>

                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="pro-exam-row">

                        <div class="pro-exam-info">
                            <h4>No Upcoming Examinations</h4>
                            <p>New examination schedules will appear here.</p>
                        </div>

                    </div>

                <?php endif; ?>

            </div>


            <!-- Notice Board -->
            <div class="pro-panel">

                <div class="pro-panel-heading">
                    <div>
                        <h3>Notice Board</h3>
                        <p>Latest academic announcements</p>
                    </div>

                    <a href="academics.php">View All</a>
                </div>

                <?php if ($announcementCount > 0): ?>

                    <?php while ($announcement = mysqli_fetch_assoc($announcementResult)): ?>

                        <div class="pro-notice">

                            <div class="pro-notice-icon">
                                <i class="fa-solid fa-file-lines"></i>
                            </div>

                            <div>
                                <h4>
                                    <?php echo htmlspecialchars($announcement["title"]); ?>
                                </h4>

                                <p>
                                    <?php echo nl2br(htmlspecialchars($announcement["message"])); ?>
                                </p>

                                <span>
                                    <?php echo date("d M Y", strtotime($announcement["created_at"])); ?>
                                </span>
                            </div>

                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="pro-notice">

                        <div class="pro-notice-icon">
                            <i class="fa-solid fa-bell"></i>
                        </div>

                        <div>
                            <h4>No Announcements Yet</h4>
                            <p>New university announcements will appear here.</p>
                            <span>Notice Board</span>
                        </div>

                    </div>

                <?php endif; ?>

            </div>

        </section>


        <!-- Campus and Quick Access -->
        <section class="pro-bottom-grid">

            <div class="pro-panel">

                <div class="pro-panel-heading">
                    <div>
                        <h3>Campus & Events</h3>
                        <p>Explore university life</p>
                    </div>

                    <a href="clubs.php">Explore</a>
                </div>

                <div class="pro-event-card">

                    <div class="pro-event-symbol">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div>
                        <h4>Student Club Activities</h4>
                        <p>
                            Discover student clubs and their activities.
                        </p>
                    </div>

                </div>

                <div class="pro-event-card">

                    <div class="pro-event-symbol">
                        <i class="fa-solid fa-microphone-lines"></i>
                    </div>

                    <div>
                        <h4>Workshops & Seminars</h4>
                        <p>
                            Stay updated about university events.
                        </p>
                    </div>

                </div>

            </div>


            <!-- Quick Access -->
            <div class="pro-panel">

                <div class="pro-panel-heading">
                    <div>
                        <h3>Quick Access</h3>
                        <p>Frequently used sections</p>
                    </div>
                </div>

                <div class="pro-quick-links">

                    <!-- Course Information -->
                    <a href="academics.php#ap-course">
                        <i class="fa-solid fa-book-open"></i>
                        <span>Course Information</span>
                    </a>

                    <!-- Exam Routine -->
                    <a href="academics.php#exam-schedule">
                        <i class="fa-solid fa-calendar-days"></i>
                        <span>Exam Routine</span>
                    </a>

                    <!-- Campus Facilities -->
                    <a href="campus.php#facilities">
                        <i class="fa-solid fa-building-columns"></i>
                        <span>Campus Facilities</span>
                    </a>

                    <!-- Clubs & Events -->
                    <a href="clubs.php">
                        <i class="fa-solid fa-users"></i>
                        <span>Clubs & Events</span>
                    </a>

                </div>

            </div>

        </section>


        <!-- Footer -->
        <footer class="pro-footer">
            <p>University Management System</p>
            <span>Student Academic Portal</span>
        </footer>

    </div>

</main>


<!-- Notification Script -->
<script>

const notificationBtn = document.getElementById("notificationBtn");
const notificationDropdown = document.getElementById("notificationDropdown");

notificationBtn.addEventListener("click", function(event) {

    event.stopPropagation();

    notificationDropdown.classList.toggle("show");

    notificationBtn.setAttribute(
        "aria-expanded",
        notificationDropdown.classList.contains("show")
    );

});

document.addEventListener("click", function(event) {

    if (
        !notificationDropdown.contains(event.target) &&
        !notificationBtn.contains(event.target)
    ) {

        notificationDropdown.classList.remove("show");

        notificationBtn.setAttribute("aria-expanded", "false");

    }

});

</script>

</body>
</html>