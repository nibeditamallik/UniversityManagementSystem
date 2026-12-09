<?php
require_once "auth.php";
require_once "db.php";

$workshopSlug = $_GET["workshop"] ?? "";

$workshopTitles = [
    "web-development" => "Web Development Workshop",
    "career-development" => "Career Development Seminar",
    "research-innovation" => "Research & Innovation Session"
];

if (!isset($workshopTitles[$workshopSlug])) {
    header("Location: clubs.php");
    exit();
}

$title = $workshopTitles[$workshopSlug];

$stmt = $conn->prepare(
    "SELECT title, description, topics, workshop_date, location
     FROM workshops
     WHERE title = ?
     LIMIT 1"
);

$stmt->bind_param("s", $title);
$stmt->execute();

$result = $stmt->get_result();
$workshop = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workshop Details | UMS</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .workshop-details {
            max-width: 850px;
            margin: 40px auto;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.08);
        }

        .workshop-details h1 {
            margin-bottom: 22px;
        }

        .workshop-details h3 {
            margin-top: 24px;
            margin-bottom: 8px;
        }

        .workshop-details p {
            line-height: 1.7;
            white-space: pre-line;
        }

        .workshop-back {
            display: inline-block;
            margin-top: 25px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="workshop-details">

    <?php if ($workshop): ?>

        <h1><?php echo htmlspecialchars($workshop["title"]); ?></h1>

        <h3>Description</h3>
        <p><?php
            echo nl2br(htmlspecialchars(
                $workshop["description"] ?? "No description added."
            ));
        ?></p>

        <h3>Topics</h3>
        <p><?php
            echo nl2br(htmlspecialchars(
                $workshop["topics"] ?? "No topics added."
            ));
        ?></p>

        <h3>Date</h3>
        <p><?php
            echo !empty($workshop["workshop_date"])
                ? htmlspecialchars($workshop["workshop_date"])
                : "To be announced";
        ?></p>

        <h3>Location</h3>
        <p><?php
            echo !empty($workshop["location"])
                ? htmlspecialchars($workshop["location"])
                : "To be announced";
        ?></p>

    <?php else: ?>

        <h1><?php echo htmlspecialchars($title); ?></h1>
        <p>Admin Panel-e ei workshop-er information ekhono add kora hoyni.</p>

    <?php endif; ?>

    <a class="workshop-back" href="clubs.php">← Back to Clubs & Events</a>

</div>

</body>
</html>