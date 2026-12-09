<?php
require_once "auth.php";
require_once "db.php";

// Logged-in student information
$student_id = $_SESSION["student_id"];

$sql = "SELECT full_name, email, student_id, department FROM students WHERE id = ?";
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

// Examination schedule
$examQuery = "SELECT course_name, exam_date, exam_time FROM exams ORDER BY exam_date ASC";
$examResult = mysqli_query($conn, $examQuery);

// Course information
$courseQuery = "SELECT section_type, course_code, course_credit, title, description, details
                FROM course_information ORDER BY id DESC";
$courseResult = mysqli_query($conn, $courseQuery);
$courseInformation = [];

if ($courseResult) {
    while ($course = mysqli_fetch_assoc($courseResult)) {
        $courseInformation[$course["section_type"]][] = $course;
    }
}

// Course & Curriculum cards
$sections = [
    [
        "icon" => "▤",
        "title" => "Course Syllabus",
        "label" => "COURSE CONTENT",
        "link" => "course_syllabus.php"
    ],
    [
        "icon" => "◫",
        "title" => "Course Outline",
        "label" => "COURSE STRUCTURE",
        "link" => "course_outline.php"
    ],
    [
        "icon" => "◈",
        "title" => "Credit Distribution",
        "label" => "CREDIT DETAILS",
        "link" => "credit_distribution.php"
    ],
    [
        "icon" => "⌁",
        "title" => "Course Prerequisites",
        "label" => "REQUIREMENTS",
        "link" => "course_prerequisites.php"
    ]
];

// Assignment & Assessment cards
$assignmentSections = [
    [
        "icon" => "✎",
        "title" => "Assignment Guidelines",
        "label" => "ASSIGNMENT INSTRUCTIONS",
        "link" => "assignment_guidelines.php"
    ],
    [
        "icon" => "▥",
        "title" => "Assessment Criteria",
        "label" => "EVALUATION METHODS",
        "link" => "assessment_criteria.php"
    ],
    [
        "icon" => "⌘",
        "title" => "Project Submission Rules",
        "label" => "PROJECT REQUIREMENTS",
        "link" => "project_submission_rules.php"
    ],
    [
        "icon" => "◉",
        "title" => "Presentation Guidelines",
        "label" => "PRESENTATION REQUIREMENTS",
        "link" => "presentation_guidelines.php"
    ]
];

// Academic policies
$policyIcons = [
    "Attendance Requirements" => "◷",
    "Grading System" => "★",
    "CGPA Calculation Rules" => "∑",
    "Retake & Improvement Policy" => "↻"
];

