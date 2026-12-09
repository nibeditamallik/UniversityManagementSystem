<?php
require_once "admin_auth.php";
require_once "db.php";

$message = "";
$edit_data = null;

// Delete feature
if (isset($_POST["delete_id"])) {
    $id = (int)$_POST["delete_id"];

    $stmt = $conn->prepare("DELETE FROM campus_club_features WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: club_feature_management.php");
    exit;
}

// Add or Update feature
if (isset($_POST["save_feature"])) {
    $id = (int)($_POST["id"] ?? 0);
    $name = trim($_POST["feature_name"]);
    $icon = trim($_POST["icon"]);
    $description = trim($_POST["description"]);

    if ($id > 0) {
        $stmt = $conn->prepare(
            "UPDATE campus_club_features
             SET feature_name=?, icon=?, description=?
             WHERE id=?"
        );
        $stmt->bind_param("sssi", $name, $icon, $description, $id);
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO campus_club_features
             (feature_name, icon, description)
             VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $name, $icon, $description);
    }

    $stmt->execute();

    header("Location: club_feature_management.php");
    exit;
}

// Load feature for editing
if (isset($_GET["edit"])) {
    $id = (int)$_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM campus_club_features WHERE id=?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $edit_data = $stmt->get_result()->fetch_assoc();
}

// Fetch all features
$result = $conn->query(
    "SELECT * FROM campus_club_features ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Club Feature Management | UMS</title>

<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6fb;
    margin: 0;
    padding: 30px;
    color: #1e293b;
}

.container {
    max-width: 1000px;
    margin: auto;
}

h1 {
    color: #173b70;
    margin-bottom: 10px;
}

.form-box, .list-box {
    background: white;
    padding: 25px;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    margin-top: 25px;
}

label {
    display: block;
    font-weight: bold;
    margin-top: 15px;
    margin-bottom: 8px;
}

input, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #dbe2ec;
    border-radius: 8px;
    box-sizing: border-box;
}

textarea {
    min-height: 100px;
    resize: vertical;
}

button, .edit-btn {
    background: #245fbd;
    color: white;
    border: none;
    padding: 10px 18px;
    border-radius: 7px;
    cursor: pointer;
    text-decoration: none;
    display: inline-block;
}

button:hover, .edit-btn:hover {
    background: #173b70;
}

.cancel-btn {
    color: #64748b;
    margin-left: 10px;
    text-decoration: none;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    padding: 14px;
    border-bottom: 1px solid #e5eaf1;
    text-align: left;
}

th {
    background: #f4f7fc;
}

.delete-btn {
    background: #dc3545;
}

.delete-btn:hover {
    background: #b91c1c;
}

.actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

@media(max-width:700px) {
    body {
        padding: 12px;
    }

    table {
        font-size: 13px;
    }

    th, td {
        padding: 8px;
    }
}
</style>
</head>

<body>

<div class="container">

<h1>Campus Club Features Management</h1>
<p>Add, update and manage campus life features.</p>

<div class="form-box">

<h2><?php echo $edit_data ? "Edit Feature" : "Add New Feature"; ?></h2>

<form method="POST">

<input type="hidden" name="id"
value="<?php echo (int)($edit_data["id"] ?? 0); ?>">

<label>Feature Name</label>
<input type="text" name="feature_name"
value="<?php echo htmlspecialchars($edit_data["feature_name"] ?? ""); ?>"
required>

<label>Icon (Emoji)</label>
<input type="text" name="icon"
value="<?php echo htmlspecialchars($edit_data["icon"] ?? ""); ?>"
placeholder="🎉">

<label>Description</label>
<textarea name="description" required><?php
echo htmlspecialchars($edit_data["description"] ?? "");
?></textarea>

<br><br>

<button type="submit" name="save_feature">
<?php echo $edit_data ? "Update Feature" : "Add Feature"; ?>
</button>

<?php if ($edit_data): ?>
<a href="club_feature_management.php" class="cancel-btn">
Cancel
</a>
<?php endif; ?>

</form>

</div>

<div class="list-box">

<h2>All Campus Features</h2>

<table>

<tr>
<th>Icon</th>
<th>Feature Name</th>
<th>Description</th>
<th>Actions</th>
</tr>

<?php while ($row = $result->fetch_assoc()): ?>

<tr>

<td><?php echo htmlspecialchars($row["icon"] ?? ""); ?></td>

<td><?php echo htmlspecialchars($row["feature_name"]); ?></td>

<td><?php echo htmlspecialchars($row["description"]); ?></td>

<td>
<div class="actions">

<a class="edit-btn"
href="?edit=<?php echo (int)$row["id"]; ?>">
Edit
</a>

<form method="POST"
onsubmit="return confirm('Delete this feature?');">

<input type="hidden" name="delete_id"
value="<?php echo (int)$row["id"]; ?>">

<button type="submit" class="delete-btn">
Delete
</button>

</form>

</div>
</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

</body>
</html>