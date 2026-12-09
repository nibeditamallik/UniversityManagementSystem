<?php
require_once "admin_auth.php";
require_once "db.php";

$message = "";

// Upload folder path
$uploadDir = "uploads/study_resources/";
$targetDir = __DIR__ . DIRECTORY_SEPARATOR . "uploads"
           . DIRECTORY_SEPARATOR . "study_resources"
           . DIRECTORY_SEPARATOR;

// Escape output
function e($value) {
    return htmlspecialchars($value ?? "", ENT_QUOTES, "UTF-8");
}

// PDF upload function
function uploadPDF($field, $uploadDir, $targetDir) {

    if (!isset($_FILES[$field]) ||
        $_FILES[$field]["error"] === UPLOAD_ERR_NO_FILE) {
        return [null, null];
    }

    if ($_FILES[$field]["error"] !== UPLOAD_ERR_OK) {
        return [null, "File upload failed. Error code: " . $_FILES[$field]["error"]];
    }

    if ($_FILES[$field]["size"] > 10 * 1024 * 1024) {
        return [null, "PDF size must be below 10 MB."];
    }

    $tmpName = $_FILES[$field]["tmp_name"];

    $extension = strtolower(
        pathinfo($_FILES[$field]["name"], PATHINFO_EXTENSION)
    );

    $mime = mime_content_type($tmpName);

    if ($extension !== "pdf" || $mime !== "application/pdf") {
        return [null, "Only PDF files are allowed."];
    }

    // Check upload folder
    if (!is_dir($targetDir)) {
        return [null, "Folder not found: " . $targetDir];
    }

    if (!is_writable($targetDir)) {
        return [null, "Upload folder is not writable: " . $targetDir];
    }

    // Generate unique file name
    $fileName = bin2hex(random_bytes(8)) . ".pdf";

    $destination = $targetDir . $fileName;

    // Move uploaded file
    if (!move_uploaded_file($tmpName, $destination)) {
        return [null, "Could not save uploaded PDF. Check PHP upload settings."];
    }

    return [$uploadDir . $fileName, null];
}

// Delete stored PDF
function removePDF($path) {

    if (
        $path &&
        strpos($path, "uploads/study_resources/") === 0
    ) {
        $fullPath = __DIR__ . DIRECTORY_SEPARATOR .
                    str_replace("/", DIRECTORY_SEPARATOR, $path);

        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }
}

// Edit mode
$editResource = null;

