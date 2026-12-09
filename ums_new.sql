-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 05:25 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ums_new`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_policies`
--

CREATE TABLE `academic_policies` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `content` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `academic_policies`
--

INSERT INTO `academic_policies` (`id`, `title`, `description`, `content`) VALUES
(1, 'Attendance Requirements', 'Students must maintain regular attendance in all classes to fulfill the university\'s attendance policy.', 'Students are expected to attend at least 60% of their scheduled classes. Regular attendance and active participation are required. Students with attendance below the minimum requirement may not be allowed to sit for the final examination, subject to university regulations.'),
(2, 'Grading System', 'Students are evaluated based on their academic performance through assignments, quizzes, class tests, mid-term, and final examinations.', 'Full Policy Details: The university follows a grading system based on total marks obtained in each course. Students receive letter grades and corresponding grade points according to their performance. The final grade is calculated based on assessment results, including attendance, assignments, quizzes, mid-term, and final examinations. Students must meet the minimum passing requirements to successfully complete the course.'),
(3, 'CGPA Calculation Rules', 'CGPA represents a student\'s overall academic performance based on grade points earned in all completed courses.', 'CGPA is calculated by dividing the total quality points earned by the total credit hours completed.');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_main_admin` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `full_name`, `email`, `password`, `created_at`, `is_main_admin`, `is_active`) VALUES
(1, 'Main Admin', 'nibeditamallik07@gmail.com', '$2y$10$Jqk2XO6vtzWPzv8jt6C1Y.vJUiZN9UM75ooyEPV3IjyiUTV.2pk/G', '2026-12-09 13:26:22', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `announcements`
--

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `message`, `created_at`) VALUES
(1, 'Final Examination Result Publication', 'All students are hereby informed that the Final Examination Results will be published on 5 January 2027.', '2026-12-09 13:30:23'),
(2, 'University Holiday Notice', 'This is to inform all students that the university will remain closed on 16 December 2026 on the occasion of Victory Day. All academic and administrative activities will remain suspended for the day. Regular activities will resume on the next working day.', '2026-12-09 13:31:51');

-- --------------------------------------------------------

--
-- Table structure for table `assignment_assessment`
--

CREATE TABLE `assignment_assessment` (
  `id` int(11) NOT NULL,
  `course_name` varchar(255) NOT NULL,
  `course_code` varchar(50) DEFAULT NULL,
  `section_type` varchar(100) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `assignment_assessment`
--

INSERT INTO `assignment_assessment` (`id`, `course_name`, `course_code`, `section_type`, `title`, `description`) VALUES
(1, 'Artificial Intelligence', 'CSE 422', 'Assignment Guidelines', 'Artificial Intelligence Concepts and Applications', '1.Assignments must be submitted within the given deadline.\r\n2.Write answers clearly and in your own words.\r\n3.Include relevant examples, diagrams, or illustrations where necessary.\r\n4.Mention references or sources if used.\r\n5.Submit assignments in PDF or printed format as instructed by the teacher.\r\n6.Late submissions may not be accepted.'),
(2, 'Theory of Computation', 'CSE 422', 'Assessment Criteria', 'Assesment Criteria', 'Class Attendance and Participation –10%\r\nClass Tests-20%\r\nQuizzes –10%\r\nAssignments – 20%\r\nFinal Examination – 40%');

-- --------------------------------------------------------

--
-- Table structure for table `campus_clubs`
--

CREATE TABLE `campus_clubs` (
  `id` int(11) NOT NULL,
  `club_name` varchar(255) NOT NULL,
  `club_icon` varchar(100) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `activities` text DEFAULT NULL,
  `registration_status` varchar(50) DEFAULT 'Open',
  `registration_start` date DEFAULT NULL,
  `registration_deadline` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `campus_clubs`
--

INSERT INTO `campus_clubs` (`id`, `club_name`, `club_icon`, `category`, `description`, `activities`, `registration_status`, `registration_start`, `registration_deadline`) VALUES
(1, 'Cultural Club', '🎭', 'Culture', 'Cultural activities, creativity ও talent development-এর জন্য club।', 'Cultural programs, music, dance, drama', 'Open', '2026-12-08', '2026-12-17'),
(2, 'Sports Club', '⚽', 'Sports', 'Sports activities ও physical fitness উন্নয়নের জন্য club।', 'Football, cricket, tournaments, sports events', 'Closed', '2026-11-29', '2026-12-06'),
(3, 'Computer & Programming Club', '💻', 'Technology', 'Programming শেখা, coding competitions ও skill development-এর জন্য club।', 'Coding contests, workshops, programming sessions', 'Closed', '2026-11-24', '2026-12-07');

-- --------------------------------------------------------

--
-- Table structure for table `campus_club_features`
--

CREATE TABLE `campus_club_features` (
  `id` int(11) NOT NULL,
  `feature_name` varchar(255) NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `campus_events`
--

CREATE TABLE `campus_events` (
  `id` int(11) NOT NULL,
  `event_title` varchar(255) NOT NULL,
  `event_category` varchar(100) DEFAULT NULL,
  `event_description` text DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `event_time` time DEFAULT NULL,
  `event_location` varchar(255) DEFAULT NULL,
  `registration_status` varchar(50) DEFAULT 'Open',
  `registration_start` date DEFAULT NULL,
  `registration_deadline` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `campus_events`
--

INSERT INTO `campus_events` (`id`, `event_title`, `event_category`, `event_description`, `event_date`, `event_time`, `event_location`, `registration_status`, `registration_start`, `registration_deadline`) VALUES
(1, 'CSE Fest', 'Academic and Cultural Festival', 'CSE Fest is an exciting departmental event that brings together students to showcase their technical skills, creativity, and teamwork. The event includes programming contests, project exhibitions, tech quizzes, gaming competitions, and cultural activities. It provides students with opportunities to learn, collaborate, and celebrate innovation in Computer Science and Engineering.', '2026-12-06', '00:00:10', 'University Campus', 'Open', '2026-11-25', '2026-12-01'),
(2, 'Programming Compition', 'Technology', 'A programming competition where CSE students solve coding problems using logical thinking and problem-solving skills. It encourages students to improve their programming abilities, develop algorithms, and compete with others in a challenging environment.', '2026-12-30', '00:00:10', 'University Campus', 'Open', '2026-12-08', '2026-12-23'),
(3, 'University Cultural Festival', 'Cultural and Entertainment', 'A university-wide cultural event that brings students together to celebrate creativity, talent, and cultural diversity. The festival includes music, dance performances, singing, drama, art exhibitions, and traditional cultural activities. It provides students with an opportunity to showcase their talents and enjoy a vibrant campus atmosphere.', '2026-12-24', '00:00:10', 'University Campus', 'Open', '2026-12-07', '2026-12-16');

-- --------------------------------------------------------

--
-- Table structure for table `campus_facilities`
--

CREATE TABLE `campus_facilities` (
  `id` int(11) NOT NULL,
  `facility_name` varchar(255) NOT NULL,
  `facility_icon` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `opening_hours` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `contact_info` varchar(255) DEFAULT NULL,
  `additional_details` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `campus_facilities`
--

INSERT INTO `campus_facilities` (`id`, `facility_name`, `facility_icon`, `description`, `opening_hours`, `location`, `contact_info`, `additional_details`) VALUES
(1, 'Library', '📚', 'The university library provides a quiet and comfortable environment for students to read, study, and conduct research.', '10 am-6pm', 'Main Academic Building', '1stop@metrouni.edu.bd', 'The library offers academic books, reference materials, journals, newspapers, and study spaces for students and faculty members.'),
(2, 'Computer Lab', '🖥️', 'The computer lab provides modern computing facilities to support students\' practical learning and technical skills.', '10 am-6pm', 'Main Academic Building', '1stop@metrouni.edu.bd', 'The lab includes computers, internet access, programming software, and other digital learning resources.'),
(3, 'Medical Support', '🏥', 'The university medical center provides basic healthcare and medical support for students, teachers, and staff.', '10 am-6pm', 'Main Academic Building', '', 'Basic health checkups, first aid, medical consultations, and emergency support are available.');

-- --------------------------------------------------------

--
-- Table structure for table `club_registrations`
--

CREATE TABLE `club_registrations` (
  `id` int(11) NOT NULL,
  `club_name` varchar(255) NOT NULL,
  `student_name` varchar(150) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `department` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_information`
