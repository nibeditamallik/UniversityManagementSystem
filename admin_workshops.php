<?php
require_once "db.php";

$message = "";

// Add workshop
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_workshop"])) {
    $title = trim($_POST["title"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $topics = trim($_POST["topics"] ?? "");
    $workshop_date = !empty($_POST["workshop_date"]) ? $_POST["workshop_date"] : null;
    $location = trim($_POST["location"] ?? "");

    if ($title === "") {
        $message = "Workshop title is required.";
    } else {
        $sql = "INSERT INTO workshops (title, description, topics, workshop_date, location)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "sssss",
            $title,
            $description,
            $topics,
            $workshop_date,
            $location
        );

        if ($stmt->execute()) {
            $message = "Workshop added successfully.";
        } else {
            $message = "Could not add workshop.";
        }

        $stmt->close();
    }
}

// Get workshops
$result = $conn->query("SELECT * FROM workshops ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Workshops | UMS</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1f2937;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            color: #172554;
            margin-bottom: 25px;
        }

        .panel {
            background: #fff;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }

        .message {
            background: #e8f7ed;
            color: #176534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 15px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        button {
            margin-top: 20px;
            padding: 12px 22px;
            border: none;
            border-radius: 7px;
            background: #2563eb;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f8fafc;
            color: #334155;
        }

        @media (max-width: 700px) {
            body {
                padding: 15px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Manage Workshops & Seminars</h1>

    <div class="panel">
        <h2>Add New Workshop</h2>

        <?php if ($message !== ""): ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-grid">

                <div class="form-group full-width">
                    <label for="title">Workshop Title *</label>
                    <input type="text" id="title" name="title" required>
                </div>

                <div class="form-group full-width">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"></textarea>
                </div>

                <div class="form-group full-width">
                    <label for="topics">Topics (write one topic per line)</label>
                    <textarea id="topics" name="topics"></textarea>
                </div>

                <div class="form-group">
                    <label for="workshop_date">Workshop Date</label>
                    <input type="date" id="workshop_date" name="workshop_date">
                </div>

                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location">
                </div>

            </div>

            <button type="submit" name="add_workshop">Add Workshop</button>
        </form>
    </div>

    <div class="panel">
        <h2>Workshop List</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Description</th>
                        <th>Topics</th>
                    </tr>
                </thead>

                <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["title"]); ?></td>
                            <td>
                                <?php
                                echo !empty($row["workshop_date"])
                                    ? htmlspecialchars($row["workshop_date"])
                                    : "To be announced";
                                ?>
                            </td>
                            <td>
                                <?php
                                echo !empty($row["location"])
                                    ? htmlspecialchars($row["location"])
                                    : "To be announced";
                                ?>
                            </td>
                            <td><?php echo nl2br(htmlspecialchars($row["description"] ?? "")); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($row["topics"] ?? "")); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No workshops added yet.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>