if (isset($_GET["edit"])) {

    $id = (int) $_GET["edit"];

    $stmt = $conn->prepare(
        "SELECT * FROM study_resources WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editResource = $stmt->get_result()->fetch_assoc();

    if (!$editResource) {
        $message = "Resource not found.";
    }
}

// Add / Update / Delete
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Delete resource
    if (isset($_POST["delete_id"])) {

        $id = (int) $_POST["delete_id"];

        $stmt = $conn->prepare(
            "SELECT file_path FROM study_resources WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $old = $stmt->get_result()->fetch_assoc();

        if ($old) {

            $stmt = $conn->prepare(
                "DELETE FROM study_resources WHERE id = ?"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();

            removePDF($old["file_path"]);

            header("Location: study_resource_management.php?deleted=1");
            exit;
        }
    }

    // Add or update resource
    if (isset($_POST["save_resource"])) {

        $id = (int) ($_POST["id"] ?? 0);
        $title = trim($_POST["title"] ?? "");
        $type = $_POST["type"] ?? "";
        $description = trim($_POST["description"] ?? "");
        $externalUrl = trim($_POST["external_url"] ?? "");

        $allowedTypes = [
            "lecture_notes",
            "previous_questions",
            "reference_books",
            "lab_manuals"
        ];

        if ($title === "" || !in_array($type, $allowedTypes, true)) {

            $message = "Please enter a title and select a valid category.";

        } elseif (
            $externalUrl !== "" &&
            !filter_var($externalUrl, FILTER_VALIDATE_URL)
        ) {

            $message = "Please enter a valid resource URL.";

        } else {

            $oldFile = null;

            // Get old file during editing
            if ($id > 0) {

                $stmt = $conn->prepare(
                    "SELECT file_path FROM study_resources WHERE id = ?"
                );

                $stmt->bind_param("i", $id);
                $stmt->execute();

                $old = $stmt->get_result()->fetch_assoc();

                if (!$old) {
                    $message = "Resource not found.";
                } else {
                    $oldFile = $old["file_path"];
                }
            }

            if ($message === "") {

                [$newFile, $uploadError] = uploadPDF(
                    "resource_file",
                    $uploadDir,
                    $targetDir
                );

                if ($uploadError) {

                    $message = $uploadError;

                } else {

                    $filePath = $newFile ?: $oldFile;

                    if (!$filePath && !$externalUrl) {

                        $message = "Please upload a PDF or provide a resource URL.";

                    } else {

                        if ($id > 0) {

                            // Update resource
                            $stmt = $conn->prepare(
                                "UPDATE study_resources
                                 SET title=?, type=?, description=?,
                                     file_path=?, external_url=?
                                 WHERE id=?"
                            );

                            $stmt->bind_param(
                                "sssssi",
                                $title,
                                $type,
                                $description,
                                $filePath,
                                $externalUrl,
                                $id
                            );

                            $stmt->execute();

                            if ($newFile) {
                                removePDF($oldFile);
                            }

                            header("Location: study_resource_management.php?updated=1");
                            exit;

                        } else {

                            // Insert new resource
                            $stmt = $conn->prepare(
                                "INSERT INTO study_resources
                                 (title, type, description, file_path, external_url)
                                 VALUES (?, ?, ?, ?, ?)"
                            );

                            $stmt->bind_param(
                                "sssss",
                                $title,
                                $type,
                                $description,
                                $filePath,
                                $externalUrl
                            );

                            $stmt->execute();

                            header("Location: study_resource_management.php?added=1");
                            exit;
                        }
                    }

                    // Remove new PDF if saving failed
                    if ($message !== "" && $newFile) {
                        removePDF($newFile);
                    }
                }
            }
        }
    }
}

// Success messages
if (isset($_GET["added"])) {
    $message = "Resource added successfully!";
} elseif (isset($_GET["updated"])) {
    $message = "Resource updated successfully!";
} elseif (isset($_GET["deleted"])) {
    $message = "Resource deleted successfully!";
}

// Fetch resources
$resources = $conn->query(
    "SELECT * FROM study_resources ORDER BY id DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Study Resources Management | UMS</title>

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

.main {
    padding: 35px;
    max-width: 1200px;
    margin: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 30px;
}

.header p {
    color: #7d899d;
    margin-top: 8px;
}

.back-btn {
    background: #172b4d;
    color: white;
    text-decoration: none;
    padding: 11px 18px;
    border-radius: 7px;
}

.panel {
    background: white;
    padding: 28px;
    border-radius: 12px;
    box-shadow: 0 3px 15px rgba(0,0,0,.05);
    margin-bottom: 30px;
}

.panel h2 {
    margin-bottom: 22px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.full {
    grid-column: 1 / -1;
}

label {
    font-weight: bold;
    font-size: 14px;
}

input, select, textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #dce2ec;
    border-radius: 7px;
    outline: none;
}

textarea {
    min-height: 100px;
    resize: vertical;
}

input:focus, select:focus, textarea:focus {
    border-color: #245fbd;
}

.save-btn {
    background: #245fbd;
    color: white;
    border: none;
    padding: 13px 22px;
    border-radius: 7px;
    cursor: pointer;
    font-size: 15px;
}

.cancel-btn {
    color: #555;
    text-decoration: none;
    margin-left: 12px;
}

.message {
    background: #e7f4ea;
    color: #26743b;
    padding: 13px;
    border-radius: 7px;
    margin-bottom: 20px;
    overflow-wrap: anywhere;
}

.table-wrap {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 700px;
}

th, td {
    padding: 15px;
    border-bottom: 1px solid #edf0f5;
    text-align: left;
}

th {
    background: #f5f7fb;
    color: #526078;
}

.action {
    color: #245fbd;
    text-decoration: none;
    margin-right: 10px;
}

.delete-btn {
    background: #e74c3c;
    color: white;
    border: none;
    padding: 7px 11px;
    border-radius: 5px;
    cursor: pointer;
}

@media(max-width:650px) {

    .main {
        padding: 18px;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }

    .full {
        grid-column: auto;
    }

}

</style>

</head>

<body>

<div class="main">

    <div class="header">

        <div>
            <h1>Study Resources Management</h1>
            <p>Add and manage academic learning materials.</p>
        </div>

        <a href="admin_dashboard.php" class="back-btn">
            Back to Dashboard
        </a>

    </div>

    <?php if ($message !== ""): ?>

        <div class="message">
            <?php echo e($message); ?>
        </div>

    <?php endif; ?>


    <!-- ADD / EDIT FORM -->

    <div class="panel">

        <h2>
            <?php echo $editResource ? "Edit Resource" : "Add New Resource"; ?>
        </h2>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id"
                value="<?php echo e($editResource["id"] ?? ""); ?>">

            <div class="form-grid">

                <div class="form-group">

                    <label>Resource Title</label>

                    <input type="text" name="title"
                        placeholder="Enter resource title"
                        value="<?php echo e($editResource["title"] ?? ""); ?>"
                        required>

                </div>


                <div class="form-group">

                    <label>Resource Category</label>

                    <select name="type" required>

                        <option value="">Select Category</option>

                        <option value="lecture_notes"
                        <?php if (($editResource["type"] ?? "") === "lecture_notes") echo "selected"; ?>>
                            Lecture Notes
                        </option>

                        <option value="previous_questions"
                        <?php if (($editResource["type"] ?? "") === "previous_questions") echo "selected"; ?>>
                            Previous Year Questions
                        </option>

                        <option value="reference_books"
                        <?php if (($editResource["type"] ?? "") === "reference_books") echo "selected"; ?>>
                            Reference Books
                        </option>

                        <option value="lab_manuals"
                        <?php if (($editResource["type"] ?? "") === "lab_manuals") echo "selected"; ?>>
                            Lab Manuals
                        </option>

                    </select>

                </div>


                <div class="form-group full">

                    <label>Description</label>

                    <textarea name="description"
                        placeholder="Enter resource description"><?php echo e($editResource["description"] ?? ""); ?></textarea>

                </div>


                <div class="form-group full">

                    <label>Upload PDF (Maximum 10 MB)</label>

                    <input type="file" name="resource_file"
                        accept=".pdf,application/pdf">

                    <?php if (!empty($editResource["file_path"])): ?>

                        <small>
                            Current PDF:
                            <?php echo e(basename($editResource["file_path"])); ?>
                        </small>

                    <?php endif; ?>

                </div>


                <div class="form-group full">

                    <label>External Resource URL (Optional)</label>

                    <input type="url" name="external_url"
                        placeholder="https://example.com/resource"
                        value="<?php echo e($editResource["external_url"] ?? ""); ?>">

                </div>


                <div class="form-group full">

                    <button type="submit" name="save_resource"
                        class="save-btn">

                        <?php echo $editResource ? "Update Resource" : "Add Resource"; ?>

                    </button>

                    <?php if ($editResource): ?>

                        <a href="study_resource_management.php"
                            class="cancel-btn">
                            Cancel Edit
                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </form>

    </div>


    <!-- RESOURCE LIST -->

    <div class="panel">

        <h2>All Study Resources</h2>

        <div class="table-wrap">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Resource</th>
                        <th>Actions</th>
                    </tr>

                </thead>

                <tbody>

                <?php if ($resources && $resources->num_rows > 0): ?>

                    <?php while ($row = $resources->fetch_assoc()): ?>

                    <tr>

                        <td><?php echo e($row["id"]); ?></td>

                        <td><?php echo e($row["title"]); ?></td>

                        <td>

                            <?php

                            $categories = [
                                "lecture_notes" => "Lecture Notes",
                                "previous_questions" => "Previous Year Questions",
                                "reference_books" => "Reference Books",
                                "lab_manuals" => "Lab Manuals"
                            ];

                            echo e($categories[$row["type"]] ?? $row["type"]);

                            ?>

                        </td>

                        <td>

                            <?php if ($row["file_path"]): ?>

                                <a href="<?php echo e($row["file_path"]); ?>"
                                    target="_blank">
                                    View PDF
                                </a>

                            <?php endif; ?>

                            <?php if ($row["external_url"]): ?>

                                <a href="<?php echo e($row["external_url"]); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer">
                                    Open Link
                                </a>

                            <?php endif; ?>

                        </td>

                        <td>

                            <a class="action"
                                href="study_resource_management.php?edit=<?php echo e($row["id"]); ?>">
                                Edit
                            </a>

                            <form method="POST" style="display:inline;"
                                onsubmit="return confirm('Are you sure you want to delete this resource?');">

                                <input type="hidden" name="delete_id"
                                    value="<?php echo e($row["id"]); ?>">

                                <button type="submit" class="delete-btn">
                                    Delete
                                </button>

                            </form>

                        </td>

                    </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5">No study resources added yet.</td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>