--

CREATE TABLE `course_information` (
  `id` int(11) NOT NULL,
  `section_type` varchar(100) NOT NULL,
  `course_code` varchar(50) NOT NULL,
  `course_credit` decimal(4,2) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `details` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_information`
--

INSERT INTO `course_information` (`id`, `section_type`, `course_code`, `course_credit`, `title`, `description`, `details`) VALUES
(1, 'Course Syllabus', '', 0.00, 'Artificial intelligence', '1.Introduction to Artificial Intelligence\r\n2.Intelligent Agents\r\n3.Problem Solving and Search Algorithms\r\n4.Uninformed and Informed Search\r\nKnowledge Representation and Reasoning\r\n5.Expert Systems\r\n6.Machine Learning Fundamentals\r\n7.Neural Networks', '1.Understand the fundamental concepts and principles of Artificial Intelligence.\r\n2.Identify different types of intelligent agents and their functions.\r\n3.Apply search algorithms to solve AI-related problems.\r\n4.Understand knowledge representation and reasoning techniques.\r\n5.Gain basic knowledge of machine learning and neural networks.\r\n6.Explore real-world applications and ethical issues of AI'),
(2, 'Course Outline', 'CSE 422', 3.00, 'Artificial Intelligence', 'This course is designed to introduce students to the fundamental concepts, techniques, and applications of Artificial Intelligence. It helps students understand how intelligent systems simulate human-like problem-solving, learning, and decision-making. The course develops analytical thinking and problem-solving skills while preparing students to understand and apply AI technologies in real-world situations.', '1.Introduction to Artificial Intelligence and its history.\r\n2.Intelligent Agents and their environments.\r\n3.Problem-solving techniques and search algorithms.\r\n4.Uninformed and informed search strategies.\r\n5.Knowledge Representation and Logical Reasoning.\r\n6.Expert Systems and decision-making.\r\n7.Machine Learning fundamentals.\r\n8.Artificial Neural Networks.\r\n9.Natural Language Processing.'),
(3, 'Credit Distribution', '', 4.50, 'Artificial Intelligence', '3.0', '1.5'),
(4, 'Credit Distribution', '', 3.00, 'Theory of Computation', '3.0', '0.0'),
(5, 'Course Prerequisites', '', 0.00, 'Artificial Intelligence', 'Basic Programming, Mathematics, Logic, and Problem-Solving Skills.', 'Students should have basic knowledge of programming (C/C++ or Python), fundamental mathematics, algorithms, and logical reasoning to understand AI concepts and techniques.');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `dept_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `hod` varchar(150) DEFAULT NULL,
  `programs` text DEFAULT NULL,
  `careers` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `dept_name`, `description`, `hod`, `programs`, `careers`) VALUES
