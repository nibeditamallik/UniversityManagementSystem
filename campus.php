<?php
require_once "auth.php";
require_once "db.php";

// Get logged-in student information
$student_id = $_SESSION["student_id"] ?? 0;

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

// Get all departments added by Admin
$departmentsResult = $conn->query(
    "SELECT id, dept_name, description
     FROM departments
     ORDER BY id DESC"
);

if (!$departmentsResult) {
    die("Department loading error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Campus Information | University Management System</title>

    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        html {
            scroll-behavior: smooth;
        }

        .cp-explore-link {
            display: inline-block;
            margin-top: 12px;
            color: #245fbd;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .cp-explore-link:hover {
            text-decoration: underline;
        }
    </style>

</head>

<body class="ums-pro-dashboard campus-new">

<!-- SIDEBAR -->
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

        <a href="dashboard.php">
            <i class="fa-solid fa-grip"></i>
            <span>Dashboard</span>
        </a>

        <a href="academics.php">
            <i class="fa-solid fa-book-open"></i>
            <span>Academic Management</span>
        </a>

        <a href="campus.php" class="pro-active">
            <i class="fa-solid fa-building-columns"></i>
            <span>Campus Information</span>
        </a>

        <a href="clubs.php">
            <i class="fa-solid fa-users"></i>
            <span>Clubs & Events</span>
        </a>

    </nav>

    <!-- SIDEBAR BOTTOM -->
    <div class="pro-sidebar-bottom">

        <div class="pro-bottom-menu">

            <a href="settings.html">
                <i class="fa-solid fa-gear"></i>
                <span>Settings</span>
            </a>

            <a href="campus.php#contacts">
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


<!-- MAIN CONTENT -->
<main class="pro-main">

    <!-- TOP HEADER -->
    <header class="pro-topbar">

        <div class="pro-page-title">
            <h1>Campus Information</h1>
            <p>University Portal / Campus Information</p>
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


    <!-- CAMPUS PAGE CONTENT -->
    <div class="pro-content cp-content">

        <!-- HERO SECTION -->
        <section class="cp-hero">

            <div class="cp-hero-content">

                <span class="cp-eyebrow">
                    EXPLORE OUR UNIVERSITY
                </span>

                <h1>
                    Discover Your <span>Campus</span>
                </h1>

                <p>
                    Find essential information about university departments,
                    library services, campus facilities and important contacts
                    all in one place.
                </p>

                <a href="#campus-overview" class="cp-hero-btn">
                    Explore Campus <span>→</span>
                </a>

            </div>

            <div class="cp-hero-art">

                <div class="cp-art-circle"></div>

                <div class="cp-building">

                    <div class="cp-building-roof"></div>

                    <div class="cp-building-body">

                        <div class="cp-building-window"></div>
                        <div class="cp-building-window"></div>
                        <div class="cp-building-door"></div>
                        <div class="cp-building-window"></div>
                        <div class="cp-building-window"></div>

                    </div>

                    <div class="cp-building-base"></div>

                </div>

                <div class="cp-art-caption">
                    A Place to Learn & Grow
                </div>

            </div>

        </section>


        <!-- CAMPUS OVERVIEW -->
        <section class="cp-section" id="campus-overview">

            <div class="cp-section-heading">

                <div>

                    <span class="cp-section-tag">
                        ABOUT THE UNIVERSITY
                    </span>

                    <h2>Campus Overview</h2>

                    <p>
                        Get to know your university and its academic environment.
                    </p>

                </div>

            </div>

            <div class="cp-overview-grid">

                <!-- UNIVERSITY OVERVIEW -->
                <div class="cp-overview-card cp-overview-main">
                    <img src="images/campus_overview.jpeg"
     alt="University Campus Overview"
     class="cp-overview-image">
                    <div class="cp-overview-icon">🏛️</div>

                    <h3>University Overview</h3>

<p>
    Our university provides an educational environment
    focused on academic excellence, research, innovation
    and personal development. Students can access essential
    campus information and university services through this portal.
</p>

<a href="university_details.php" class="cp-explore-link">
    Read More →
</a>

                </div>


                <!-- ACADEMIC ENVIRONMENT -->
                <div class="cp-overview-card">

                    <div class="cp-small-icon blue">🎓</div>

                    <h3>Academic Environment</h3>

                    <p>
                        Learn about academic departments, programs and learning facilities.
                    </p>

                    <a href="#departments" class="cp-explore-link">
                        Explore →
                    </a>

                </div>


                <!-- CAMPUS ENVIRONMENT -->
                <div class="cp-overview-card">

                    <div class="cp-small-icon purple">🌿</div>

                    <h3>Campus Environment</h3>

                    <p>
                        Explore the facilities and services available across the campus.
                    </p>

                    <a href="#facilities" class="cp-explore-link">
                        Explore →
                    </a>

                </div>

            </div>

        </section>


        <!-- DEPARTMENTS -->
        <section class="cp-section" id="departments">

            <div class="cp-section-heading">

                <span class="cp-section-tag">ACADEMIC UNITS</span>

                <h2>Departments Information</h2>

                <p>Explore the academic departments of the university.</p>

            </div>

            <div class="cp-department-grid">

                <!-- CSE -->
                <div class="cp-department-card">

                    <div class="cp-dept-icon">💻</div>

                    <h3>Computer Science and Engineering</h3>

                    <p>
                        Study computing, software development and modern technology.
                    </p>

                    <span class="cp-dept-category">Technology</span>

                    <a href="department_details.php?id=1"
                       class="cp-view-details">
                        View Details →
                    </a>

                </div>


                <!-- BUSINESS -->
                <div class="cp-department-card">

                    <div class="cp-dept-icon">📊</div>

                    <h3>Business Administration</h3>

                    <p>
                        Explore business, management, finance and entrepreneurship.
                    </p>

                    <span class="cp-dept-category">Business</span>

                    <a href="department_details.php?id=3"
                       class="cp-view-details">
                        View Details →
                    </a>

                </div>


                <!-- LAW -->
                <div class="cp-department-card">

                    <div class="cp-dept-icon">⚖️</div>

                    <h3>Law</h3>

                    <p>
                        Learn about legal systems, justice and professional law studies.
                    </p>

                    <span class="cp-dept-category">Legal Studies</span>

                    <a href="department_details.php?id=5"
                       class="cp-view-details">
                        View Details →
                    </a>

                </div>


                <!-- ENGLISH -->
                <div class="cp-department-card">

                    <div class="cp-dept-icon">📚</div>

                    <h3>English</h3>

                    <p>
                        Develop language, literature and communication skills.
                    </p>

                    <span class="cp-dept-category">Humanities</span>

                    <a href="department_details.php?id=4"
                       class="cp-view-details">
                        View Details →
                    </a>

                </div>

            </div>

        </section>


        <!-- CAMPUS FACILITIES -->
<section class="cp-section" id="facilities">

    <div class="cp-section-heading">
        <span class="cp-section-tag">CAMPUS SERVICES</span>
        <h2>Campus Facilities</h2>
        <p>Discover the facilities that support student life and learning.</p>
    </div>

    <?php
    $facilityResult = $conn->query(
        "SELECT * FROM campus_facilities ORDER BY id DESC"
    );
    ?>

    <div class="cp-facility-grid">

        <?php if ($facilityResult && $facilityResult->num_rows > 0): ?>

            <?php while ($facility = $facilityResult->fetch_assoc()): ?>

                <div class="cp-facility-card">

                    <div class="cp-facility-icon">
                        <?php echo htmlspecialchars($facility["facility_icon"]); ?>
                    </div>

                    <h3>
                        <?php echo htmlspecialchars($facility["facility_name"]); ?>
                    </h3>

                    <p>
                        <?php echo htmlspecialchars($facility["description"]); ?>
                    </p>

                    <a href="facility_details.php?id=<?php echo (int)$facility["id"]; ?>"
                       class="facility-link">
                        View Details →
                    </a>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No campus facilities available at the moment.</p>

        <?php endif; ?>

    </div>

</section>
<!-- IMPORTANT CONTACTS -->
        <section class="cp-section" id="contacts">

            <div class="cp-section-heading">

                <span class="cp-section-tag">
                    GET IN TOUCH
                </span>

                <h2>Important Contacts</h2>

                <p>
                    Contact the relevant university office for assistance.
                </p>

            </div>

            <div class="cp-contact-grid">

                <div class="cp-contact-card">

                    <div class="cp-contact-icon">🏢</div>

                    <div>
                        <h3>Administration Office</h3>

                        <p>
                            For general university information and administrative support.
                        </p>
                        

                        <span>Administrative Support</span>
                        <a href="contact_details.php?id=1" class="facility-link">
    View Details →
</a>
                    </div>

                </div>

                <div class="cp-contact-card">

                    <div class="cp-contact-icon">🎓</div>

                    <div>
                        <h3>Academic Office</h3>

                        <p>
                            For course, examination and academic-related inquiries.
                        </p>

                        <span>Academic Support</span>
                    
                        <a href="contact_details.php?id=2" class="facility-link">
    View Details →
</a>
                    </div>

                </div>

                <div class="cp-contact-card">

                    <div class="cp-contact-icon">📚</div>

                    <div>
                        <h3>Library Office</h3>

                        <p>
                            For library membership, resources and reading facilities.
                        </p>

                        <span>Library Services</span>
                        <a href="contact_details.php?id=3" class="facility-link">
    View Details →
</a>
                    </div>

                </div>

                <div class="cp-contact-card">

                    <div class="cp-contact-icon">💬</div>

                    <div>
                        <h3>Student Support</h3>

                        <p>
                            For student guidance and general assistance.
                        </p>

                        <span>Student Services</span>
                        <a href="contact_details.php?id=4" class="facility-link">
    View Details →
</a>
                    </div>

                </div>

            </div>

        </section>
        <!-- FOOTER -->
        <footer class="cp-footer">

            <p>
                © 2026 University Management System. All Rights Reserved.
            </p>

            <span>Campus Information Portal</span>

        </footer>

    </div>

</main>

</body>
</html>