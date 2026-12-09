<?php
require_once "admin_auth.php";
require_once "db.php";

$message = "";

// ADD DEPARTMENT
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_department"])) {

    $dept_name = trim($_POST["dept_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $hod = trim($_POST["hod"] ?? "");
    $programs = trim($_POST["programs"] ?? "");
    $careers = trim($_POST["careers"] ?? "");

    if ($dept_name === "") {
        $message = "Department name is required.";
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO departments
            (dept_name, description, hod, programs, careers)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssss",
            $dept_name,
            $description,
            $hod,
            $programs,
            $careers
        );

        if ($stmt->execute()) {
            header("Location: department_management.php?msg=added");
            exit();
        } else {
            $message = "Unable to add department.";
        }

        $stmt->close();
    }
}


// UPDATE DEPARTMENT
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_department"])) {

    $id = (int)($_POST["department_id"] ?? 0);

    $dept_name = trim($_POST["dept_name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $hod = trim($_POST["hod"] ?? "");
    $programs = trim($_POST["programs"] ?? "");
    $careers = trim($_POST["careers"] ?? "");

    if ($id <= 0 || $dept_name === "") {
        $message = "Valid department ID and name are required.";
    } else {

        $stmt = $conn->prepare(
            "UPDATE departments
             SET dept_name = ?,
                 description = ?,
                 hod = ?,
                 programs = ?,
                 careers = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "sssssi",
            $dept_name,
            $description,
            $hod,
            $programs,
            $careers,
            $id
        );

        if ($stmt->execute()) {
            header("Location: department_management.php?msg=updated");
            exit();
        } else {
            $message = "Unable to update department.";
        }

        $stmt->close();
    }
}


// DELETE DEPARTMENT
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_department"])) {

    $id = (int)($_POST["department_id"] ?? 0);

    if ($id > 0) {

        $stmt = $conn->prepare(
            "DELETE FROM departments WHERE id = ?"
        );

        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            header("Location: department_management.php?msg=deleted");
            exit();
        } else {
            $message = "Unable to delete department.";
        }

        $stmt->close();
    }
}


// SUCCESS MESSAGES
if (isset($_GET["msg"])) {

    if ($_GET["msg"] === "added") {
        $message = "Department added successfully!";
    } elseif ($_GET["msg"] === "updated") {
        $message = "Department updated successfully!";
    } elseif ($_GET["msg"] === "deleted") {
        $message = "Department deleted successfully!";
    }
}


// GET DEPARTMENT FOR EDITING
$editDepartment = null;

if (isset($_GET["edit"])) {

    $editId = (int)$_GET["edit"];

    if ($editId > 0) {

        $stmt = $conn->prepare(
            "SELECT * FROM departments WHERE id = ?"
        );

        $stmt->bind_param("i", $editId);
        $stmt->execute();

        $editResult = $stmt->get_result();
        $editDepartment = $editResult->fetch_assoc();

        $stmt->close();
    }
}


// GET ALL DEPARTMENTS
$result = $conn->query(
    "SELECT * FROM departments ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Department Management | UMS</title>

<style>

* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    background: #f4f6fb;
    color: #26334a;
}

.container {
    max-width: 1050px;
    margin: 35px auto;
    padding: 20px;
}

h2 {
    margin-bottom: 25px;
}

.form-box, .table-box {
    background: white;
    padding: 25px;
    border-radius: 12px;
    margin-bottom: 25px;
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin: 8px 0 17px;
    border: 1px solid #dce2eb;
    border-radius: 7px;
    font-size: 14px;
}

textarea {
    min-height: 90px;
    resize: vertical;
}

button {
    background: #245fbd;
    color: white;
    border: none;
    padding: 11px 18px;
    border-radius: 7px;
    cursor: pointer;
}

button:hover {
    opacity: .9;
}

.edit-btn {
    background: #e99a20;
    text-decoration: none;
    color: white;
    padding: 10px 15px;
    border-radius: 7px;
    display: inline-block;
    font-size: 13px;
}

