<?php  
require_once "auth.php";  
require_once "db.php";  
  
$student_id = (int) $_SESSION["student_id"];  
  
$stmt = $conn->prepare(  
    "SELECT full_name, email, student_id, department  
     FROM students WHERE id = ?"  
);  
  
$stmt->bind_param("i", $student_id);  
$stmt->execute();  
  
$student = $stmt->get_result()->fetch_assoc();  
  
if (!$student) {  
    session_destroy();  
    header("Location: login.php");  
    exit();  
}  
  
$studentName = $student["full_name"];  
$firstLetter = strtoupper(substr($studentName, 0, 1));  
?>  <!DOCTYPE html>  <html lang="en">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>Clubs & Events | University Management System</title>  
    <link rel="stylesheet" href="style.css">  
</head>  <body class="clubs-new">  <div class="ce-layout">  <!-- SIDEBAR -->  
<aside class="ce-sidebar">  

    <div class="ce-brand">  
        <div class="ce-brand-icon">U</div>  
        <div>  
            <h2>University</h2>  
            <span>Management System</span>  
        </div>  
    </div>  

    <p class="ce-menu-label">MAIN MENU</p>  

    <nav class="ce-menu">  
        <a href="profile.php">  
            <span>👤</span> My Profile  
        </a>  

        <a href="dashboard.php"><span>▦</span> Student Dashboard</a>  
        <a href="academics.php"><span>▤</span> Academic Management</a>  
        <a href="campus.php"><span>⌂</span> Campus Information</a>  
        <a href="clubs.php" class="active"><span>♧</span> Clubs & Events</a>  
    </nav>  

    <!-- SIDEBAR BOTTOM -->  
    <div class="ce-sidebar-bottom">  

        <a href="settings.php">  
            <span>⚙</span>  
            Settings  
        </a>  

        <a href="#event-contact">  
            <span>?</span>  
            Help & Support  
        </a>  

        <a href="logout.php">  
            <span>⇥</span>  
            Logout  
        </a>  

    </div>  

</aside>  