$defaultPolicies = [
    [
        "id" => 1,
        "title" => "Attendance Requirements",
        "description" => "Class attendance requirements and participation regulations."
    ],
    [
        "id" => 2,
        "title" => "Grading System",
        "description" => "University grading system and examination evaluation methods."
    ],
    [
        "id" => 3,
        "title" => "CGPA Calculation Rules",
        "description" => "Rules and guidelines for calculating cumulative GPA."
    ],
    [
        "id" => 4,
        "title" => "Retake & Improvement Policy",
        "description" => "Rules for retaking courses and improving academic results."
    ]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Academic Management | UMS</title>

    <link rel="stylesheet" href="style.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>

        /* Card links */

        .ap-card-link a {
            color: inherit;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .ap-card-link a:hover,
        .ap-info-row:hover {
            color: #2563eb;
        }

        .ap-info-row {
            text-decoration: none;
            color: inherit;
            cursor: pointer;
        }


        /* Course Curriculum Cards */

        .course-curriculum-row {
            display: block !important;
            width: 100% !important;
            margin-top: 25px !important;
        }

        .course-curriculum-cards {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 18px !important;
            width: 100% !important;
            align-items: stretch;
        }

        .course-curriculum-cards .ap-course-card {
            width: 100% !important;
            min-width: 0 !important;
            box-sizing: border-box !important;
            margin: 0 !important;
        }


        /* Assignment & Assessment Cards */

        .assignment-row-fix {
            display: block !important;
            width: 100% !important;
            margin-top: 25px !important;
        }

        .assignment-cards-fix {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 18px !important;
            width: 100% !important;
            align-items: stretch !important;
        }

        .assignment-cards-fix .ap-course-card {
            width: 100% !important;
            min-width: 0 !important;
            box-sizing: border-box !important;
            margin: 0 !important;
        }


        /* Academic Policies */

        .ap-policy-layout {
            display: block !important;
            width: 100%;
            margin-top: 25px;
        }

        .ap-policy-grid {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            width: 100%;
        }

        .ap-policy-card {
            min-width: 0;
            box-sizing: border-box;
        }


        /* Responsive Design */

        @media (max-width: 768px) {

            .course-curriculum-cards,
            .assignment-cards-fix,
            .ap-policy-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            }

        }

        @media (max-width: 480px) {

            .course-curriculum-cards,
            .assignment-cards-fix,
            .ap-policy-grid {
                grid-template-columns: 1fr !important;
            }

        }

    </style>
</head>


<body class="academic-new">

<div class="ap-layout">

    <!-- SIDEBAR -->

    <aside class="ap-sidebar">

        <div class="ap-brand">

            <div class="ap-brand-icon">U</div>

            <div>
                <h2>UMS<span>.</span></h2>
                <small>UNIVERSITY PORTAL</small>
            </div>

        </div>

        <p class="ap-menu-label">MENU</p>

        <nav class="ap-nav">

            <a href="profile.php">
                <span>👤</span> My Profile
            </a>

            <a href="dashboard.php">
                <span>▦</span> Dashboard
            </a>

            <a href="academics.php" class="ap-active">
                <span>▤</span> Academic Management
            </a>

            <a href="campus.php">
                <span>⌂</span> Campus Information
            </a>

            <a href="clubs.php">
                <span>♧</span> Clubs & Events
            </a>

        </nav>


        <div class="ap-sidebar-bottom">

            <div class="ap-help">

                <div class="ap-help-icon">?</div>

                <div>
                    <strong>Need Help?</strong>
                    <small>Visit academic support</small>
                </div>

            </div>

            <a href="index.html" class="ap-back">
                ↪ &nbsp; Back to Home
            </a>

            <a href="logout.php" class="ap-back">
                ↪ &nbsp; Logout
            </a>

        </div>

    </aside>


    <!-- MAIN CONTENT -->

    <main class="ap-main">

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


        <!-- HERO SECTION -->

        <section class="ap-hero">

            <div class="ap-hero-content">

                <span class="ap-eyebrow">ACADEMIC SERVICES</span>

                <h1>Exam & Academic<br>Management</h1>

                <p>
                    Everything you need to understand your academic journey —
                    from examination guidelines to course curriculum and study resources.
                </p>

                <a href="#ap-exam" class="ap-hero-btn">
                    Explore Academic Services &nbsp; →
                </a>

            </div>


            <div class="ap-hero-art">

                <div class="ap-art-circle"></div>

                <div class="ap-art-card">
                    <div class="ap-art-symbol">✦</div>
                    <strong>LEARN</strong>
                    <span>GROW & ACHIEVE</span>
                </div>

                <div class="ap-art-small">
                    ACADEMIC<br>EXCELLENCE
                </div>

            </div>

        </section>


        <!-- QUICK NAVIGATION -->

        <section class="ap-quick-nav">

            <a href="#ap-exam">
                Examination Details <b>↗</b>
            </a>

            <a href="#ap-course">
                Course & Curriculum <b>↗</b>
            </a>

            <a href="#ap-assessment">
                Assessment <b>↗</b>
            </a>

            <a href="#ap-policy">
                Academic Policies <b>↗</b>
            </a>

            <a href="#ap-resources">
                Study Resources <b>↗</b>
            </a>

        </section>


        <!-- EXAMINATION SECTION -->

        <section class="ap-section" id="ap-exam">

            <div class="ap-heading">

                <div>
                    <span class="ap-kicker">EXAMINATION</span>
                    <h2>Examination Details</h2>
                    <p>
                        Essential examination information and guidelines for students.
                    </p>
                </div>

            </div>


            <div class="ap-exam-layout">

                <div class="ap-exam-feature">

                    <span class="ap-feature-icon">▣</span>

                    <span class="ap-feature-label">
                        EXAMINATION GUIDELINES
                    </span>

                    <h3>Be prepared.<br>Stay informed.</h3>

                    <p>
                        Understand the examination process, requirements
                        and instructions before appearing in your exams.
                    </p>

                    <div class="ap-feature-bottom">
                        EXAMINATION CENTER <span>↗</span>
                    </div>

                </div>


                <div class="ap-info-list">

                    <a href="exam_types.php" class="ap-info-row">

                        <div class="ap-info-icon">▣</div>

                        <div>
                            <h3>Exam Types</h3>
                            <p>Midterm, Final, Class Test and Practical examinations.</p>
                        </div>

                        <span class="ap-arrow">↗</span>

                    </a>


                    <a href="exam_rules.php" class="ap-info-row">

                        <div class="ap-info-icon">▤</div>

                        <div>
                            <h3>Exam Rules & Regulations</h3>
                            <p>Examination discipline, rules and student responsibilities.</p>
                        </div>

                        <span class="ap-arrow">↗</span>

                    </a>


                    <a href="exam_registration.php" class="ap-info-row">

                        <div class="ap-info-icon">✎</div>

                        <div>
                            <h3>Exam Registration</h3>
                            <p>Registration requirements and examination form procedures.</p>
                        </div>

                        <span class="ap-arrow">↗</span>

                    </a>


                    <a href="admit_card_information.php" class="ap-info-row">

                        <div class="ap-info-icon">▧</div>

                        <div>
                            <h3>Admit Card Information</h3>
                            <p>Guidelines for collecting and using examination admit cards.</p>
                        </div>

                        <span class="ap-arrow">↗</span>

                    </a>

                </div>

            </div>


            <!-- EXAM SCHEDULE -->

            <div id="exam-schedule" style="margin-top:35px;">

                <div class="ap-heading">

                    <div>
                        <span class="ap-kicker">UPCOMING EXAMINATIONS</span>
                        <h2>Exam Schedule</h2>
                        <p>
                            Examination dates and times published by the university.
                        </p>
                    </div>

                </div>


                <?php if ($examResult && mysqli_num_rows($examResult) > 0): ?>

                    <div style="overflow-x:auto;">

                        <table style="width:100%; border-collapse:collapse; background:white;">

                            <tr style="background:#f1f5f9;">

                                <th style="padding:15px; text-align:left;">
                                    Course Name
                                </th>

                                <th style="padding:15px; text-align:left;">
                                    Exam Date
                                </th>

                                <th style="padding:15px; text-align:left;">
                                    Exam Time
                                </th>

                            </tr>


                            <?php while ($exam = mysqli_fetch_assoc($examResult)): ?>

                                <tr>

                                    <td style="padding:15px; border-bottom:1px solid #eee;">
                                        <?php echo htmlspecialchars($exam["course_name"]); ?>
                                    </td>

                                    <td style="padding:15px; border-bottom:1px solid #eee;">
                                        <?php echo date("d M Y", strtotime($exam["exam_date"])); ?>
                                    </td>

                                    <td style="padding:15px; border-bottom:1px solid #eee;">
                                        <?php echo htmlspecialchars($exam["exam_time"]); ?>
                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        </table>

                    </div>

                <?php else: ?>

                    <p style="padding:20px; background:#f8fafc; border-radius:8px;">
                        No examination schedule has been published yet.
                    </p>

                <?php endif; ?>

            </div>

        </section>



        <!-- COURSE & CURRICULUM -->

        <section class="ap-section" id="ap-course">

            <div class="ap-heading">

                <div>
                    <span class="ap-kicker">LEARNING STRUCTURE</span>
                    <h2>Course & Curriculum</h2>
                    <p>
                        Explore course structure, academic content and learning requirements.
                    </p>
                </div>

            </div>


            <div class="course-curriculum-row">

                <div class="course-curriculum-cards">

                    <?php foreach ($sections as $section): ?>

                        <article class="ap-course-card">

                            <div class="ap-course-top">
                                <span class="ap-course-icon">
                                    <?php echo $section["icon"]; ?>
                                </span>
                            </div>

                            <h3>
                                <?php echo htmlspecialchars($section["title"]); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($section["label"]); ?>
                            </p>

                            <div class="ap-card-link">

                                <a href="<?php echo htmlspecialchars($section["link"]); ?>">
                                    View Details <span>↗</span>
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>

        </section>



        <!-- ASSIGNMENT & ASSESSMENT -->

        <section class="ap-section" id="ap-assessment">

            <div class="ap-heading">

                <div>
                    <span class="ap-kicker">STUDENT EVALUATION</span>
                    <h2>Assignment & Assessment</h2>
                    <p>
                        Understand academic evaluation and submission requirements.
                    </p>
                </div>

            </div>


            <div class="assignment-row-fix">

                <div class="assignment-cards-fix">

                    <?php foreach ($assignmentSections as $section): ?>

                        <article class="ap-course-card">

                            <div class="ap-course-top">
                                <span class="ap-course-icon">
                                    <?php echo $section["icon"]; ?>
                                </span>
                            </div>

                            <h3>
                                <?php echo htmlspecialchars($section["title"]); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($section["label"]); ?>
                            </p>

                            <div class="ap-card-link">

                                <a href="<?php echo htmlspecialchars($section["link"]); ?>">
                                    View Details <span>↗</span>
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>

        </section>



        <!-- ACADEMIC POLICIES -->

        <section class="ap-section" id="ap-policy">

            <div class="ap-heading">

                <div>
                    <span class="ap-kicker">UNIVERSITY REGULATIONS</span>
                    <h2>Academic Policies</h2>
                    <p>
                        Important rules and policies governing academic activities.
                    </p>
                </div>

            </div>


            <div class="ap-policy-layout">

                <div class="ap-policy-grid">

                    <?php foreach ($defaultPolicies as $default): ?>

                        <?php

                        $policy = $default;

                        $findPolicy = mysqli_prepare(
                            $conn,
                            "SELECT id, title, description
                             FROM academic_policies
                             WHERE title = ?
                             LIMIT 1"
                        );

                        mysqli_stmt_bind_param(
                            $findPolicy,
                            "s",
                            $default["title"]
                        );

                        mysqli_stmt_execute($findPolicy);

                        $findResult = mysqli_stmt_get_result($findPolicy);

                        if ($dbPolicy = mysqli_fetch_assoc($findResult)) {
                            $policy = $dbPolicy;
                        }

                        ?>

                        <article class="ap-policy-card">

                            <div class="ap-policy-symbol">
                                <?php echo $policyIcons[$default["title"]]; ?>
                            </div>

                            <h3>
                                <?php echo htmlspecialchars($default["title"]); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($policy["description"]); ?>
                            </p>

                            <div class="ap-card-link">

                                <a href="academic_policy_details.php?id=<?php echo (int)$policy["id"]; ?>">
                                    View Details <span>↗</span>
                                </a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>

        </section>



        <!-- STUDY RESOURCES -->

        <section class="ap-section" id="ap-resources">

            <div class="ap-heading">

                <div>
                    <span class="ap-kicker">LEARNING SUPPORT</span>
                    <h2>Study Resources</h2>
                    <p>
                        Useful materials and references for academic learning.
                    </p>
                </div>

            </div>


            <div class="ap-resource-panel">


                <div class="ap-resource-intro">

                    <span>LEARNING LIBRARY</span>

                    <h3>Resources for<br>Better Learning</h3>

                    <p>
                        Explore different types of academic learning materials.
                    </p>

                </div>


                <div class="ap-resource-list">


                    <div class="ap-resource-row">

                        <span class="ap-resource-icon">▤</span>

                        <div>
                            <h3>Lecture Notes</h3>
                            <p>Class notes and lecture materials</p>
                        </div>

                        <a href="study_resource_details.php?type=lecture_notes"
                           style="text-decoration:none;color:#2563eb;font-weight:600;white-space:nowrap;">
                            View Details ↗
                        </a>

                    </div>


                    <div class="ap-resource-row">

                        <span class="ap-resource-icon">▧</span>

                        <div>
                            <h3>Previous Year Questions</h3>
                            <p>Past examination question papers</p>
                        </div>

                        <a href="study_resource_details.php?type=previous_questions"
                           style="text-decoration:none;color:#2563eb;font-weight:600;white-space:nowrap;">
                            View Details ↗
                        </a>

                    </div>


                    <div class="ap-resource-row">

                        <span class="ap-resource-icon">▥</span>

                        <div>
                            <h3>Reference Books</h3>
                            <p>Recommended academic books</p>
                        </div>

                        <a href="study_resource_details.php?type=reference_books"
                           style="text-decoration:none;color:#2563eb;font-weight:600;white-space:nowrap;">
                            View Details ↗
                        </a>

                    </div>


                    <div class="ap-resource-row">

                        <span class="ap-resource-icon">⌘</span>

                        <div>
                            <h3>Lab Manuals</h3>
                            <p>Practical and laboratory guidelines</p>
                        </div>

                        <a href="study_resource_details.php?type=lab_manuals"
                           style="text-decoration:none;color:#2563eb;font-weight:600;white-space:nowrap;">
                            View Details ↗
                        </a>

                    </div>


                </div>

            </div>

        </section>



        <!-- FOOTER -->

        <footer class="ap-footer">

            <strong>UMS.</strong>

            <span>University Management System</span>

            <span>Exam & Academic Management</span>

        </footer>

    </main>

</div>

</body>
</html>