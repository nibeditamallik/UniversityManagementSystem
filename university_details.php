<?php
require_once "auth.php";
require_once "db.php";

$result = $conn->query(
    "SELECT * FROM university_info WHERE id = 1"
);

$university = $result ? $result->fetch_assoc() : null;

function showInfo($value) {
    return htmlspecialchars(
        $value ?? "",
        ENT_QUOTES,
        "UTF-8"
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Overview</title>

    <style>
        body {
            margin: 0;
            padding: 30px;
            background: #f4f6fb;
            font-family: Arial, sans-serif;
            color: #26334a;
        }

        .details {
            max-width: 900px;
            margin: 30px auto;
            padding: 35px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 3px 15px rgba(0,0,0,.06);
        }

        h1 {
            color: #245fbd;
        }

        h2 {
            margin-top: 28px;
            color: #263b5c;
        }

        p {
            line-height: 1.8;
            color: #596579;
        }

        .back {
            display: inline-block;
            margin-top: 25px;
            color: #245fbd;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="details">

    <h1>
        <?php
        echo showInfo(
            $university["university_name"] ?? "University Overview"
        );
        ?>
    </h1>

    <?php if ($university): ?>

        <h2>Established Year</h2>
        <p><?php echo showInfo($university["established_year"]); ?></p>

        <h2>Location</h2>
        <p><?php echo showInfo($university["location"]); ?></p>

        <h2>About University</h2>
        <p><?php echo nl2br(showInfo($university["about"])); ?></p>

        <h2>Campus Description</h2>
        <p><?php echo nl2br(showInfo($university["campus_description"])); ?></p>

    <?php else: ?>

        <p>University information has not been added yet.</p>

    <?php endif; ?>

    <a href="campus.php" class="back">
        ← Back to Campus Information
    </a>

</div>

</body>
</html>