(1, 'Computer Science and Engineering', 'The Department of Computer Science and Engineering (CSE) provides quality education in computing, programming, software development, and modern technologies. It focuses on developing students\' technical knowledge, problem-solving skills, and practical experience to prepare them for the IT industry and research.', 'Md.Mahfujul Hasan', 'B.Sc. in Computer Science and Engineering (CSE)\r\nM.Sc. in Computer Science and Engineering (CSE)', 'Software Engineer, Web Developer, Mobile App Developer, Data Scientist, AI Engineer, Cybersecurity Analyst, Database Administrator, Network Engineer, System Analyst, IT Manager and Lecturer.'),
(2, 'Business Administration', 'The Department of Bachelor of Arts (BA) provides quality education in humanities, literature, language, history, and social sciences. It focuses on developing students\' communication, critical thinking, analytical, and research skills to prepare them for diverse professional careers.', 'Debashish Roy', 'B.A. (Honours)\r\nM.A. (Master of Arts)', 'Teacher, Lecturer, Writer, Journalist, Editor, Researcher, Content Developer, Public Relations Officer, Human Resource Officer and Civil Service Professional.'),
(3, 'Law', 'The Department of Law provides quality education in legal studies, constitutional law, human rights, and the judicial system. It focuses on developing students\' legal knowledge, analytical thinking, research, and advocacy skills to prepare them for careers in the legal profession.', 'Gazi Saiful Hasan', 'LL.B. (Honours)\r\nLL.M. (Master of Laws)', 'Advocate, Lawyer, Judge, Legal Advisor, Corporate Lawyer, Legal Consultant, Public Prosecutor, Human Rights Officer, Legal Researcher and Lecturer.'),
(4, 'English', 'The Department of English provides quality education in English language, literature, linguistics, and communication skills. It focuses on developing students\' reading, writing, speaking, critical thinking, and analytical abilities to prepare them for academic and professional careers.', 'Anik Biswas', 'B.A. in English (Honours)\r\nM.A. in English', 'English Teacher, Lecturer, Writer, Journalist, Editor, Content Writer, Translator, Researcher, Communication Specialist and Public Relations Officer.');

