<?php
require_once "admin_auth.php";
require_once "db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Only these four clubs are allowed
$fixedClubs = [
    "Computer & Programming Club",
    "Cultural Club",
    "Environment Club",
    "Sports Club"
];

// Default club information
$defaults = [
    "Computer & Programming Club" => [
        "💻", "Technology",
        "Programming শেখা, coding competitions ও skill development-এর জন্য club।",
        "Coding contests, workshops, programming sessions"
    ],
    "Cultural Club" => [
        "🎭", "Culture",
        "Cultural activities, creativity ও talent development-এর জন্য club।",
        "Cultural programs, music, dance, drama"
    ],
    "Environment Club" => [
        "🌱", "Environment",
        "পরিবেশ সংরক্ষণ ও সচেতনতা তৈরির জন্য club।",
        "Tree plantation, clean-up campaigns, awareness programs"
    ],
    "Sports Club" => [
        "⚽", "Sports",
        "Sports activities ও physical fitness উন্নয়নের জন্য club।",
        "Football, cricket, tournaments, sports events"
    ]
];

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$message = "";

// ------------------------------------
// DELETE CLUB INFORMATION
// ------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && ($_POST["action"] ?? "") === "delete") {

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        die("Invalid request");
    }

    $id = (int)($_POST["id"] ?? 0);

    $stmt = $conn->prepare(
        "DELETE FROM campus_clubs
         WHERE id = ?
         AND club_name IN (
            'Computer & Programming Club',
            'Cultural Club',
            'Environment Club',
            'Sports Club'
         )"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $_SESSION["club_message"] =
        $stmt->affected_rows > 0
        ? "Club information deleted successfully!"
        : "Club information not found!";

    header("Location: campus_club_management.php");
    exit;
}

