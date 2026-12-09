<?php
require_once "auth.php";
require_once "db.php";

// Resource categories
$categories = [
    "lecture_notes" => "Lecture Notes",
    "previous_questions" => "Previous Year Questions",
    "reference_books" => "Reference Books",
    "lab_manuals" => "Lab Manuals"
];

// Get selected category
$type = $_GET["type"] ?? "";

// Check valid category
if (!array_key_exists($type, $categories)) {
    die("Invalid Study Resource Category.");
}

$pageTitle = $categories[$type];

// Fetch resources from database
$stmt = $conn->prepare(
    "SELECT * FROM study_resources WHERE type = ? ORDER BY id DESC"
);

$stmt->bind_param("s", $type);
$stmt->execute();

$resources = $stmt->get_result();

function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo e($pageTitle); ?> | UMS</title>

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

.container {
    max-width: 1100px;
    margin: auto;
    padding: 35px 25px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 30px;
}

.header p {
    color: #7d899d;
    margin-top: 10px;
}

.back-btn {
    background: #172b4d;
    color: white;
    text-decoration: none;
    padding: 12px 18px;
    border-radius: 7px;
}

.resource-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 22px;
}

.resource-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
}

.resource-icon {
    font-size: 30px;
    margin-bottom: 15px;
}

.resource-card h3 {
    color: #245fbd;
    margin-bottom: 12px;
}

.resource-card p {
    color: #748197;
    line-height: 1.6;
    margin-bottom: 20px;
}

.resource-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.resource-actions a {
    display: inline-block;
    text-decoration: none;
    padding: 10px 15px;
    border-radius: 6px;
    font-size: 14px;
}

.download-btn {
    background: #245fbd;
    color: white;
}

.link-btn {
    background: #e9effa;
    color: #245fbd;
}

.empty {
    background: white;
    padding: 35px;
    text-align: center;
    border-radius: 12px;
    color: #7d899d;
}

@media(max-width:600px) {
    .container {
        padding: 22px 15px;
    }
}

</style>

</head>

<body>

<div class="container">

    <div class="header">

        <div>
            <h1><?php echo e($pageTitle); ?></h1>

            <p>
                Explore your academic learning materials.
            </p>
        </div>

        <a href="academics.php" class="back-btn">
            Back to Academics
        </a>

    </div>


    <div class="resource-list">

        <?php if ($resources->num_rows > 0): ?>

            <?php while ($row = $resources->fetch_assoc()): ?>

                <div class="resource-card">

                    <div class="resource-icon">📚</div>

                    <h3>
                        <?php echo e($row["title"]); ?>
                    </h3>

                    <p>
                        <?php echo nl2br(e($row["description"])); ?>
                    </p>

                    <div class="resource-actions">

                        <?php if (!empty($row["file_path"])): ?>

                            <a
                                href="<?php echo e($row["file_path"]); ?>"
                                class="download-btn"
                                download
                            >
                                Download PDF
                            </a>

                        <?php endif; ?>


                        <?php if (!empty($row["external_url"])): ?>

                            <a
                                href="<?php echo e($row["external_url"]); ?>"
                                class="link-btn"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Open Resource
                            </a>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty">
                <h3>No Resources Available</h3>

                <p>
                    No study materials have been uploaded in this category yet.
                </p>
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>