-- --------------------------------------------------------

--
-- Table structure for table `event_registrations`
--

CREATE TABLE `event_registrations` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `student_name` varchar(150) NOT NULL,
  `department` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

CREATE TABLE `exams` (
  `id` int(11) NOT NULL,
  `course_name` varchar(255) NOT NULL,
  `exam_date` date NOT NULL,
  `exam_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exams`
--

INSERT INTO `exams` (`id`, `course_name`, `exam_date`, `exam_time`) VALUES
(1, 'Artificial Intelligence', '2026-12-21', '02:30:00'),
(2, 'Theory of Computation', '2026-12-27', '02:30:00'),
(3, 'Software Engineering & Design Pattern', '2026-12-23', '02:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `exam_information`
--

CREATE TABLE `exam_information` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `page_key` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `exam_information`
--

INSERT INTO `exam_information` (`id`, `title`, `description`, `page_key`) VALUES
(1, 'Types of Examinations', 'The university conducts different types of examinations, including Mid-Term Examinations, Final Examinations, Class Tests, Quizzes, and Practical Examinations. These assessments evaluate students\' academic performance and understanding of course materials.', 'exam_types'),
(2, 'Examination Rules and Regulations', 'All students must follow the university examination rules and regulations. Students must arrive at the examination hall on time, bring their valid student ID and admit card, and maintain proper discipline throughout the examination.', 'exam_rules'),
(3, 'Examination Registration Guidelines', 'Students must complete their examination registration within the announced deadline. They should ensure that all required information is correct and that any applicable examination fees are paid before the registration deadline.', 'exam_registration'),
(4, 'Examination Admit Card Guidelines', 'Students must collect or download their examination admit cards before the examination. They should check all details carefully and bring a printed copy of the admit card along with their valid student ID to the examination hall.', 'admit_card');

-- --------------------------------------------------------

--
-- Table structure for table `important_contacts`
--

CREATE TABLE `important_contacts` (
  `id` int(11) NOT NULL,
  `contact_name` varchar(255) NOT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `link_text` varchar(255) DEFAULT NULL,
  `contact_info` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `important_contacts`
--

INSERT INTO `important_contacts` (`id`, `contact_name`, `icon`, `description`, `link_text`, `contact_info`) VALUES
(1, 'Administration Office', '', 'The Academic Office manages academic activities and ensures the smooth operation of educational programs. It handles course registration, examination schedules, academic records, results, class routines, and student academic support services.', 'Academic Support', '1stop@metrouni.edu.bd'),
(2, 'Academic office', '', 'The Administration Office manages the university\'s daily administrative activities and ensures smooth institutional operations. It handles student records, official documentation, admission support, academic coordination, staff management, and general administrative services.', 'Official university administration and registrar information.', '1stop@metrouni.edu.bd');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `student_id` varchar(50) NOT NULL,
  `department` varchar(150) NOT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `full_name`, `email`, `password`, `student_id`, `department`, `is_verified`, `created_at`) VALUES
(1, 'Nibedita', 'nibeditamallik2004@gmail.com', '$2y$10$3gx/V7ha2Pvs1D1wXWTLwOAyMEBuoB/iFrBTUVqNOy1EYczTmQP9K', '241-115-154', 'CSE', 1, '2026-12-09 13:11:37');

-- --------------------------------------------------------

--
-- Table structure for table `study_resources`
--

CREATE TABLE `study_resources` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(500) DEFAULT NULL,
  `external_url` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `study_resources`
--

INSERT INTO `study_resources` (`id`, `title`, `type`, `description`, `file_path`, `external_url`) VALUES
(1, 'Software Engineering & Design Patterns', 'lecture_notes', 'These lecture notes cover fundamental software engineering concepts, software development life cycle (SDLC), requirement analysis, software design principles, UML diagrams, and common design patterns such as Singleton, Factory Method, Observer, and Strategy. They help students understand software development processes and design techniques.', 'uploads/study_resources/ec35437fd79bcc0f.pdf', '');

-- --------------------------------------------------------

--
-- Table structure for table `university_info`
--

CREATE TABLE `university_info` (
  `id` int(11) NOT NULL,
  `university_name` varchar(255) DEFAULT NULL,
  `established_year` varchar(20) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `campus_description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `university_info`
--

INSERT INTO `university_info` (`id`, `university_name`, `established_year`, `location`, `about`, `campus_description`) VALUES
(1, 'Metropolitan University', '2003', 'Bateshwar,Sylhet,Bangladesh', 'Metropolitan University is dedicated to providing quality higher education and creating opportunities for students to achieve academic and professional excellence. The university focuses on innovation, research, practical learning, and skill development to prepare students for future challenges.', 'The Metropolitan University campus offers a welcoming and student-friendly learning environment. It provides modern classrooms, computer labs, library facilities, and other essential campus services. The campus encourages academic growth, creativity, teamwork, and extracurricular activities.');

-- --------------------------------------------------------

--
-- Table structure for table `workshops`
--

CREATE TABLE `workshops` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `topics` text DEFAULT NULL,
  `workshop_date` date DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `workshops`
--

INSERT INTO `workshops` (`id`, `title`, `description`, `topics`, `workshop_date`, `location`) VALUES
(1, 'Web Development Workshop', 'This workshop introduces students to modern web development technologies and helps them develop practical skills for creating responsive and interactive websites.', 'HTML and CSS Fundamentals\r\nJavaScript Basics\r\nResponsive Web Design\r\nPHP and MySQL\r\nWebsite Development Project', '2026-12-16', 'Main Academic Building'),
(2, 'Career Development Seminar', 'This seminar helps students prepare for their future careers by improving professional skills, communication abilities, and job interview techniques.', 'Career Planning\r\nCV and Resume Writing\r\nInterview Preparation\r\nCommunication Skills\r\nProfessional Development', '2026-12-14', 'Main Academic Building'),
(3, 'Research & Innovation session', 'This session encourages students to explore research opportunities, develop innovative ideas, and improve their problem-solving and critical thinking skills.', 'Introduction to Research\r\nResearch Methodology\r\nData Collection and Analysis\r\nInnovation and Creative Thinking\r\nProject Development', '2026-12-22', 'Main Academic Building');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_policies`
--
ALTER TABLE `academic_policies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `assignment_assessment`
--
ALTER TABLE `assignment_assessment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `campus_clubs`
--
ALTER TABLE `campus_clubs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `campus_club_features`
--
ALTER TABLE `campus_club_features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `campus_events`
--
ALTER TABLE `campus_events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `campus_facilities`
--
ALTER TABLE `campus_facilities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `club_registrations`
--
ALTER TABLE `club_registrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_information`
--
ALTER TABLE `course_information`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exams`
--
ALTER TABLE `exams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `exam_information`
--
ALTER TABLE `exam_information`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `important_contacts`
--
ALTER TABLE `important_contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `study_resources`
--
ALTER TABLE `study_resources`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `university_info`
--
ALTER TABLE `university_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `workshops`
--
ALTER TABLE `workshops`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_policies`
--
ALTER TABLE `academic_policies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `assignment_assessment`
--
ALTER TABLE `assignment_assessment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `campus_clubs`
--
ALTER TABLE `campus_clubs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `campus_club_features`
--
ALTER TABLE `campus_club_features`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `campus_events`
--
ALTER TABLE `campus_events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `campus_facilities`
--
ALTER TABLE `campus_facilities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `club_registrations`
--
ALTER TABLE `club_registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_information`
--
ALTER TABLE `course_information`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `event_registrations`
--
ALTER TABLE `event_registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `exams`
--
ALTER TABLE `exams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `exam_information`
--
ALTER TABLE `exam_information`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `important_contacts`
--
ALTER TABLE `important_contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `study_resources`
--
ALTER TABLE `study_resources`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `workshops`
--
ALTER TABLE `workshops`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
