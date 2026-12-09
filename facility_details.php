<?php
require_once "db.php";

$facility = null;

if (isset($_GET["id"])) {

    $id = (int) $_GET["id"];

    $stmt = $conn->prepare(
        "SELECT * FROM campus_facilities WHERE id=?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $facility = $result->fetch_assoc();
}

if (!$facility) {
    die("Facility not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo htmlspecialchars($facility["facility_name"]); ?> | UMS</title>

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
    padding: 40px 20px;
}

.facility-container {
    max-width: 850px;
    margin: auto;
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,.06);
}

.facility-icon {
    font-size: 55px;
    margin-bottom: 20px;
}

h1 {
    color: #173b70;
    margin-bottom: 15px;
}

.description {
    color: #64748b;
    line-height: 1.7;
    margin-bottom: 25px;
}

.info-box {
    background: #f4f7fc;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 15px;
}

.info-box h3 {
    color: #245fbd;
    margin-bottom: 10px;
    font-size: 17px;
}

.info-box p {
    line-height: 1.7;
    color: #46546b;
    overflow-wrap: anywhere;
}

.back-link {
    display: inline-block;
    margin-top: 25px;
    text-decoration: none;
    color: #245fbd;
    font-weight: bold;
}

.back-link:hover {
    color: #173b70;
}

@media(max-width:600px) {
    .facility-container {
        padding: 25px;
    }
}

</style>

</head>

<body>

<div class="facility-container">

    <div class="facility-icon">
        <?php echo htmlspecialchars($facility["facility_icon"]); ?>
    </div>

    <h1>
        <?php echo htmlspecialchars($facility["facility_name"]); ?>
    </h1>

    <p class="description">
        <?php echo htmlspecialchars($facility["description"]); ?>
    </p>

    <div class="info-box">
        <h3>Opening Hours</h3>
        <p>
            <?php echo htmlspecialchars($facility["opening_hours"] ?: "Not available"); ?>
        </p>
    </div>

    <div class="info-box">
        <h3>Location</h3>
        <p>
            <?php echo htmlspecialchars($facility["location"] ?: "Not available"); ?>
        </p>
    </div>

    <div class="info-box">
        <h3>Contact Information</h3>
        <p>
            <?php echo htmlspecialchars($facility["contact_info"] ?: "Not available"); ?>
        </p>
    </div>

    <div class="info-box">
        <h3>Additional Details</h3>
        <p>
            <?php echo nl2br(htmlspecialchars($facility["additional_details"] ?: "No additional information available")); ?>
        </p>
    </div>

    <a href="campus.php#facilities" class="back-link">
        ← Back to Campus Facilities
    </a>

</div>

</body>
</html>