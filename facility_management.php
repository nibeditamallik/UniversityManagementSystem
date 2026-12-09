<?php
require_once "admin_auth.php";
require_once "db.php";

$message = "";

// Add or Update Facility
if (isset($_POST["save_facility"])) {

    $name = trim($_POST["facility_name"]);
    $icon = trim($_POST["facility_icon"]);
    $description = trim($_POST["description"]);
    $hours = trim($_POST["opening_hours"]);
    $location = trim($_POST["location"]);
    $contact = trim($_POST["contact_info"]);
    $details = trim($_POST["additional_details"]);

    if (!empty($_POST["facility_id"])) {

        $id = (int) $_POST["facility_id"];

        $stmt = $conn->prepare(
            "UPDATE campus_facilities
             SET facility_name=?, facility_icon=?, description=?,
             opening_hours=?, location=?, contact_info=?,
             additional_details=? WHERE id=?"
        );

        $stmt->bind_param(
            "sssssssi",
            $name, $icon, $description, $hours,
            $location, $contact, $details, $id
        );

        $stmt->execute();
        $message = "Facility updated successfully!";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO campus_facilities
            (facility_name, facility_icon, description,
            opening_hours, location, contact_info, additional_details)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssssss",
            $name, $icon, $description, $hours,
            $location, $contact, $details
        );

        $stmt->execute();
        $message = "Facility added successfully!";
    }
}

// Delete Facility
if (isset($_GET["delete"])) {

    $id = (int) $_GET["delete"];

    $stmt = $conn->prepare(
        "DELETE FROM campus_facilities WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: facility_management.php");
    exit;
}

// Edit Facility
$editFacility = null;

if (isset($_GET["edit"])) {

    $id = (int) $_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM campus_facilities WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editFacility = $stmt->get_result()->fetch_assoc();
}

// Get All Facilities
$result = $conn->query(
    "SELECT * FROM campus_facilities ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Campus Facilities Management | UMS</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    background: #f4f6fb;
    color: #26334a;
}

/* SIDEBAR */

.sidebar {
    width: 240px;
    height: 100vh;
    background: #172b4d;
    color: white;
    position: fixed;
    padding: 28px 20px;
    overflow-y: auto;
}

.sidebar h2 {
    margin-bottom: 35px;
}

.sidebar a {
    display: block;
    color: #dce5f5;
    text-decoration: none;
    padding: 14px;
    margin-bottom: 10px;
    border-radius: 8px;
    font-size: 14px;
}

.sidebar a:hover,
.sidebar a.active {
    background: #2d568d;
}

/* MAIN CONTENT */

.main {
    margin-left: 240px;
    padding: 30px;
}

/* TOPBAR */

.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    flex-wrap: wrap;
    gap: 15px;
}

.topbar p {
    color: #7d899d;
    margin-top: 7px;
}

.logout {
    background: #e74c3c;
    color: white;
    text-decoration: none;
    padding: 11px 18px;
    border-radius: 7px;
}

/* PAGE TITLE */

.page-heading {
    margin-bottom: 25px;
}

.page-heading p {
    color: #8491a5;
    margin-top: 8px;
}

/* FORM CARD */

.form-card {
    background: white;
    padding: 28px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
    margin-bottom: 30px;
}

.form-card h3 {
    margin-bottom: 25px;
    color: #26334a;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.form-group.full {
    grid-column: 1 / -1;
}

.form-group label {
    font-size: 14px;
    font-weight: 600;
    color: #46546b;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 13px;
    border: 1px solid #dce2ec;
    border-radius: 7px;
    outline: none;
    font-size: 14px;
    background: #fff;
}

.form-group input:focus,
.form-group textarea:focus {
    border-color: #245fbd;
}

.form-group textarea {
    min-height: 100px;
    resize: vertical;
}

.submit-btn {
    background: #245fbd;
    color: white;
    border: none;
    padding: 13px 24px;
    border-radius: 7px;
    cursor: pointer;
    margin-top: 22px;
    font-size: 14px;
}

.submit-btn:hover {
    background: #194b99;
}

.cancel-btn {
    display: inline-block;
    margin-left: 10px;
    color: #64748b;
    text-decoration: none;
}

/* MESSAGE */

.message {
    background: #e8f5e9;
    color: #23723a;
    padding: 14px;
    border-radius: 8px;
    margin-bottom: 20px;
}

/* TABLE CARD */

.table-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
}