// ------------------------------------
// ADD / UPDATE CLUB INFORMATION
// ------------------------------------
if ($_SERVER["REQUEST_METHOD"] === "POST"
    && ($_POST["action"] ?? "") === "save") {

    if (!hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"] ?? "")) {
        die("Invalid request");
    }

    $club_name = trim($_POST["club_name"] ?? "");

    if (!in_array($club_name, $fixedClubs, true)) {
        die("Invalid club selected.");
    }

    $club_icon = trim($_POST["club_icon"] ?? "");
    $category = trim($_POST["category"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $activities = trim($_POST["activities"] ?? "");
    $status = $_POST["registration_status"] ?? "Closed";

    $start = !empty($_POST["registration_start"])
        ? $_POST["registration_start"] : null;

    $deadline = !empty($_POST["registration_deadline"])
        ? $_POST["registration_deadline"] : null;

    if (!in_array($status, ["Open", "Closed"], true)) {
        die("Invalid registration status.");
    }

    if ($start && $deadline && $deadline < $start) {
        $_SESSION["club_message"] =
            "Registration deadline cannot be earlier than start date.";

        header("Location: campus_club_management.php");
        exit;
    }

    // Check whether this fixed club already exists
    $check = $conn->prepare(
        "SELECT id FROM campus_clubs WHERE club_name = ? LIMIT 1"
    );

    $check->bind_param("s", $club_name);
    $check->execute();

    $existing = $check->get_result()->fetch_assoc();

    if ($existing) {

        // Update existing club information
        $id = (int)$existing["id"];

        $stmt = $conn->prepare(
            "UPDATE campus_clubs SET
                club_icon = ?,
                category = ?,
                description = ?,
                activities = ?,
                registration_status = ?,
                registration_start = ?,
                registration_deadline = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "sssssssi",
            $club_icon,
            $category,
            $description,
            $activities,
            $status,
            $start,
            $deadline,
            $id
        );

    } else {

        // Insert information for one of the four fixed clubs
        $stmt = $conn->prepare(
            "INSERT INTO campus_clubs
            (club_name, club_icon, category, description,
             activities, registration_status,
             registration_start, registration_deadline)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "ssssssss",
            $club_name,
            $club_icon,
            $category,
            $description,
            $activities,
            $status,
            $start,
            $deadline
        );
    }

    if ($stmt->execute()) {
        $_SESSION["club_message"] = "Club information saved successfully!";
    } else {
        $_SESSION["club_message"] = "Unable to save club information.";
    }

    header("Location: campus_club_management.php");
    exit;
}

// ------------------------------------
// MESSAGE
// ------------------------------------
if (!empty($_SESSION["club_message"])) {
    $message = $_SESSION["club_message"];
    unset($_SESSION["club_message"]);
}

// ------------------------------------
// LOAD EDIT DATA
// ------------------------------------
$editClub = null;

if (isset($_GET["edit"])) {

    $editId = (int)$_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM campus_clubs
         WHERE id = ?
         AND club_name IN (
            'Computer & Programming Club',
            'Cultural Club',
            'Environment Club',
            'Sports Club'
         )"
    );

    $stmt->bind_param("i", $editId);
    $stmt->execute();

    $editClub = $stmt->get_result()->fetch_assoc();
}

// ------------------------------------
// FORM DEFAULT VALUES
// ------------------------------------
$selectedClub = $editClub["club_name"] ?? $fixedClubs[0];

$iconValue = $editClub["club_icon"] ?? $defaults[$selectedClub][0];
$categoryValue = $editClub["category"] ?? $defaults[$selectedClub][1];
$descriptionValue = $editClub["description"] ?? $defaults[$selectedClub][2];
$activitiesValue = $editClub["activities"] ?? $defaults[$selectedClub][3];

$statusValue = $editClub["registration_status"] ?? "Closed";
$startValue = $editClub["registration_start"] ?? "";
$deadlineValue = $editClub["registration_deadline"] ?? "";

// ------------------------------------
// GET FOUR CLUB RECORDS
// ------------------------------------
$clubs = [];

$result = $conn->query(
    "SELECT * FROM campus_clubs
     WHERE club_name IN (
        'Computer & Programming Club',
        'Cultural Club',
        'Environment Club',
        'Sports Club'
     )
     ORDER BY FIELD(
        club_name,
        'Computer & Programming Club',
        'Cultural Club',
        'Environment Club',
        'Sports Club'
     )"
);

while ($row = $result->fetch_assoc()) {
    $clubs[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Club & Event Management</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f4f6fb;
    color: #1e293b;
}

.container {
    width: 92%;
    max-width: 1200px;
    margin: 35px auto;
}

.header {
    background: white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}

.header h1 {
    font-size: 27px;
    color: #172554;
    margin-bottom: 8px;
}

.header p {
    color: #64748b;
    font-size: 14px;
}

.message {
    background: #dcfce7;
    color: #166534;
    padding: 14px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.form-box {
    background: white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 28px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}

.form-box h2 {
    color: #172554;
    margin-bottom: 22px;
    font-size: 21px;
}

.form-group {
    margin-bottom: 17px;
}

.form-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    font-size: 14px;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    font-size: 14px;
    outline: none;
}

.form-group textarea {
    min-height: 100px;
    resize: vertical;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #2563eb;
}

.btn {
    padding: 11px 18px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
    font-size: 13px;
    font-weight: bold;
}

.save-btn {
    background: #2563eb;
    color: white;
}

.cancel-btn {
    background: #e2e8f0;
    color: #334155;
}

.edit-btn {
    background: #2563eb;
    color: white;
}

.delete-btn {
    background: #fee2e2;
    color: #dc2626;
}

.club-heading {
    margin-bottom: 17px;
    color: #172554;
}

.club-count {
    margin-bottom: 18px;
    color: #64748b;
}

.club-card {
    background: white;
    padding: 22px;
    border-radius: 12px;
    margin-bottom: 17px;
    box-shadow: 0 3px 12px rgba(0,0,0,0.05);
}

.club-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 14px;
}

.club-title {
    display: flex;
    align-items: center;
    gap: 12px;
}

.club-icon {
    width: 48px;
    height: 48px;
    background: #eff6ff;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.club-title h3 {
    color: #1e3a8a;
    font-size: 17px;
}

.category {
    color: #64748b;
    font-size: 13px;
    margin-top: 5px;
}

.description {
    color: #64748b;
    line-height: 1.7;
    font-size: 14px;
    margin-bottom: 14px;
}

.actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.actions form {
    margin: 0;
}

.status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.open {
    background: #dcfce7;
    color: #15803d;
}

.closed {
    background: #fee2e2;
    color: #b91c1c;
}

.empty {
    background: white;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
    color: #64748b;
}

@media(max-width: 600px) {
    .container {
        width: 94%;
    }

    .club-top {
        align-items: flex-start;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Club & Event Management</h1>
        <p>Manage information of the four university clubs.</p>
    </div>

    <?php if ($message): ?>
        <div class="message"><?= e($message) ?></div>
    <?php endif; ?>

    <!-- ADD / EDIT FORM -->
    <div class="form-box">

        <h2>
            <?= $editClub ? "Edit Club Information" : "Add Club Information" ?>
        </h2>

        <form method="POST">

            <input type="hidden" name="action" value="save">

            <input type="hidden" name="csrf_token"
                   value="<?= e($_SESSION["csrf_token"]) ?>">

            <div class="form-group">
                <label>Club Name</label>

                <select name="club_name" id="club_name"
                        onchange="changeClubDefaults()"
                        <?= $editClub ? "disabled" : "" ?>>

                    <?php foreach ($fixedClubs as $name): ?>
                        <option value="<?= e($name) ?>"
                            <?= $selectedClub === $name ? "selected" : "" ?>>
                            <?= e($name) ?>
                        </option>
                    <?php endforeach; ?>

                </select>

                <?php if ($editClub): ?>
                    <input type="hidden" name="club_name"
                           value="<?= e($selectedClub) ?>">
                    <small>Club name cannot be changed.</small>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Club Icon</label>
                <input type="text" name="club_icon"
                       id="club_icon"
                       value="<?= e($iconValue) ?>"
                       placeholder="Example: 💻">
            </div>

            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category"
                       id="category"
                       value="<?= e($categoryValue) ?>"
                       placeholder="Example: Technology">
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description"
                          id="description"
                          placeholder="Write club description..."
                          required><?= e($descriptionValue) ?></textarea>
            </div>

            <div class="form-group">
                <label>Activities</label>
                <textarea name="activities"
                          id="activities"
                          placeholder="Example: Workshops, competitions..."
                          required><?= e($activitiesValue) ?></textarea>
            </div>

            <div class="form-group">
                <label>Registration Status</label>

                <select name="registration_status">
                    <option value="Open"
                        <?= $statusValue === "Open" ? "selected" : "" ?>>
                        Open
                    </option>

                    <option value="Closed"
                        <?= $statusValue === "Closed" ? "selected" : "" ?>>
                        Closed
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Registration Start Date</label>
                <input type="date" name="registration_start"
                       value="<?= e($startValue) ?>">
            </div>

            <div class="form-group">
                <label>Registration Deadline</label>
                <input type="date" name="registration_deadline"
                       value="<?= e($deadlineValue) ?>">
            </div>

            <button type="submit" class="btn save-btn">
                <?= $editClub ? "Update Information" : "Save Club Information" ?>
            </button>

            <?php if ($editClub): ?>
                <a href="campus_club_management.php"
                   class="btn cancel-btn">Cancel</a>
            <?php endif; ?>

        </form>

    </div>

    <!-- CLUB LIST -->
    <h2 class="club-heading">Manage Fixed Clubs</h2>

    <div class="club-count">
        Available Clubs: <?= count($clubs) ?> / 4
    </div>

    <?php if (count($clubs) > 0): ?>

        <?php foreach ($clubs as $club): ?>

            <div class="club-card">

                <div class="club-top">

                    <div class="club-title">

                        <div class="club-icon">
                            <?= e($club["club_icon"]) ?>
                        </div>

                        <div>
                            <h3><?= e($club["club_name"]) ?></h3>
                            <div class="category">
                                <?= e($club["category"]) ?>
                            </div>
                        </div>

                    </div>

                    <div class="actions">

                        <a class="btn edit-btn"
                           href="?edit=<?= (int)$club["id"] ?>">
                            Edit
                        </a>

                        <form method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this club information?');">

                            <input type="hidden" name="csrf_token"
                                   value="<?= e($_SESSION["csrf_token"]) ?>">

                            <input type="hidden" name="action"
                                   value="delete">

                            <input type="hidden" name="id"
                                   value="<?= (int)$club["id"] ?>">

                            <button type="submit" class="btn delete-btn">
                                Delete
                            </button>

                        </form>

                    </div>

                </div>

                <p class="description">
                    <?= e($club["description"]) ?>
                </p>

                <span class="status <?= $club["registration_status"] === "Open" ? "open" : "closed" ?>">
                    Registration <?= e($club["registration_status"]) ?>
                </span>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="empty">
            No club information added yet. Use the form above to add information.
        </div>

    <?php endif; ?>

</div>

<script>
// Default information for the four fixed clubs
const clubDefaults = <?= json_encode($defaults, JSON_UNESCAPED_UNICODE) ?>;

function changeClubDefaults() {
    const name = document.getElementById("club_name").value;
    const data = clubDefaults[name];

    if (!data) return;

    document.getElementById("club_icon").value = data[0];
    document.getElementById("category").value = data[1];
    document.getElementById("description").value = data[2];
    document.getElementById("activities").value = data[3];
}
</script>

</body>
</html>