<!-- MAIN CONTENT -->  
<main class="ce-main">  

    <!-- TOPBAR -->  
    <header class="ce-topbar">  

        <div>  
            <p class="ce-breadcrumb">Pages / Clubs & Events</p>  
            <h3>Clubs & Events Management</h3>  
        </div>  

        <div class="ce-top-right">  

            <div class="ce-student-profile">  

                <div class="ce-profile">  
                    <?php echo htmlspecialchars($firstLetter); ?>  
                </div>  

                <div class="ce-profile-info">  
                    <strong>  
                        <?php echo htmlspecialchars($studentName); ?>  
                    </strong>  
                    <span>Student Account</span>  
                </div>  

            </div>  

        </div>  

    </header>  


    <!-- HERO -->  
    <section class="ce-hero">  

        <div class="ce-hero-content">  
            <span class="ce-eyebrow">CAMPUS LIFE & COMMUNITY</span>  

            <h1>Connect. Participate. <span>Grow.</span></h1>  

            <p>  
                Discover student clubs, join exciting campus events,  
                attend workshops and seminars, and make your university  
                experience more meaningful.  
            </p>  

            <a href="#university-clubs" class="ce-hero-btn">  
                Explore Clubs <span>→</span>  
            </a>  
        </div>  

        <div class="ce-hero-art">  
            <div class="ce-art-circle"></div>  

            <div class="ce-people">  
                <div class="ce-person person-one">  
                    <div class="ce-head"></div>  
                    <div class="ce-body"></div>  
                </div>  

                <div class="ce-person person-two">  
                    <div class="ce-head"></div>  
                    <div class="ce-body"></div>  
                </div>  

                <div class="ce-person person-three">  
                    <div class="ce-head"></div>  
                    <div class="ce-body"></div>  
                </div>  
            </div>  

            <div class="ce-hero-caption">  
                Together We Achieve More  
            </div>  
        </div>  

    </section>  


    <!-- INTRODUCTION -->  
    <section class="ce-section">  

        <div class="ce-section-heading">  
            <span class="ce-section-tag">STUDENT ENGAGEMENT</span>  
            <h2>Explore Campus Life</h2>  
            <p>  
                Get involved in activities that help you develop skills,  
                build friendships and discover new interests.  
            </p>  
        </div>  

        <div class="ce-intro-grid">  

            <div class="ce-intro-card">  
                <div class="ce-intro-icon blue">♧</div>  
                <h3>Student Clubs</h3>  
                <p>Join communities based on your interests and talents.</p>  

                <a href="#university-clubs" class="ce-event-link">  
                    View Details →  
                </a>  
            </div>  

            <div class="ce-intro-card">  
                <div class="ce-intro-icon purple">🎉</div>  
                <h3>Campus Events</h3>  
                <p>Participate in university celebrations and activities.</p>  

                <a href="#upcoming-events" class="ce-event-link">  
                    View Details →  
                </a>  
            </div>  

            <div class="ce-intro-card">  
                <div class="ce-intro-icon orange">🎤</div>  
                <h3>Workshops & Seminars</h3>  
                <p>Learn from sessions, discussions and practical experiences.</p>  

                <a href="#workshops" class="ce-event-link">  
                    View Details →  
                </a>  
            </div>  

        </div>  

    </section>  


    <!-- UNIVERSITY CLUBS -->  
    <section class="ce-section" id="university-clubs">  

        <div class="ce-section-heading ce-heading-row">  

            <div>  
                <span class="ce-section-tag">JOIN A COMMUNITY</span>  
                <h2>University Clubs</h2>  
                <p>Find a club that matches your interests and passion.</p>  
            </div>  

            <span class="ce-heading-label">  
                Explore Student Communities  
            </span>  

        </div>  

        <div class="ce-club-grid">  

            <!-- COMPUTER & PROGRAMMING CLUB -->  
            <div class="ce-club-card">  
                <div class="ce-club-cover cover-blue">  
                    <span>💻</span>  
                    <small>TECHNOLOGY</small>  
                </div>  

                <div class="ce-club-info">  
                    <h3>Computer & Programming Club</h3>  
                    <p>Explore coding, technology, programming contests and innovation.</p>  

                    <div class="ce-club-bottom">  
                        <span>Technology Club</span>  
                        <a href="club_details.php?club=programming">  
                            Learn More →  
                        </a>  
                    </div>  
                </div>  
            </div>  


            <!-- CULTURAL CLUB -->  
            <div class="ce-club-card">  
                <div class="ce-club-cover cover-purple">  
                    <span>📸</span>  
                    <small>CREATIVITY</small>  
                </div>  

                <div class="ce-club-info">  
                    <h3>Cultural Club</h3>  
                    <p>Celebrate culture through music, art, dance and creative activities.</p>  

                    <div class="ce-club-bottom">  
                        <span>Cultural Activities</span>  
                        <a href="club_details.php?club=cultural">  
                            Learn More →  
                        </a>  
                    </div>  
                </div>  
            </div>  


            <!-- ENVIRONMENT CLUB -->  
            <div class="ce-club-card">  
                <div class="ce-club-cover cover-green">  
                    <span>🌱</span>  
                    <small>ENVIRONMENT</small>  
                </div>  

                <div class="ce-club-info">  
                    <h3>Environment Club</h3>  
                    <p>Promote environmental awareness and sustainable campus activities.</p>  

                    <div class="ce-club-bottom">  
                        <span>Social Activities</span>  
                        <a href="club_details.php?club=environment">  
                            Learn More →  
                        </a>  
                    </div>  
                </div>  
            </div>  


            <!-- SPORTS CLUB -->  
            <div class="ce-club-card">  
                <div class="ce-club-cover cover-orange">  
                    <span>⚽</span>  
                    <small>SPORTS</small>  
                </div>  

                <div class="ce-club-info">  
                    <h3>Sports Club</h3>  
                    <p>Take part in sports competitions, fitness and recreational activities.</p>  

                    <div class="ce-club-bottom">  
                        <span>Sports & Fitness</span>  
                        <a href="club_details.php?club=sports">  
                            Learn More →  
                        </a>  
                    </div>  
                </div>  
            </div>  

        </div>  

    </section>  


    <!-- UPCOMING EVENTS -->  
    <section class="ce-section" id="upcoming-events">  

        <div class="ce-section-heading">  
            <span class="ce-section-tag">DON'T MISS OUT</span>  
            <h2>Upcoming Events</h2>  
            <p>Stay informed about activities happening around campus.</p>  
        </div>  

        <div class="ce-event-list">  

            <div class="ce-event-card">  

                <div class="ce-event-date">  
                    <strong>15</strong>  
                    <span>NOV</span>  
                </div>  

                <div class="ce-event-details">  
                    <span class="ce-event-category blue-text">CULTURAL EVENT</span>  
                    <h3>University Cultural Festival</h3>  
                    <p>Celebrate creativity, music and cultural performances.</p>  

                    <div class="ce-event-meta">  
                        <span>◷ Event Schedule: To be announced</span>  
                        <span>⌖ University Campus</span>  
                    </div>  
                </div>  

                <a href="event_details.php?id=1" class="ce-event-link">Details →</a>  
            </div>  


            <div class="ce-event-card">  

                <div class="ce-event-date purple-date">  
                    <strong>20</strong>  
                    <span>NOV</span>  
                </div>  

                <div class="ce-event-details">  
                    <span class="ce-event-category purple-text">TECHNOLOGY</span>  
                    <h3>Programming Competition</h3>  
                    <p>Showcase your problem-solving and programming skills.</p>  

                    <div class="ce-event-meta">  
                        <span>◷ Event Schedule: To be announced</span>  
                        <span>⌖ Computer Lab</span>  
                    </div>  
                </div>  

                <a href="event_details.php?id=2" class="ce-event-link">Details →</a>  

            </div>  


            <div class="ce-event-card">  

                <div class="ce-event-date green-date">  
                    <strong>25</strong>  
                    <span>NOV</span>  
                </div>  

                <div class="ce-event-details">  
                    <span class="ce-event-category green-text">TECHNOLOGY EVENT</span>  
                    <h3>CSE Fest</h3>  
                    <p>Celebrate technology,creativity,programming and innovation with fellow CSE students.</p>  

                    <div class="ce-event-meta">  
                        <span>◷ Event Schedule: To be announced</span>  
                        <span>⌖ University Campus</span>  
                    </div>  
                </div>  

               <a href="event_details.php?id=3" class="ce-event-link">Details →</a>  

            </div>  

        </div>  

    </section>  


    <!-- WORKSHOPS & SEMINARS -->  
    <section class="ce-section" id="workshops">  

        <div class="ce-section-heading">  
            <span class="ce-section-tag">LEARN SOMETHING NEW</span>  
            <h2>Workshops & Seminars</h2>  
            <p>Improve your knowledge and professional skills through learning sessions.</p>  
        </div>  

        <div class="ce-workshop-grid">  

            <div class="ce-workshop-card">  
                <div class="ce-workshop-icon">💡</div>  
                <span class="ce-workshop-type">WORKSHOP</span>  
                <h3>Web Development Workshop</h3>  
                <p>Learn the fundamentals of modern website design and development.</p>  

                <div class="ce-workshop-footer">  
                    <span>Practical Learning</span>  
                    <a href="workshop_details.php?workshop=web-development">View Details →</a>  
                </div>  
            </div>  


            <div class="ce-workshop-card">  
                <div class="ce-workshop-icon purple-bg">🎙️</div>  
                <span class="ce-workshop-type">SEMINAR</span>  
                <h3>Career Development Seminar</h3>  
                <p>Explore career opportunities, professional skills and future planning.</p>  

                <div class="ce-workshop-footer">  
                    <span>Career Guidance</span>  
                    <a href="workshop_details.php?workshop=career-development">View Details →</a>  
                </div>  
            </div>  


            <div class="ce-workshop-card">  
                <div class="ce-workshop-icon green-bg">🔬</div>  
                <span class="ce-workshop-type">WORKSHOP</span>  
                <h3>Research & Innovation Session</h3>  
                <p>Discover research methods, creative thinking and innovation.</p>  

                <div class="ce-workshop-footer">  
                    <span>Research Learning</span>  
                    <a href="workshop_details.php?workshop=research-innovation">View Details →</a>  
                </div>  
            </div>  

        </div>  

    </section>  


   
    <!-- CAMPUS LIFE SECTION -->
<section class="ce-section">
    <div class="ce-registration-panel">
        <div class="ce-registration-content">
            <span class="ce-section-tag">YOUR CAMPUS JOURNEY</span>
            <h2>Make the Most of Campus Life!</h2>
            <p>
                Discover new interests, meet fellow students, and take part
                in activities that make your university experience memorable.
            </p>
        </div>

        <div class="ce-registration-art">
            <div class="ce-registration-circle">
                <span>🎓</span>
            </div>
            <div class="ce-registration-star">✦</div>
            <div class="ce-registration-star second-star">✧</div>
        </div>
    </div>
</section> 


    <!-- FOOTER -->  
    <footer class="ce-footer">  
        <p>© 2026 University Management System. All Rights Reserved.</p>  
        <span>Clubs & Events Portal</span>  
    </footer>  

</main>

</div>  </body>  
</html>  
Deko code