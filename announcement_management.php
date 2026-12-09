<?php
require_once "admin_auth.php";
require_once "db.php";

$message = "";

// Publish announcement
if (isset($_POST["publish"])) {
    $title = trim($_POST["title"]);
    $announcement = trim($_POST["message"]);

    if ($title !== "" && $announcement !== "") {
        $sql = "INSERT INTO announcements (title, message) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $title, $announcement);

        if ($stmt->execute()) {
            $message = "Announcement published successfully!";
        } else {
            $message = "Failed to publish announcement.";
        }
    } else {
        $message = "Please fill in all fields.";
    }
}

// Delete announcement
if (isset($_POST["delete"])) {
    $id = (int)$_POST["delete"];

    $stmt = $conn->prepare("DELETE FROM announcements WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: announcement_management.php");
    exit();
}

// Get all announcements
$result = $conn->query("SELECT * FROM announcements ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Announcement Management</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h2 {
            color: #243b64;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0 18px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        textarea {
            min-height: 120px;
        }

        button {
            background: #243b64;
            color: white;
            padding: 11px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .announcement {
            border: 1px solid #ddd;
            padding: 18px;
            margin-top: 15px;
            border-radius: 8px;
        }

        .delete-btn {
            background: #dc3545;
        }

        .success {
            color: green;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Announcement Management</h2>

    <p class="success">
        <?php echo htmlspecialchars($message); ?>
    </p>

    <h3>Publish New Announcement</h3>

    <form method="POST">
        <label>Announcement Title</label>
        <input type="text" name="title" required>

        <label>Announcement Message</label>
        <textarea name="message" required></textarea>

        <button type="submit" name="publish">
            Publish Announcement
        </button>
    </form>

    <hr>

    <h3>Published Announcements</h3>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($row = $result->fetch_assoc()): ?>

            <div class="announcement">

                <h3>
                    <?php echo htmlspecialchars($row["title"]); ?>
                </h3>

                <p>
                    <?php echo nl2br(htmlspecialchars($row["message"])); ?>
                </p>

                <small>
                    <?php echo date("d M Y", strtotime($row["created_at"])); ?>
                </small>

                <form method="POST" onsubmit="return confirm('Delete this announcement?');">
                    <button class="delete-btn"
                            type="submit"
                            name="delete"
                            value="<?php echo (int)$row["id"]; ?>">
                        Delete
                    </button>
                </form>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No announcements published yet.</p>

    <?php endif; ?>

    <br>
    <a href="admin_dashboard.php">Back to Admin Dashboard</a>

</div>

</body>
</html>