.delete-btn {
    background: #e74c3c;
}

.cancel-btn {
    display: inline-block;
    background: #64748b;
    color: white;
    padding: 11px 18px;
    border-radius: 7px;
    text-decoration: none;
    margin-left: 7px;
}

.message {
    background: #e5f5e9;
    color: #176b35;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 13px;
    border-bottom: 1px solid #e5e9f0;
    text-align: left;
}

th {
    background: #edf2fa;
}

.back {
    display: inline-block;
    margin-bottom: 20px;
    color: #245fbd;
    text-decoration: none;
}

.action-buttons {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

@media(max-width:650px) {

    .table-box {
        overflow-x: auto;
    }

}

</style>

</head>

<body>

<div class="container">

<a href="admin_dashboard.php" class="back">
    ← Back to Dashboard
</a>

<h2>Department Management</h2>


<?php if ($message !== ""): ?>

    <div class="message">
        <?php echo htmlspecialchars($message); ?>
    </div>

<?php endif; ?>


<!-- ADD / EDIT FORM -->

<div class="form-box">

    <h3>
        <?php echo $editDepartment ? "Edit Department" : "Add New Department"; ?>
    </h3>

    <form method="POST">

        <?php if ($editDepartment): ?>

            <input type="hidden"
                   name="department_id"
                   value="<?php echo (int)$editDepartment["id"]; ?>">

        <?php endif; ?>


        <label>Department Name</label>

        <input
            type="text"
            name="dept_name"
            placeholder="Example: Computer Science and Engineering"
            value="<?php echo htmlspecialchars($editDepartment["dept_name"] ?? ""); ?>"
            required
        >


        <label>Description</label>

        <textarea
            name="description"
            placeholder="Write department information"><?php echo htmlspecialchars($editDepartment["description"] ?? ""); ?></textarea>


        <label>Head of Department (HOD)</label>

        <input
            type="text"
            name="hod"
            placeholder="Enter HOD name"
            value="<?php echo htmlspecialchars($editDepartment["hod"] ?? ""); ?>"
        >


        <label>Available Programs</label>

        <textarea
            name="programs"
            placeholder="Example: B.Sc, M.Sc"><?php echo htmlspecialchars($editDepartment["programs"] ?? ""); ?></textarea>


        <label>Career Opportunities</label>

        <textarea
            name="careers"
            placeholder="Example: Software Engineer, Lecturer"><?php echo htmlspecialchars($editDepartment["careers"] ?? ""); ?></textarea>


        <?php if ($editDepartment): ?>

            <button type="submit" name="update_department">
                Update Department
            </button>

            <a href="department_management.php" class="cancel-btn">
                Cancel
            </a>

        <?php else: ?>

            <button type="submit" name="add_department">
                Add Department
            </button>

        <?php endif; ?>

    </form>

</div>


<!-- DEPARTMENT LIST -->

<div class="table-box">

    <h3>Department List</h3>

    <table>

        <tr>
            <th>ID</th>
            <th>Department</th>
            <th>HOD</th>
            <th>Action</th>
        </tr>


        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($row = $result->fetch_assoc()): ?>

                <tr>

                    <td>
                        <?php echo (int)$row["id"]; ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["dept_name"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["hod"] ?? ""); ?>
                    </td>

                    <td>

                        <div class="action-buttons">

                            <a
                                href="department_management.php?edit=<?php echo (int)$row["id"]; ?>"
                                class="edit-btn">
                                Edit
                            </a>


                            <form method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this department?');">

                                <input
                                    type="hidden"
                                    name="department_id"
                                    value="<?php echo (int)$row["id"]; ?>"
                                >

                                <button
                                    type="submit"
                                    name="delete_department"
                                    class="delete-btn">
                                    Delete
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="4">
                    No departments added yet.
                </td>
            </tr>

        <?php endif; ?>

    </table>

</div>

</div>

</body>
</html>