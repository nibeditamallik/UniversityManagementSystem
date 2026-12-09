<?php
require_once "admin_auth.php";
require_once "db.php";

$message = "";

// Add or Update Contact
if (isset($_POST["save_contact"])) {

    $name = trim($_POST["contact_name"]);
    $icon = trim($_POST["icon"]);
    $description = trim($_POST["description"]);
    $linkText = trim($_POST["link_text"]);
    $contactInfo = trim($_POST["contact_info"]);

    if (!empty($_POST["contact_id"])) {

        $id = (int) $_POST["contact_id"];

        $stmt = $conn->prepare(
            "UPDATE important_contacts
             SET contact_name=?, icon=?, description=?,
             link_text=?, contact_info=?
             WHERE id=?"
        );

        $stmt->bind_param(
            "sssssi",
            $name, $icon, $description,
            $linkText, $contactInfo, $id
        );

        $stmt->execute();
        $message = "Contact updated successfully!";

    } else {

        $stmt = $conn->prepare(
            "INSERT INTO important_contacts
            (contact_name, icon, description, link_text, contact_info)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssss",
            $name, $icon, $description,
            $linkText, $contactInfo
        );

        $stmt->execute();
        $message = "Contact added successfully!";
    }
}

// Delete Contact
if (isset($_GET["delete"])) {

    $id = (int) $_GET["delete"];

    $stmt = $conn->prepare(
        "DELETE FROM important_contacts WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: important_contact_management.php");
    exit;
}

// Edit Contact
$editContact = null;

if (isset($_GET["edit"])) {

    $id = (int) $_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM important_contacts WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editContact = $stmt->get_result()->fetch_assoc();
}

// Get All Contacts
$result = $conn->query(
    "SELECT * FROM important_contacts ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Important Contacts Management</title>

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
}

.sidebar a:hover {
    background: #2d568d;
}

.main {
    margin-left: 240px;
    padding: 30px;
}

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

.form-card,
.table-card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
    margin-bottom: 30px;
}

.form-card h3,
.table-card h3 {
    margin-bottom: 22px;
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
    font-weight: 600;
    font-size: 14px;
}

.form-group input,
.form-group textarea {
    padding: 13px;
    border: 1px solid #dce2ec;
    border-radius: 7px;
    outline: none;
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
}

.message {
    background: #e8f5e9;
    color: #23723a;
    padding: 14px;
    border-radius: 8px;
    margin-bottom: 20px;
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
    text-align: left;
    padding: 15px;
}

td {
    padding: 15px;
    border-bottom: 1px solid #edf0f5;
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

.cancel-btn {
    display: inline-block;
    margin-left: 10px;
    text-decoration: none;
    color: #64748b;
}

@media(max-width:700px) {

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

    <a href="facility_management.php">Campus Facilities Management</a>

    <a href="important_contact_management.php">
        Important Contacts Management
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

</div>


<!-- MAIN -->

<div class="main">

    <div class="topbar">

        <div>
            <h2>Important Contacts Management</h2>
            <p>Manage university contact information.</p>
        </div>

        <a href="admin_logout.php" class="logout">Logout</a>

    </div>


    <?php if ($message): ?>

        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php endif; ?>


    <!-- CONTACT FORM -->

    <div class="form-card">

        <h3>
            <?php echo $editContact ? "Edit Contact" : "Add New Contact"; ?>
        </h3>

        <form method="POST">

            <input type="hidden" name="contact_id"
            value="<?php echo htmlspecialchars($editContact["id"] ?? ""); ?>">

            <div class="form-grid">

                <div class="form-group">

                    <label>Contact Name</label>

                    <input type="text" name="contact_name"
                    placeholder="Example: Administration Office"
                    required
                    value="<?php echo htmlspecialchars($editContact["contact_name"] ?? ""); ?>">

                </div>

                <div class="form-group">

                    <label>Icon (Emoji)</label>

                    <input type="text" name="icon"
                    placeholder="Example: 🏢"
                    value="<?php echo htmlspecialchars($editContact["icon"] ?? ""); ?>">

                </div>

                <div class="form-group full">

                    <label>Description</label>

                    <textarea name="description"
                    placeholder="Enter contact description"><?php echo htmlspecialchars($editContact["description"] ?? ""); ?></textarea>

                </div>

                <div class="form-group">

                    <label>Link Text</label>

                    <input type="text" name="link_text"
                    placeholder="Example: Administrative Support"
                    value="<?php echo htmlspecialchars($editContact["link_text"] ?? ""); ?>">

                </div>

                <div class="form-group">

                    <label>Contact Information</label>

                    <input type="text" name="contact_info"
                    placeholder="Email, phone or office details"
                    value="<?php echo htmlspecialchars($editContact["contact_info"] ?? ""); ?>">

                </div>

            </div>

            <button type="submit" name="save_contact" class="submit-btn">

                <?php echo $editContact ? "Update Contact" : "Add Contact"; ?>

            </button>

            <?php if ($editContact): ?>

                <a href="important_contact_management.php"
                   class="cancel-btn">
                    Cancel
                </a>

            <?php endif; ?>

        </form>

    </div>


    <!-- CONTACT TABLE -->

    <div class="table-card">

        <h3>All Important Contacts</h3>

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>
                        <th>Icon</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Link Text</th>
                        <th>Contact Info</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                <?php if ($result && $result->num_rows > 0): ?>

                    <?php while ($row = $result->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($row["icon"] ?? ""); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["contact_name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["description"] ?? ""); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["link_text"] ?? ""); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["contact_info"] ?? ""); ?>
                            </td>

                            <td>

                                <a class="edit-btn"
                                href="?edit=<?php echo (int)$row["id"]; ?>">
                                    Edit
                                </a>

                                <a class="delete-btn"
                                href="?delete=<?php echo (int)$row["id"]; ?>"
                                onclick="return confirm('Delete this contact?')">
                                    Delete
                                </a>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">No contacts added yet.</td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>