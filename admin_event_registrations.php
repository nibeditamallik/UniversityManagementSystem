<?php
require_once "admin_auth.php";
require_once "db.php";

$message = "";
$message_type = "success";

// APPROVE REGISTRATION
if (isset($_POST["approve"])) {

    $id = intval($_POST["registration_id"]);

    $stmt = $conn->prepare("UPDATE event_registrations
                            SET status='Approved'
                            WHERE id=? AND status='Pending'");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $message = "Registration approved successfully!";
    } else {
        $message = "Unable to approve registration.";
        $message_type = "error";
    }

    $stmt->close();
}

// REJECT REGISTRATION
if (isset($_POST["reject"])) {

    $id = intval($_POST["registration_id"]);

    $stmt = $conn->prepare("UPDATE event_registrations
                            SET status='Rejected'
                            WHERE id=? AND status='Pending'");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $message = "Registration rejected successfully!";
    } else {
        $message = "Unable to reject registration.";
        $message_type = "error";
    }

    $stmt->close();
}

// DELETE REGISTRATION
if (isset($_POST["delete"])) {

    $id = intval($_POST["registration_id"]);

    $stmt = $conn->prepare("DELETE FROM event_registrations WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $message = "Registration deleted successfully!";
    } else {
        $message = "Unable to delete registration.";
        $message_type = "error";
    }

    $stmt->close();
}

// REGISTRATION COUNTS
$total_result = $conn->query("SELECT COUNT(*) AS total FROM event_registrations");
$total = $total_result->fetch_assoc()["total"];

$pending_result = $conn->query("SELECT COUNT(*) AS total FROM event_registrations WHERE status='Pending'");
$pending = $pending_result->fetch_assoc()["total"];

$approved_result = $conn->query("SELECT COUNT(*) AS total FROM event_registrations WHERE status='Approved'");
$approved = $approved_result->fetch_assoc()["total"];

$rejected_result = $conn->query("SELECT COUNT(*) AS total FROM event_registrations WHERE status='Rejected'");
$rejected = $rejected_result->fetch_assoc()["total"];

// FETCH ALL REGISTRATIONS
$result = $conn->query("
    SELECT er.*, ce.event_title
    FROM event_registrations er
    LEFT JOIN campus_events ce ON er.event_id = ce.id
    ORDER BY er.registered_at DESC
");
?>

<!DOCTYPE html>
<html>
<head>

    <title>Event Registration Management | UMS</title>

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
            padding: 30px;
        }

        .header h1 {
            margin: 0;
        }

        .header p {
            color: #cbd5e1;
        }

        .container {
            max-width: 1250px;
            margin: auto;
            padding: 30px;
        }

        .back-btn {
            display: inline-block;
            background: #e2e8f0;
            color: #1e293b;
            padding: 12px 18px;
            text-decoration: none;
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

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .stat-card h3 {
            color: #64748b;
            font-size: 15px;
            margin-top: 0;
        }

        .stat-card h2 {
            font-size: 30px;
            margin-bottom: 0;
        }

        .blue {
            color: #2563eb;
        }

        .orange {
            color: #d97706;
        }

        .green {
            color: #16a34a;
        }

        .red {
            color: #dc2626;
        }

        .table-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        .table-card h2 {
            margin-top: 0;
            color: #172554;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1000px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }

        th {
            background: #f8fafc;
            color: #475569;
        }

        .badge {
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            display: inline-block;
        }

        .pending-badge {
            background: #fef3c7;
            color: #92400e;
        }

        .approved-badge {
            background: #dcfce7;
            color: #166534;
        }

        .rejected-badge {
            background: #fee2e2;
            color: #991b1b;
        }

        .action-form {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 9px 12px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            color: white;
            font-weight: bold;
            font-size: 13px;
        }

        .approve-btn {
            background: #16a34a;
        }

        .reject-btn {
            background: #d97706;
        }

        .delete-btn {
            background: #dc2626;
        }

        .approve-btn:hover {
            background: #15803d;
        }

        .reject-btn:hover {
            background: #b45309;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        .no-data {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        @media(max-width:850px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .container {
                padding: 15px;
            }
        }

        @media(max-width:500px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }

    </style>

</head>

<body>

<div class="header">

    <h1>
        <i class="fas fa-users"></i>
        Event Registration Management
    </h1>

    <p>Manage student event applications</p>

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

    <!-- STATISTICS -->

    <div class="stats">

        <div class="stat-card">
            <h3><i class="fas fa-users blue"></i> Total Registrations</h3>
            <h2 class="blue"><?php echo $total; ?></h2>
        </div>

        <div class="stat-card">
            <h3><i class="fas fa-clock orange"></i> Pending</h3>
            <h2 class="orange"><?php echo $pending; ?></h2>
        </div>

        <div class="stat-card">
            <h3><i class="fas fa-check-circle green"></i> Approved</h3>
            <h2 class="green"><?php echo $approved; ?></h2>
        </div>

        <div class="stat-card">
            <h3><i class="fas fa-times-circle red"></i> Rejected</h3>
            <h2 class="red"><?php echo $rejected; ?></h2>
        </div>

    </div>

    <!-- REGISTRATION TABLE -->

    <div class="table-card">

        <h2><i class="fas fa-list"></i> All Event Registrations</h2>

        <table>

            <thead>
                <tr>
                    <th>#</th>
                    <th>Student</th>
                    <th>Student ID</th>
                    <th>Department</th>
                    <th>Email</th>
                    <th>Event</th>
                    <th>Registered At</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if ($result && $result->num_rows > 0): ?>

                <?php $i = 1; ?>

                <?php while ($row = $result->fetch_assoc()): ?>

                    <tr>

                        <td><?php echo $i++; ?></td>

                        <td>
                            <?php echo htmlspecialchars($row["student_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["student_id"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["department"] ?? ""); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["email"] ?? ""); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["event_title"] ?? "Event Deleted"); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["registered_at"]); ?>
                        </td>

                        <td>

                            <?php if ($row["status"] == "Pending"): ?>

                                <span class="badge pending-badge">Pending</span>

                            <?php elseif ($row["status"] == "Approved"): ?>

                                <span class="badge approved-badge">Approved</span>

                            <?php else: ?>

                                <span class="badge rejected-badge">Rejected</span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <div class="action-form">

                                <?php if ($row["status"] == "Pending"): ?>

                                    <form method="POST">

                                        <input type="hidden" name="registration_id"
                                        value="<?php echo $row["id"]; ?>">

                                        <button type="submit" name="approve"
                                        class="btn approve-btn">
                                            <i class="fas fa-check"></i> Approve
                                        </button>

                                    </form>

                                    <form method="POST">

                                        <input type="hidden" name="registration_id"
                                        value="<?php echo $row["id"]; ?>">

                                        <button type="submit" name="reject"
                                        class="btn reject-btn">
                                            <i class="fas fa-times"></i> Reject
                                        </button>

                                    </form>

                                <?php endif; ?>

                                <form method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this registration?');">

                                    <input type="hidden" name="registration_id"
                                    value="<?php echo $row["id"]; ?>">

                                    <button type="submit" name="delete"
                                    class="btn delete-btn">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="9" class="no-data">
                        <i class="fas fa-inbox"></i>
                        No event registrations found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>