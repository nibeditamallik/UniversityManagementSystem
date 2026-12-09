<?php
require_once "auth.php";
require_once "db.php";

$contact = null;

if (isset($_GET["id"])) {

    $id = (int) $_GET["id"];

    $stmt = $conn->prepare(
        "SELECT * FROM important_contacts WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $contact = $result->fetch_assoc();
}

if (!$contact) {
    die("Contact not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?php echo htmlspecialchars($contact["contact_name"]); ?> | UMS</title>

<link rel="stylesheet" href="style.css">

<style>

body {
    background: #f4f6fb;
}

.contact-details-container {
    max-width: 850px;
    margin: 60px auto;
    padding: 35px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 5px 25px rgba(0,0,0,.06);
}

.contact-details-icon {
    font-size: 50px;
    margin-bottom: 20px;
}

.contact-details-container h1 {
    color: #173b70;
    margin-bottom: 15px;
}

.contact-description {
    color: #64748b;
    line-height: 1.8;
    margin-bottom: 25px;
}

.contact-info-box {
    background: #f4f7fc;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 18px;
}

.contact-info-box h3 {
    color: #245fbd;
    margin-bottom: 10px;
}

.contact-info-box p {
    color: #46546b;
    line-height: 1.8;
    overflow-wrap: anywhere;
}

.contact-back-link {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    color: #245fbd;
    font-weight: 600;
}

.contact-back-link:hover {
    color: #173b70;
}

@media(max-width:600px) {

    .contact-details-container {
        margin: 25px 15px;
        padding: 25px;
    }

}

</style>

</head>

<body>

<div class="contact-details-container">

    <div class="contact-details-icon">
        <?php echo htmlspecialchars($contact["icon"] ?? ""); ?>
    </div>

    <h1>
        <?php echo htmlspecialchars($contact["contact_name"]); ?>
    </h1>

    <p class="contact-description">
        <?php echo htmlspecialchars($contact["description"] ?? ""); ?>
    </p>

  
        <h3>Contact Information</h3>

        <p>
            <?php echo htmlspecialchars($contact["contact_info"] ?: "Not available"); ?>
        </p>

    </div>

    <a href="campus.php#contacts" class="contact-back-link">
        ← Back to Important Contacts
    </a>
<div class="contact-info-box">
    <h3>Contact Information</h3>
    <p>
        <?php
        $info = $contact["contact_info"] ?? "";

        if (filter_var($info, FILTER_VALIDATE_EMAIL)) {
            echo '<a href="mailto:' . htmlspecialchars($info) . '" style="color:#245fbd; text-decoration:underline;">' .
                 htmlspecialchars($info) . '</a>';
        } else {
            echo htmlspecialchars($info ?: "Not available");
        }
        ?>
    </p>
</div>
</div>

</body>
</html>