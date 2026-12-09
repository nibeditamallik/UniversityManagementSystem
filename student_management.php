<?php
require_once "admin_auth.php";
require_once "db.php";

$search = "";

if (isset($_GET["search"])) {
    $search = trim($_GET["search"]);
}

$sql = "SELECT id, full_name, email, student_id, department, created_at
        FROM students
        WHERE full_name LIKE ?
        OR email LIKE ?
        OR student_id LIKE ?
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);

$searchTerm = "%" . $search . "%";

$stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);

$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Management | UMS Admin</title>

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

.container {
    max-width: 1200px;
    margin: 40px auto;
    padding: 20px;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.header p {
    color: #8491a5;
    margin-top: 8px;
}

.back {
    background: #245fbd;
    color: white;
    padding: 11px 17px;
    border-radius: 7px;
    text-decoration: none;
}

.table-box {
    background: white;
    padding: 22px;
    border-radius: 12px;
    overflow-x: auto;
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 750px;
}

th, td {
    padding: 15px 12px;
    text-align: left;
    border-bottom: 1px solid #edf0f5;
    font-size: 14px;
}

th {
    background: #f1f5fc;
    color: #34425b;
}

td {
    color: #64748b;
}

tr:hover {
    background: #f9fbff;
}

.count {
    margin-bottom: 18px;
    color: #245fbd;
    font-weight: bold;
}

.empty {
    text-align: center;
    padding: 30px;
    color: #8491a5;
}

@media(max-width:600px) {
    .container {
        margin: 15px auto;
        padding: 12px;
    }

    .table-box {
        padding: 12px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h2>Student Management</h2>
            <p>View and manage registered students</p>
        </div>

        <a href="admin_dashboard.php" class="back">
            Back to Dashboard
        </a>
    </div>
<form method="GET" action="student_management.php"
      style="margin-bottom:20px; display:flex; gap:10px; flex-wrap:wrap;">

    <input type="text"
           name="search"
           placeholder="Search by name, email or student ID"
           value="<?php echo htmlspecialchars($search); ?>"
           style="padding:12px; width:300px; border:1px solid #ddd; border-radius:6px;">

    <button type="submit"
            style="padding:12px 20px; background:#245fbd; color:white; border:none; border-radius:6px; cursor:pointer;">
        Search
    </button>

    <a href="student_management.php"
       style="padding:12px 20px; background:#64748b; color:white; border-radius:6px; text-decoration:none;">
        Reset
    </a>

</form>
    <div class="table-box">

        <p class="count">
            Registered Student List
        </p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Student ID</th>
                    <th>Department</th>
                    <th>Registration Date</th>
                    <th>Action</th>
                    <td>
    <a href="edit_student.php?id=<?php echo (int)$student['id']; ?>">
        Edit
    </a>
</td>
<form action="delete_student.php" method="POST"
      onsubmit="return confirm('Are you sure you want to delete this student?');"
      style="display:inline;">

    <input type="hidden" name="id"
           value="<?php echo (int)$student['id']; ?>">

    <button type="submit"
            style="background:#dc3545; color:white; border:none;
                   padding:7px 12px; border-radius:5px; cursor:pointer;">
        Delete
    </button>

</form>
                </tr>
            </thead>

            <tbody>

            <?php if ($result && $result->num_rows > 0): ?>

    <?php while ($student = $result->fetch_assoc()): ?>

        <tr>
            <td><?php echo htmlspecialchars($student["id"]); ?></td>
            <td><?php echo htmlspecialchars($student["full_name"]); ?></td>
            <td><?php echo htmlspecialchars($student["email"]); ?></td>
            <td><?php echo htmlspecialchars($student["student_id"]); ?></td>
            <td><?php echo htmlspecialchars($student["department"]); ?></td>
            <td><?php echo htmlspecialchars($student["created_at"]); ?></td>

            <td>
                <a href="edit_student.php?id=<?php echo (int)$student['id']; ?>">
                    Edit
                </a>
            </td>
        </tr>
                    

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="7" class="empty">
                        No students registered yet.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>