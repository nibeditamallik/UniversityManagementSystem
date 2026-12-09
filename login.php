<?php
session_start();
require_once "db.php";

$error = "";
$infoSuccess = "";

if (($_GET["verified"] ?? "") === "1") {
    $infoSuccess = "Email verified successfully! You can now sign in with your email and password.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = strtolower(trim($_POST["email"] ?? ""));
    $password = $_POST["password"] ?? "";

    if (empty($email) || empty($password)) {

        $error = "Please enter your email and password.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        $sql = "SELECT id, full_name, email, password, is_verified
                FROM students
                WHERE LOWER(TRIM(email)) = ?
                LIMIT 1";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $student = mysqli_fetch_assoc($result);

            if (
                $student &&
                password_verify($password, $student["password"])
            ) {

                if ((int)$student["is_verified"] !== 1) {

                    $error = "Your email is not verified yet. Please check your inbox and verify your email before signing in.";

                } else {

                    session_regenerate_id(true);

                    $_SESSION["student_id"] = $student["id"];
                    $_SESSION["student_name"] = $student["full_name"];
                    $_SESSION["student_email"] = $student["email"];

                    header("Location: dashboard.php");
                    exit();
                }

            } else {

                $error = "Incorrect email or password.";

            }

            mysqli_stmt_close($stmt);

        } else {

            $error = "Something went wrong. Please try again.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign In | University Management System</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="ums-login-header">

    <a href="index.html" class="ums-login-logo">
        University Management System
    </a>

    <a href="index.html" class="ums-back-home">
        Home
    </a>

</header>

<main class="ums-login-main">

    <div class="ums-login-card">

        <h1>Sign In to University Management System</h1>

        <p class="ums-login-subtitle">
            Enter your credentials to access your university portal.
        </p>

        <?php if (!empty($infoSuccess)): ?>

            <p style="color:green; text-align:center;">
                <?php echo htmlspecialchars($infoSuccess); ?>
            </p>

        <?php endif; ?>

        <?php if (!empty($error)): ?>

            <p style="color:red; text-align:center;">
                <?php echo htmlspecialchars($error); ?>
            </p>

        <?php endif; ?>

        <form action="" method="POST">

            <div class="ums-form-group">

                <label for="loginEmail">Email Address</label>

                <input type="email"
                    id="loginEmail"
                    name="email"
                    placeholder="Enter your email address"
                    value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    required>

            </div>

            <div class="ums-form-group">

                <label for="loginPassword">Password</label>

                <div class="ums-password-box">

                    <input type="password"
                        id="loginPassword"
                        name="password"
                        placeholder="Enter your password"
                        required>

                    <button type="button" id="showPassword">
                        Show
                    </button>

                </div>

            </div>

            <div class="ums-login-options">

                <label class="ums-remember">
                    <input type="checkbox" name="remember">
                    Remember me
                </label>

                <a href="#" class="ums-forgot">
                    Forgot Password?
                </a>

            </div>

            <button type="submit" class="ums-signin-button">
                Sign In
            </button>

        </form>

        <p class="ums-register-text">
            Don't have an account?
            <a href="register.php">Create Account</a>
        </p>

        <a href="index.html" class="ums-home-bottom">
            ← Back to Home
        </a>

    </div>

</main>

<footer class="ums-login-footer">
    University Management System | All Rights Reserved
</footer>

<script>

const passwordField = document.getElementById("loginPassword");
const showPasswordButton = document.getElementById("showPassword");

showPasswordButton.addEventListener("click", function () {

    if (passwordField.type === "password") {

        passwordField.type = "text";
        showPasswordButton.textContent = "Hide";

    } else {

        passwordField.type = "password";
        showPasswordButton.textContent = "Show";

    }

});

</script>

</body>
</html>