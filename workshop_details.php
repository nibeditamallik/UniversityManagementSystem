<?php
require_once "auth.php";
require_once "db.php";

/*
    Existing clubs.php links:
    workshop_details.php?workshop=web-development
    workshop_details.php?workshop=career-development
    workshop_details.php?workshop=research-innovation
*/

$workshopTitles = [
    "web-development" => "Web Development Workshop",
    "career-development" => "Career Development Seminar",
    "research-innovation" => "Research & Innovation Session"
];

$workshopKey = $_GET["workshop"] ?? "";

if (!isset($workshopTitles[$workshopKey])) {
    header("Location: clubs.php#workshops");
    exit;
}

$title = $workshopTitles[$workshopKey];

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

if ($workshop) {
    $topics = preg_split("/\r\n|\r|\n/", $workshop["topics"] ?? "");
    $topics = array_filter(array_map("trim", $topics));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($title); ?> | UMS</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1f2937;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .container {
            max-width: 850px;
            margin: 0 auto;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 25px;
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .workshop-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 8px 25px rgba(15, 23, 42, 0.08);
        }

        .tag {
            display: inline-block;
            background: #e8efff;
            color: #2458c6;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        h1 {
            color: #172554;
            font-size: 30px;
            margin-bottom: 15px;
        }

        .description {
            color: #5b6472;
            font-size: 16px;
            line-height: 1.7;
            margin-bottom: 28px;
            white-space: pre-line;
        }

        .info-box {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
        }

        .info-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px;
        }

        .info-item strong {
            display: block;
            color: #475569;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .info-item span {
            color: #172554;
            font-weight: 600;
        }

        h2 {
            color: #172554;
            font-size: 21px;
            margin-bottom: 15px;
        }

        ul {
            padding-left: 22px;
            line-height: 2;
            color: #4b5563;
        }

        .note {
            margin-top: 28px;
            padding: 15px 18px;
            background: #fff8e6;
            border-left: 4px solid #f0b429;
            border-radius: 6px;
            color: #795b13;
            font-size: 14px;
            line-height: 1.6;
        }

        .not-found {
            color: #b42318;
            line-height: 1.7;
        }

        @media (max-width: 600px) {
            body {
                padding: 25px 15px;
            }

            .workshop-card {
                padding: 23px;
            }

            h1 {
                font-size: 25px;
            }

            .info-box {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <a href="clubs.php#workshops" class="back-link">
            ← Back to Clubs & Events
        </a>

        <div class="workshop-card">

            <?php if (!$workshop): ?>

                <h1><?php echo htmlspecialchars($title); ?></h1>

                <p class="not-found">
    Workshop information is not available yet. Please check back later.
</p>
            <?php else: ?>

                <span class="tag">Workshop & Seminar</span>

                <h1><?php echo htmlspecialchars($workshop["title"]); ?></h1>

                <p class="description">
                    <?php
                    echo nl2br(htmlspecialchars(
                        $workshop["description"] ?? ""
                    ));
                    ?>
                </p>

                <div class="info-box">
                    <div class="info-item">
                        <strong>Workshop Date</strong>
                        <span>
                            <?php
                            echo !empty($workshop["workshop_date"])
                                ? htmlspecialchars($workshop["workshop_date"])
                                : "To be announced";
                            ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <strong>Location</strong>
                        <span>
                            <?php
                            echo !empty($workshop["location"])
                                ? htmlspecialchars($workshop["location"])
                                : "To be announced";
                            ?>
                        </span>
                    </div>
                </div>

                <h2>Topics Covered</h2>

                <?php if (!empty($topics)): ?>
                    <ul>
                        <?php foreach ($topics as $topic): ?>
                            <li><?php echo htmlspecialchars($topic); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>No topics added yet.</p>
                <?php endif; ?>

                <div class="note">
                    Workshop date and location will be shown here when updated
                    by the university.
                </div>

            <?php endif; ?>

        </div>
    </div>
</body>
</html>