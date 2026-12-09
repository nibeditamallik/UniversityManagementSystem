<?php
require_once "auth.php";
require_once "db.php";

$event_id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

$stmt = $conn->prepare("SELECT * FROM campus_events WHERE id = ?");
$stmt->bind_param("i", $event_id);
$stmt->execute();

$result = $stmt->get_result();
$event = $result->fetch_assoc();

$stmt->close();

if (!$event) {
    die("Event not found.");
}

$today = date("Y-m-d");

$registration_open =
    ($event["registration_status"] ?? "Closed") === "Open"
    && !empty($event["registration_start"])
    && !empty($event["registration_deadline"])
    && $today >= $event["registration_start"]
    && $today <= $event["registration_deadline"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Event Details | UMS</title>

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
            padding: 35px;
        }

        .header h1 {
            margin: 0;
            font-size: 30px;
        }

        .header p {
            color: #cbd5e1;
            margin-top: 10px;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 25px;
            text-decoration: none;
            color: #2563eb;
            font-weight: bold;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.06);
        }

        .category {
            color: #2563eb;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
        }

        .card h2 {
            font-size: 28px;
            margin: 12px 0;
            color: #172554;
        }

        .description {
            line-height: 1.8;
            color: #64748b;
            margin: 20px 0;
        }

        .info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-top: 25px;
        }

        .info-box {
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .info-box i {
            color: #2563eb;
            margin-right: 8px;
        }

        .info-box h4 {
            margin: 0 0 10px;
            color: #64748b;
        }

        .info-box p {
            margin: 0;
            font-weight: bold;
            word-break: break-word;
        }

        .registration {
            margin-top: 30px;
            padding: 25px;
            background: #eff6ff;
            border-radius: 14px;
        }

        .registration h3 {
            color: #172554;
            margin-top: 0;
        }

        .status {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 30px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .open {
            background: #dcfce7;
            color: #166534;
        }

        .closed {
            background: #fee2e2;
            color: #991b1b;
        }

        .register-btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 14px 25px;
            border-radius: 9px;
            font-weight: bold;
            margin-top: 20px;
        }

        .register-btn:hover {
            background: #1d4ed8;
        }

        .notice {
            color: #64748b;
            margin-top: 15px;
            line-height: 1.6;
        }

        @media(max-width:600px) {
            .info {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 20px;
            }

            .header {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

<div class="header">
    <h1><i class="fas fa-calendar-alt"></i> Event Details</h1>
    <p>Explore event information and registration details</p>
</div>

<div class="container">

    <a href="dashboard.php" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back to Dashboard
    </a>

    <div class="card">

        <div class="category">
            <?php echo htmlspecialchars($event["event_category"] ?? "Event"); ?>
        </div>

        <h2>
            <?php echo htmlspecialchars($event["event_title"]); ?>
        </h2>

        <div class="description">
            <?php echo nl2br(htmlspecialchars($event["event_description"] ?? "")); ?>
        </div>

        <div class="info">

            <div class="info-box">
                <h4><i class="fas fa-calendar"></i> Event Date</h4>
                <p>
                    <?php
                    echo !empty($event["event_date"])
                    ? date("d F Y", strtotime($event["event_date"]))
                    : "Not announced";
                    ?>
                </p>
            </div>

            <div class="info-box">
                <h4><i class="fas fa-clock"></i> Event Time</h4>
                <p><?php echo htmlspecialchars($event["event_time"] ?? "Not announced"); ?></p>
            </div>

            <div class="info-box">
                <h4><i class="fas fa-location-dot"></i> Location</h4>
                <p><?php echo htmlspecialchars($event["event_location"] ?? "Not announced"); ?></p>
            </div>

            <div class="info-box">
                <h4><i class="fas fa-user-check"></i> Registration Status</h4>
                <p><?php echo htmlspecialchars($event["registration_status"] ?? "Closed"); ?></p>
            </div>

            <div class="info-box">
                <h4><i class="fas fa-calendar-plus"></i> Registration Start</h4>
                <p>
                    <?php
                    echo !empty($event["registration_start"])
                    ? date("d F Y", strtotime($event["registration_start"]))
                    : "Not announced";
                    ?>
                </p>
            </div>

            <div class="info-box">
                <h4><i class="fas fa-calendar-minus"></i> Registration Deadline</h4>
                <p>
                    <?php
                    echo !empty($event["registration_deadline"])
                    ? date("d F Y", strtotime($event["registration_deadline"]))
                    : "Not announced";
                    ?>
                </p>
            </div>

        </div>

        <div class="registration">

            <h3>Event Registration</h3>

            <?php if ($registration_open): ?>

                <span class="status open">
                    <i class="fas fa-check-circle"></i> Registration Open
                </span>

                <p>
                    Registration is currently open.
                    Register before the deadline.
                </p>

                <a href="event_register.php?id=<?php echo $event["id"]; ?>"
                class="register-btn">
                     Register for Event
                </a>

            <?php else: ?>

                <span class="status closed">
                    <i class="fas fa-times-circle"></i> Registration Closed
                </span>

                <p class="notice">
                    Registration is not currently available.
                    Please check the registration dates.
                </p>

            <?php endif; ?>

        </div>

    </div>

</div>

</body>
</html>