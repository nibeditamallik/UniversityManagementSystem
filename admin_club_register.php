<?php
require_once "admin_auth.php";
require_once "db.php";

mysqli_report(MYSQLI_REPORT_OFF);

$error = "";
$total = 0;
$pending = 0;
$approved = 0;
$registrations = [];
$columns = [];

if (!isset($conn) || !($conn instanceof mysqli)) {

    $error = "Database connection variable is not available. Check db.php.";

} else {

    // Approve or Reject registration
    if (isset($_POST['update_status'])) {

        $registration_id = (int)($_POST['registration_id'] ?? 0);
        $new_status = $_POST['new_status'] ?? '';

        if (
            $registration_id > 0 &&
            in_array($new_status, ['Approved', 'Rejected'], true)
        ) {

            $stmt = $conn->prepare(
                "UPDATE club_registrations
                 SET status = ?
                 WHERE id = ? AND status = 'Pending'"
            );

            if ($stmt) {
                $stmt->bind_param("si", $new_status, $registration_id);

                if ($stmt->execute()) {
                    $stmt->close();
                    header("Location: admin_club_register.php");
                    exit;
                } else {
                    $error = "Could not update application.";
                    $stmt->close();
                }
            } else {
                $error = "Update Error: " . $conn->error;
            }
        }
    }

    // Delete registration
    if (isset($_POST['delete_registration'])) {

        $registration_id = (int)($_POST['registration_id'] ?? 0);

        if ($registration_id > 0) {

            $stmt = $conn->prepare(
                "DELETE FROM club_registrations WHERE id = ?"
            );

            if ($stmt) {
                $stmt->bind_param("i", $registration_id);

                if ($stmt->execute()) {
                    $stmt->close();
                    header("Location: admin_club_register.php");
                    exit;
                } else {
                    $error = "Could not delete registration.";
                    $stmt->close();
                }
            } else {
                $error = "Delete Error: " . $conn->error;
            }
        }
    }

    // Check table columns
    $columnResult = $conn->query("SHOW COLUMNS FROM club_registrations");

    if (!$columnResult) {

        $error = "Database Error: " . $conn->error;

    } else {

        while ($column = $columnResult->fetch_assoc()) {
            $columns[] = $column['Field'];
        }

        // Total registrations
        $countResult = $conn->query(
            "SELECT COUNT(*) AS total FROM club_registrations"
        );

        if (!$countResult) {

            $error = "Count Error: " . $conn->error;

        } else {

            $total = $countResult->fetch_assoc()['total'];

            // Pending count
            if (in_array("status", $columns)) {

                $result = $conn->query(
                    "SELECT COUNT(*) AS total
                     FROM club_registrations
                     WHERE status = 'Pending'"
                );

                if ($result) {
                    $pending = $result->fetch_assoc()['total'];
                }

                // Approved count
                $result = $conn->query(
                    "SELECT COUNT(*) AS total
                     FROM club_registrations
                     WHERE status = 'Approved'"
                );

                if ($result) {
                    $approved = $result->fetch_assoc()['total'];
                }
            }

            // Get all registrations
            $dataResult = $conn->query(
                "SELECT * FROM club_registrations ORDER BY id DESC"
            );

            if (!$dataResult) {

                $error = "Registration List Error: " . $conn->error;

            } else {

                while ($row = $dataResult->fetch_assoc()) {
                    $registrations[] = $row;
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Club Registration Management</title>

    <link rel="stylesheet" href="style.css">

    <style>

        .registration-page {
            padding: 30px;
        }

        .registration-page h1 {
            color: #1e293b;
            margin-bottom: 8px;
        }

        .registration-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px;
            margin: 25px 0;
        }

        .registration-card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.08);
        }

        .registration-card h3 {
            font-size: 15px;
            color: #64748b;
        }

        .registration-card h2 {
            font-size: 30px;
            color: #2563eb;
            margin-top: 10px;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
            background: white;
            border-radius: 10px;
            margin-top: 20px;
        }

        .registration-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        .registration-table th,
        .registration-table td {
            padding: 13px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        .registration-table th {
            background: #1e3a8a;
            color: white;
        }

        .registration-table tr:hover {
            background: #f8fafc;
        }

        .error-message {
            padding: 15px;
            color: #991b1b;
            background: #fee2e2;
            border-radius: 8px;
            margin: 20px 0;
            overflow-wrap: anywhere;
        }

        .empty-message {
            padding: 20px;
            text-align: center;
            color: #64748b;
        }

        /* Approve button */
        .approve-btn {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            background: #16a34a;
            color: white;
            cursor: pointer;
            margin: 3px;
            font-size: 13px;
        }

        .approve-btn:hover {
            background: #15803d;
        }

        /* Reject button */
        .reject-btn {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            background: #dc2626;
            color: white;
            cursor: pointer;
            margin: 3px;
            font-size: 13px;
        }

        .reject-btn:hover {
            background: #b91c1c;
        }

        /* Delete button */
        .delete-btn {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            background: #991b1b;
            color: white;
            cursor: pointer;
            margin: 3px;
            font-size: 13px;
        }

        .delete-btn:hover {
            background: #7f1d1d;
        }

    </style>

</head>

<body>

<div class="registration-page">

    <h1>Club Registration Management</h1>

    <p>View and manage student club registrations.</p>

    <?php if ($error !== ""): ?>

        <div class="error-message">

            <strong>Something went wrong:</strong>

            <?php echo htmlspecialchars($error); ?>

        </div>

    <?php else: ?>

        <!-- Registration Summary Cards -->

        <div class="registration-cards">

            <div class="registration-card">

                <h3>Total Registrations</h3>

                <h2><?php echo $total; ?></h2>

            </div>

            <?php if (in_array("status", $columns)): ?>

                <div class="registration-card">

                    <h3>Pending Applications</h3>

                    <h2><?php echo $pending; ?></h2>

                </div>

                <div class="registration-card">

                    <h3>Approved Applications</h3>

                    <h2><?php echo $approved; ?></h2>

                </div>

            <?php endif; ?>

        </div>

        <!-- Student Registration Table -->

        <h2>Student Registration List</h2>

        <div class="table-container">

            <table class="registration-table">

                <thead>

                    <tr>

                        <?php foreach ($columns as $columnName): ?>

                            <th>
                                <?php echo htmlspecialchars($columnName); ?>
                            </th>

                        <?php endforeach; ?>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                    <?php if (count($registrations) > 0): ?>

                        <?php foreach ($registrations as $row): ?>

                            <tr>

                                <?php foreach ($columns as $columnName): ?>

                                    <td>

                                        <?php
                                        echo htmlspecialchars(
                                            (string)($row[$columnName] ?? "")
                                        );
                                        ?>

                                    </td>

                                <?php endforeach; ?>

                                <!-- Action Buttons -->

                                <td>

                                    <?php if (($row['status'] ?? '') === 'Pending'): ?>

                                        <!-- Approve -->

                                        <form method="POST" style="display:inline;">

                                            <input type="hidden"
                                                   name="registration_id"
                                                   value="<?php echo (int)$row['id']; ?>">

                                            <input type="hidden"
                                                   name="new_status"
                                                   value="Approved">

                                            <button type="submit"
                                                    name="update_status"
                                                    class="approve-btn">

                                                Approve

                                            </button>

                                        </form>

                                        <!-- Reject -->

                                        <form method="POST" style="display:inline;">

                                            <input type="hidden"
                                                   name="registration_id"
                                                   value="<?php echo (int)$row['id']; ?>">

                                            <input type="hidden"
                                                   name="new_status"
                                                   value="Rejected">

                                            <button type="submit"
                                                    name="update_status"
                                                    class="reject-btn">

                                                Reject

                                            </button>

                                        </form>

                                    <?php endif; ?>

                                    <!-- Delete (Available for all statuses) -->

                                    <form method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('Are you sure you want to permanently delete this registration?');">

                                        <input type="hidden"
                                               name="registration_id"
                                               value="<?php echo (int)$row['id']; ?>">

                                        <button type="submit"
                                                name="delete_registration"
                                                class="delete-btn">

                                            Delete

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="<?php echo count($columns) + 1; ?>"
                                class="empty-message">

                                No registrations found.

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>

</body>

</html>