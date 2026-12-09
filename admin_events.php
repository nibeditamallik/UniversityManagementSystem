<?php
require_once "admin_auth.php";
require_once "db.php";

$message = "";
$message_type = "success";

// DELETE EVENT AND ITS REGISTRATIONS
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_event"])) {

    $id = intval($_POST["event_id"]);

    try {
        $conn->begin_transaction();

        // Delete registrations of this event first
        $stmt = $conn->prepare("DELETE FROM event_registrations WHERE event_id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        // Delete event
        $stmt = $conn->prepare("DELETE FROM campus_events WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $message = "Event and its registrations deleted successfully!";
        } else {
            $message = "Event not found.";
        }

        $stmt->close();

        $conn->commit();

    } catch (Exception $e) {
        $conn->rollback();
        $message = "Unable to delete event.";
        $message_type = "error";
    }
}

// UPDATE EVENT
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_event"])) {

    $id = intval($_POST["event_id"]);
    $category = trim($_POST["event_category"]);
    $description = trim($_POST["event_description"]);
    $date = $_POST["event_date"];
    $time = trim($_POST["event_time"]);
    $location = trim($_POST["event_location"]);
    $registration_status = $_POST["registration_status"];
    $registration_start = $_POST["registration_start"];
    $registration_deadline = $_POST["registration_deadline"];

    if (!in_array($registration_status, ["Open", "Closed"])) {
        $registration_status = "Closed";
    }

    $stmt = $conn->prepare("UPDATE campus_events
        SET event_category=?,
        event_description=?,
        event_date=?,
        event_time=?,
        event_location=?,
        registration_status=?,
        registration_start=?,
        registration_deadline=?
        WHERE id=?");

    $stmt->bind_param(
        "ssssssssi",
        $category,
        $description,
        $date,
        $time,
        $location,
        $registration_status,
        $registration_start,
        $registration_deadline,
        $id
    );

    if ($stmt->execute()) {
        $message = "Event information updated successfully!";
    } else {
        $message = "Unable to update event.";
        $message_type = "error";
    }

    $stmt->close();
}

// FETCH EVENTS
$result = $conn->query("SELECT * FROM campus_events ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html>
<head>

    <title>Event Management | UMS Admin</title>

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #1e293b;
        }

        .header {
            background: #172554;
            color: white;
            padding: 25px 35px;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
        }

        .header p {
            color: #cbd5e1;
            margin-top: 8px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            padding: 30px;
        }

        .back-btn {
            display: inline-block;
            background: #e2e8f0;
            color: #1e293b;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .event-card {
            background: white;
            padding: 28px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
            border: 1px solid #e5e7eb;
        }

        .event-card h2 {
            color: #172554;
            margin-top: 0;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 15px 0 8px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input:focus, textarea:focus, select:focus {
            outline: 2px solid #bfdbfe;
            border-color: #2563eb;
        }

        .save-btn {
            background: #2563eb;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 8px;
            margin-top: 22px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }

        .save-btn:hover {
            background: #1d4ed8;
        }

        .delete-btn {
            background: #dc2626;
            color: white;
            border: none;
            padding: 13px 22px;
            border-radius: 8px;
            margin-top: 22px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        .button-row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        .event-icon {
            color: #2563eb;
            margin-right: 10px;
        }

        .warning {
            background: #fff7ed;
            color: #9a3412;
            padding: 13px;
            border-radius: 9px;
            font-size: 14px;
            margin-top: 18px;
        }

        @media(max-width: 600px) {
            .container {
                padding: 15px;
            }

            .header {
                padding: 20px;
            }

            .event-card {
                padding: 20px;
            }
        }

    </style>

</head>

<body>

<div class="header">
    <h1><i class="fas fa-calendar-alt"></i> Event Management</h1>
    <p>Edit, update and manage university events</p>
</div>

<div class="container">

    <a href="admin_dashboard.php" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>

    <?php if ($message != ""): ?>

        <div class="message <?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($event = $result->fetch_assoc()): ?>

            <div class="event-card">

                <h2>
                    <i class="fas fa-calendar-check event-icon"></i>
                    <?php echo htmlspecialchars($event["event_title"]); ?>
                </h2>

                <!-- UPDATE FORM -->

                <form method="POST">

                    <input type="hidden" name="event_id"
                    value="<?php echo $event["id"]; ?>">

                    <label>Event Category</label>

                    <input type="text" name="event_category"
                    value="<?php echo htmlspecialchars($event["event_category"] ?? ""); ?>"
                    required>

                    <label>Event Description</label>

                    <textarea name="event_description"
                    required><?php echo htmlspecialchars($event["event_description"] ?? ""); ?></textarea>

                    <label>Event Date</label>

                    <input type="date" name="event_date"
                    value="<?php echo htmlspecialchars($event["event_date"] ?? ""); ?>"
                    required>

                    <label>Event Time</label>

                    <input type="text" name="event_time"
                    value="<?php echo htmlspecialchars($event["event_time"] ?? ""); ?>"
                    required>

                    <label>Event Location</label>

                    <input type="text" name="event_location"
                    value="<?php echo htmlspecialchars($event["event_location"] ?? ""); ?>"
                    required>

                    <label>Registration Status</label>

                    <select name="registration_status" required>

                        <option value="Open"
                        <?php if (($event["registration_status"] ?? "") == "Open") echo "selected"; ?>>
                            Open
                        </option>

                        <option value="Closed"
                        <?php if (($event["registration_status"] ?? "") == "Closed") echo "selected"; ?>>
                            Closed
                        </option>

                    </select>

                    <label>Registration Start Date</label>

                    <input type="date" name="registration_start"
                    value="<?php echo htmlspecialchars($event["registration_start"] ?? ""); ?>">

                    <label>Registration Deadline</label>

                    <input type="date" name="registration_deadline"
                    value="<?php echo htmlspecialchars($event["registration_deadline"] ?? ""); ?>">

                    <div class="button-row">

                        <button type="submit" name="update_event"
                        class="save-btn">
                            <i class="fas fa-save"></i> Save Changes
                        </button>

                    </div>

                </form>

                <div class="warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    Deleting this event will also permanently delete all registrations associated with it.
                </div>

                <!-- DELETE FORM -->

                <form method="POST"
                onsubmit="return confirm('Are you sure? This event and all its registrations will be permanently deleted.');">

                    <input type="hidden" name="event_id"
                    value="<?php echo $event["id"]; ?>">

                    <button type="submit" name="delete_event"
                    class="delete-btn">

                        <i class="fas fa-trash"></i> Delete Event

                    </button>

                </form>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No events found.</p>

    <?php endif; ?>

</div>

</body>
</html>