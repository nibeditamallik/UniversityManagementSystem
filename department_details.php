<?php
require_once "auth.php";
require_once "db.php";

// Get department ID from URL
$deptId = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

if ($deptId <= 0) {
    exit("Invalid department ID.");
}

// Get department information from database
$stmt = $conn->prepare(
    "SELECT * FROM departments WHERE id = ?"
);

$stmt->bind_param("i", $deptId);
$stmt->execute();

$result = $stmt->get_result();
$dept = $result->fetch_assoc();

$stmt->close();

if (!$dept) {
    http_response_code(404);
    exit("Department not found.");
}

// Convert comma-separated or line-separated text into lists
function makeList($value) {
    $items = preg_split("/[\r\n,]+/", $value ?? "");
    return array_filter(array_map("trim", $items));
}

$programs = makeList($dept["programs"]);
$careers = makeList($dept["careers"]);

$deptName = htmlspecialchars($dept["dept_name"] ?? "");
$description = htmlspecialchars($dept["description"] ?? "");
$hod = htmlspecialchars($dept["hod"] ?? "");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
<?php echo $deptName; ?> | University Management System
</title>

<link rel="stylesheet" href="style.css">

<style>

.cp-detail-container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
}

.cp-detail-card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    margin-bottom: 25px;
    box-shadow: 0 3px 15px rgba(0,0,0,.06);
}

.cp-detail-card h1 {
    color: #245fbd;
    margin: 15px 0;
}

.cp-detail-card h2 {
    margin-bottom: 20px;
    color: #26334a;
}

.cp-detail-card p {
    color: #68758a;
    line-height: 1.8;
}

.cp-detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 15px;
}

.cp-detail-item {
    background: #f4f7fc;
    padding: 18px;
    border-radius: 10px;
    color: #34445c;
}

.cp-back-link {
    display: inline-block;
    margin-bottom: 20px;
    color: #245fbd;
    text-decoration: none;
    font-weight: bold;
}

</style>

</head>

<body class="ums-pro-dashboard">

<main class="pro-main">

<div class="pro-content cp-detail-container">

    <a href="campus.php#departments"
       class="cp-back-link">
        ← Back to Campus Information
    </a>

    <!-- Department Information -->

    <section class="cp-detail-card">

        <div style="font-size:40px;">🏛️</div>

        <h1><?php echo $deptName; ?></h1>

        <p>
            <?php echo nl2br($description); ?>
        </p>

        <h3 style="margin-top:20px;">Head of Department</h3>

        <p>
            <?php echo $hod !== "" ? $hod : "Information not available"; ?>
        </p>

    </section>


    <!-- Available Programs -->

    <section class="cp-detail-card">

        <h2>Available Programs</h2>

        <div class="cp-detail-grid">

            <?php if (!empty($programs)): ?>

                <?php foreach ($programs as $program): ?>

                    <div class="cp-detail-item">
                        📘 <?php echo htmlspecialchars($program); ?>
                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No program information available.</p>

            <?php endif; ?>

        </div>

    </section>


    <!-- Career Opportunities -->

    <section class="cp-detail-card">

        <h2>Career Opportunities</h2>

        <div class="cp-detail-grid">

            <?php if (!empty($careers)): ?>

                <?php foreach ($careers as $career): ?>

                    <div class="cp-detail-item">
                        🎯 <?php echo htmlspecialchars($career); ?>
                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No career information available.</p>

            <?php endif; ?>

        </div>

    </section>

</div>

</main>

</body>
</html>