.table-card h3 {
    margin-bottom: 22px;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th {
    background: #f1f5fb;
    color: #46546b;
    text-align: left;
    padding: 15px;
    font-size: 13px;
}

td {
    padding: 15px;
    border-bottom: 1px solid #edf0f5;
    font-size: 14px;
}

.edit-btn,
.delete-btn {
    display: inline-block;
    text-decoration: none;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 12px;
    margin-right: 5px;
}

.edit-btn {
    background: #e5efff;
    color: #245fbd;
}

.delete-btn {
    background: #fde8e7;
    color: #d63d32;
}

.empty-message {
    text-align: center;
    color: #8491a5;
    padding: 25px;
}

/* RESPONSIVE */

@media(max-width: 700px) {

    .sidebar {
        width: 100%;
        height: auto;
        position: static;
    }

    .main {
        margin-left: 0;
        padding: 20px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .form-group.full {
        grid-column: auto;
    }
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <h2>UMS Admin</h2>

    <a href="admin_dashboard.php">Dashboard</a>

    <a href="Student_Management.php">Student Management</a>

    <a href="announcement_management.php">Announcement Management</a>

    <a href="exam_information_management.php">
        Examination Information Management
    </a>

    <a href="exam_management.php">
        Exam & Academic Management
    </a>

    <a href="course_management.php">Course Information Management</a>

    <a href="department_management.php">Department Management</a>

    <a href="university_management.php">University Overview Management</a>

    <a href="facility_management.php" class="active">
        Campus Facilities Management
    </a>

    <a href="assignment_management.php">
        Assignment & Assessment Management
    </a>

    <a href="academic_policy_management.php">
        Academic Policy Management
    </a>

    <a href="study_resource_management.php">
        Study Resources Management
    </a>

    <a href="#">Event Management</a>

</div>


<!-- MAIN CONTENT -->

<div class="main">

    <div class="topbar">

        <div>
            <h2>Campus Facilities Management</h2>
            <p>Manage university campus facilities.</p>
        </div>

        <a href="admin_logout.php" class="logout">Logout</a>

    </div>


    <div class="page-heading">
        <h2>Campus Facilities</h2>
        <p>Add, update and manage campus facility information.</p>
    </div>


    <?php if ($message): ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>


    <!-- ADD / EDIT FORM -->

    <div class="form-card">

        <h3>
            <?php echo $editFacility ? "Edit Facility" : "Add New Facility"; ?>
        </h3>

        <form method="POST">

            <input type="hidden" name="facility_id"
            value="<?php echo htmlspecialchars($editFacility["id"] ?? ""); ?>">

            <div class="form-grid">

                <div class="form-group">
                    <label>Facility Name</label>
                    <input type="text" name="facility_name"
                    placeholder="Enter facility name" required
                    value="<?php echo htmlspecialchars($editFacility["facility_name"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label>Facility Icon (Emoji)</label>
                    <input type="text" name="facility_icon"
                    placeholder="Example: 📚"
                    value="<?php echo htmlspecialchars($editFacility["facility_icon"] ?? ""); ?>">
                </div>

                <div class="form-group full">
                    <label>Description</label>
                    <textarea name="description"
                    placeholder="Enter facility description"><?php echo htmlspecialchars($editFacility["description"] ?? ""); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Opening Hours</label>
                    <input type="text" name="opening_hours"
                    placeholder="Example: 9 AM - 5 PM"
                    value="<?php echo htmlspecialchars($editFacility["opening_hours"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location"
                    placeholder="Enter location"
                    value="<?php echo htmlspecialchars($editFacility["location"] ?? ""); ?>">
                </div>

                <div class="form-group">
                    <label>Contact Information</label>
                    <input type="text" name="contact_info"
                    placeholder="Enter contact information"
                    value="<?php echo htmlspecialchars($editFacility["contact_info"] ?? ""); ?>">
                </div>

                <div class="form-group full">
                    <label>Additional Details</label>
                    <textarea name="additional_details"
                    placeholder="Enter additional information"><?php echo htmlspecialchars($editFacility["additional_details"] ?? ""); ?></textarea>
                </div>

            </div>

            <button type="submit" name="save_facility" class="submit-btn">
                <?php echo $editFacility ? "Update Facility" : "Add Facility"; ?>
            </button>

            <?php if ($editFacility): ?>
                <a href="facility_management.php" class="cancel-btn">
                    Cancel
                </a>
            <?php endif; ?>

        </form>

    </div>


    <!-- FACILITIES TABLE -->

    <div class="table-card">

        <h3>All Campus Facilities</h3>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>Icon</th>
                        <th>Facility Name</th>
                        <th>Location</th>
                        <th>Opening Hours</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php if ($result && $result->num_rows > 0): ?>

                    <?php while ($row = $result->fetch_assoc()): ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($row["facility_icon"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["facility_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["location"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["opening_hours"]); ?>
                        </td>

                        <td>

                            <a class="edit-btn"
                            href="?edit=<?php echo (int)$row["id"]; ?>">
                                Edit
                            </a>

                            <a class="delete-btn"
                            href="?delete=<?php echo (int)$row["id"]; ?>"
                            onclick="return confirm('Are you sure you want to delete this facility?')">
                                Delete
                            </a>

                        </td>

                    </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="empty-message">
                            No campus facilities added yet.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>