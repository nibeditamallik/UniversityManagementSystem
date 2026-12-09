<?php
require_once "admin_auth.php";
require_once "db.php";

$message = "";

// Save or update university information
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $universityName = trim($_POST["university_name"] ?? "");
    $establishedYear = trim($_POST["established_year"] ?? "");
    $location = trim($_POST["location"] ?? "");
    $about = trim($_POST["about"] ?? "");
    $campusDescription = trim($_POST["campus_description"] ?? "");

    if ($universityName === "") {
        $message = "University name is required.";
    } else {

        $stmt = $conn->prepare("
            INSERT INTO university_info
            (id, university_name, established_year, location,
             about, campus_description)
            VALUES (1, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                university_name = VALUES(university_name),
                established_year = VALUES(established_year),
                location = VALUES(location),
                about = VALUES(about),
                campus_description = VALUES(campus_description)
        ");

        $stmt->bind_param(
            "sssss",
            $universityName,
            $establishedYear,
            $location,
            $about,
            $campusDescription
        );

        if ($stmt->execute()) {
            $message = "University information saved successfully!";
        } else {
            $message = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

// Load existing information
$result = $conn->query(
    "SELECT * FROM university_info WHERE id = 1"
);

$university = $result ? $result->fetch_assoc() : null;

$universityName = htmlspecialchars(
    $university["university_name"] ?? "",
    ENT_QUOTES,
    "UTF-8"
);

$establishedYear = htmlspecialchars(
    $university["established_year"] ?? "",
    ENT_QUOTES,
    "UTF-8"
);

$location = htmlspecialchars(
    $university["location"] ?? "",
    ENT_QUOTES,
    "UTF-8"
);

$about = htmlspecialchars(
    $university["about"] ?? "",
    ENT_QUOTES,
    "UTF-8"
);

$campusDescription = htmlspecialchars(
    $university["campus_description"] ?? "",
    ENT_QUOTES,
    "UTF-8"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>University Overview Management</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #f4f6fb;
            color: #26334a;
        }

        .container {
            max-width: 850px;
            margin: 20px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.05);
        }

        h2 {
            color: #245fbd;
            margin-top: 0;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: 600;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d5dce8;
            border-radius: 7px;
            font-size: 15px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        button {
            margin-top: 22px;
            padding: 13px 22px;
            border: none;
            border-radius: 7px;
            background: #245fbd;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover {
            background: #194b9a;
        }

        .message {
            background: #e8f7ed;
            color: #18743b;
            padding: 12px;
            border-radius: 7px;
            margin: 15px 0;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #245fbd;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>University Overview Management</h2>

    <p>Add or update your university information below.</p>

    <?php if ($message !== ""): ?>
        <div class="message">
            <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>University Name</label>
        <input
            type="text"
            name="university_name"
            value="<?php echo $universityName; ?>"
            placeholder="Enter university name"
            required
        >

        <label>Established Year</label>
        <input
            type="text"
            name="established_year"
            value="<?php echo $establishedYear; ?>"
            placeholder="Enter established year"
        >

        <label>Location</label>
        <input
            type="text"
            name="location"
            value="<?php echo $location; ?>"
            placeholder="Enter university location"
        >

        <label>About University</label>
        <textarea
            name="about"
            placeholder="Write about the university"
        ><?php echo $about; ?></textarea>

        <label>Campus Description</label>
        <textarea
            name="campus_description"
            placeholder="Write about the campus"
        ><?php echo $campusDescription; ?></textarea>

        <button type="submit">
            Save University Information
        </button>

    </form>

    <a href="admin_dashboard.php" class="back">
        ← Back to Admin Dashboard
    </a>

</div>

</body>
</html>