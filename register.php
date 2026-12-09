<?php
// Handle AJAX JSON API calls from the registration script
if (
    $_SERVER["REQUEST_METHOD"] === "POST" &&
    stripos($_SERVER["CONTENT_TYPE"] ?? "", "application/json") !== false
) {
    define("UMS_JSON_API", true);
    require_once "db.php";

    header("Content-Type: application/json; charset=UTF-8");

    function sendJson($success, $message, $status = 200) {
        http_response_code($status);
        echo json_encode([
            "success" => $success,
            "message" => $message
        ]);
        exit();
    }

    $input = json_decode(file_get_contents("php://input"), true);
    if (!is_array($input)) {
        sendJson(false, "Invalid request payload.", 400);
    }

    $action = $input["action"] ?? "";
    $full_name = trim($input["full_name"] ?? "");
    $student_id = trim($input["student_id"] ?? "");
    $email = strtolower(trim($input["email"] ?? ""));
    $department = trim($input["department"] ?? "");
    $password = $input["password"] ?? "";
    $confirm_password = $input["confirm_password"] ?? "";

    if (
        empty($full_name) || empty($student_id) ||
        empty($email) || empty($department) ||
        empty($password) || empty($confirm_password)
    ) {
        sendJson(false, "Please fill in all fields.", 400);
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendJson(false, "Please enter a valid email address.", 400);
    }

    if (strlen($password) < 6) {
        sendJson(false, "Password must be at least 6 characters.", 400);
    }

    if ($password !== $confirm_password) {
        sendJson(false, "Passwords do not match.", 400);
    }

    if ($action === "check_availability") {
        $check = mysqli_prepare(
            $conn,
            "SELECT id FROM students WHERE LOWER(TRIM(email)) = ? OR TRIM(student_id) = ? LIMIT 1"
        );

        if (!$check) {
            sendJson(false, "Database error: " . mysqli_error($conn), 500);
        }

        mysqli_stmt_bind_param($check, "ss", $email, $student_id);
        mysqli_stmt_execute($check);
        $result = mysqli_stmt_get_result($check);
        $exists = mysqli_num_rows($result) > 0;
        mysqli_stmt_close($check);

        if ($exists) {
            sendJson(false, "Email or Student ID already exists.", 409);
        }

        sendJson(true, "Available.", 200);
    }

    if ($action === "save_student") {
        mysqli_begin_transaction($conn);

        try {
            $check = mysqli_prepare(
                $conn,
                "SELECT id FROM students WHERE LOWER(TRIM(email)) = ? OR TRIM(student_id) = ? LIMIT 1 FOR UPDATE"
            );

            if (!$check) {
                throw new Exception("Database error: " . mysqli_error($conn));
            }

            mysqli_stmt_bind_param($check, "ss", $email, $student_id);
            mysqli_stmt_execute($check);
            $result = mysqli_stmt_get_result($check);
            $exists = mysqli_num_rows($result) > 0;
            mysqli_stmt_close($check);

            if ($exists) {
                mysqli_rollback($conn);
                sendJson(false, "Email or Student ID already exists.", 409);
            }

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insert = mysqli_prepare(
                $conn,
                "INSERT INTO students (full_name, email, password, student_id, department, is_verified)
                 VALUES (?, ?, ?, ?, ?, 0)"
            );

            if (!$insert) {
                throw new Exception("Database error: " . mysqli_error($conn));
            }

            mysqli_stmt_bind_param(
                $insert,
                "sssss",
                $full_name,
                $email,
                $hashed_password,
                $student_id,
                $department
            );

            if (!mysqli_stmt_execute($insert)) {
                $err = mysqli_stmt_error($insert);
                mysqli_stmt_close($insert);
                throw new Exception("Database error: " . $err);
            }

            $newId = mysqli_insert_id($conn);
            mysqli_stmt_close($insert);

            $verifyInsert = mysqli_prepare(
                $conn,
                "SELECT id, is_verified FROM students WHERE id = ? LIMIT 1"
            );

            if (!$verifyInsert) {
                throw new Exception("Database verification error.");
            }

            mysqli_stmt_bind_param($verifyInsert, "i", $newId);
            mysqli_stmt_execute($verifyInsert);
            mysqli_stmt_bind_result($verifyInsert, $savedId, $savedVerified);
            $fetched = mysqli_stmt_fetch($verifyInsert);
            mysqli_stmt_close($verifyInsert);

            if (!$fetched || (int)$savedVerified !== 0) {
                throw new Exception("Could not confirm student record creation.");
            }

            mysqli_commit($conn);

            sendJson(
                true,
                "Registration submitted successfully. A verification email has been sent to your email address. Please check your inbox and verify your email.",
                201
            );
        } catch (Exception $e) {
            mysqli_rollback($conn);
            sendJson(false, $e->getMessage(), 500);
        }
    }

    sendJson(false, "Invalid action.", 400);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | University Management System</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="ums-login-header">
    <a href="index.html" class="ums-login-logo">
        University Management System
    </a>
    <a href="index.html" class="ums-back-home">Home</a>
</header>

<main class="ums-register-main">
    <div class="ums-register-card">

        <h1>Create Your Account</h1>

        <p class="ums-register-subtitle">
            Register to access the University Management System
        </p>

        <p id="registerFeedback" style="display:none; text-align:center; margin-bottom:15px;"></p>

        <form action="" method="POST" id="registerForm">

            <div class="ums-register-group">
                <label for="fullName">Full Name</label>
                <input type="text" id="fullName" name="full_name"
                    placeholder="Enter your full name" required>
            </div>

            <div class="ums-register-group">
                <label for="studentID">Student ID</label>
                <input type="text" id="studentID" name="student_id"
                    placeholder="Enter your student ID" required>
            </div>

            <div class="ums-register-group">
                <label for="registerEmail">Email Address</label>
                <input type="email" id="registerEmail" name="email"
                    placeholder="Enter your email address" required>
            </div>

            <div class="ums-register-group">
                <label for="department">Department</label>
                <select id="department" name="department" required>
                    <option value="">Select Department</option>
                    <option value="CSE">Computer Science & Engineering</option>
                    <option value="EEE">Electrical & Electronic Engineering</option>
                    <option value="BBA">Business Administration</option>
                    <option value="English">English</option>
                    <option value="Law">Law</option>
                </select>
            </div>

            <div class="ums-register-group">
                <label for="registerPassword">Password</label>
                <input type="password" id="registerPassword" name="password"
                    placeholder="Create a password" minlength="6" required>
            </div>

            <div class="ums-register-group">
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirm_password"
                    placeholder="Confirm your password" minlength="6" required>
            </div>

            <div class="ums-terms">
                <label>
                    <input type="checkbox" id="termsCheckbox" required>
                    I agree to the Terms & Conditions
                </label>
            </div>

            <button type="submit" class="ums-register-button" id="registerButton">
                Create Account
            </button>

        </form>

        <p class="ums-register-login">
            Already have an account?
            <a href="login.php">Sign In</a>
        </p>

        <a href="index.html" class="ums-register-home">
            ← Back to Home
        </a>

    </div>
</main>

<footer class="ums-login-footer">
    University Management System | All Rights Reserved
</footer>

<script type="module">
import { auth } from "./firebase-config.js";

import {
    createUserWithEmailAndPassword,
    deleteUser,
    reload,
    sendEmailVerification,
    signInWithEmailAndPassword,
    signOut
} from "https://www.gstatic.com/firebasejs/13.4.0/firebase-auth.js";

const form = document.getElementById("registerForm");
const button = document.getElementById("registerButton");
const feedback = document.getElementById("registerFeedback");

let isSubmitting = false;
let verificationWatcher = null;

function showFeedback(text, isSuccess) {
    feedback.style.display = "block";
    feedback.style.color = isSuccess ? "green" : "red";
    feedback.textContent = text;
}

async function postRegistrationAction(payload) {
    const response = await fetch("register.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(payload)
    });

    const data = await response.json();
    if (!response.ok || !data.success) {
        throw new Error(data.message || "Registration request failed.");
    }
    return data;
}

function startVerificationWatcher(expectedEmail) {
    if (verificationWatcher) {
        clearInterval(verificationWatcher);
    }

    verificationWatcher = setInterval(async function () {
        const currentUser = auth.currentUser;
        if (!currentUser || (currentUser.email || "").toLowerCase() !== expectedEmail) {
            return;
        }

        try {
            await reload(currentUser);
            if (!currentUser.emailVerified) {
                return;
            }

            clearInterval(verificationWatcher);
            verificationWatcher = null;

            const idToken = await currentUser.getIdToken(true);
            const res = await fetch("confirm-verification.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ idToken: idToken })
            });
            const result = await res.json();

            if (res.ok && result.success) {
                await signOut(auth);
                window.location.replace("login.php?verified=1");
            }
        } catch (err) {
            // Keep polling quietly until email is verified
        }
    }, 3000);
}

form.addEventListener("submit", async function (event) {
    event.preventDefault();

    if (isSubmitting) {
        return;
    }

    const full_name = document.getElementById("fullName").value.trim();
    const student_id = document.getElementById("studentID").value.trim();
    const email = document.getElementById("registerEmail").value.trim().toLowerCase();
    const department = document.getElementById("department").value.trim();
    const password = document.getElementById("registerPassword").value;
    const confirm_password = document.getElementById("confirmPassword").value;

    if (!full_name || !student_id || !email || !department || !password || !confirm_password) {
        showFeedback("Please fill in all fields.", false);
        return;
    }

    if (password.length < 6) {
        showFeedback("Password must be at least 6 characters.", false);
        return;
    }

    if (password !== confirm_password) {
        showFeedback("Passwords do not match.", false);
        return;
    }

    isSubmitting = true;
    button.disabled = true;
    button.textContent = "Creating Account...";
    feedback.style.display = "none";

    let userCredential = null;
    let createdNewFirebaseUser = false;

    try {
        await postRegistrationAction({
            action: "check_availability",
            full_name,
            student_id,
            email,
            department,
            password,
            confirm_password
        });

        try {
            userCredential = await createUserWithEmailAndPassword(auth, email, password);
            createdNewFirebaseUser = true;
        } catch (firebaseError) {
            if (firebaseError.code === "auth/email-already-in-use") {
                try {
                    userCredential = await signInWithEmailAndPassword(auth, email, password);
                } catch (signInErr) {
                    throw new Error(
                        "This email already exists in Firebase Authentication with a different password. Please enter the matching password or reset it."
                    );
                }
            } else {
                throw firebaseError;
            }
        }

        await reload(userCredential.user);

        if (!userCredential.user.emailVerified) {
            const continueUrl = new URL("verify-email.php", window.location.href);
            continueUrl.searchParams.set("email", email);

            await sendEmailVerification(userCredential.user, {
                url: continueUrl.href,
                handleCodeInApp: false
            });
        }

        const saveResult = await postRegistrationAction({
            action: "save_student",
            full_name,
            student_id,
            email,
            department,
            password,
            confirm_password
        });

        showFeedback(saveResult.message, true);
        form.reset();
        button.textContent = "Registration Submitted";

        startVerificationWatcher(email);

    } catch (error) {
        if (createdNewFirebaseUser && userCredential && userCredential.user) {
            try {
                await deleteUser(userCredential.user);
            } catch (cleanupErr) {
                // Ignore cleanup failure
            }
        }

        showFeedback(error.message || "Registration failed. Please try again.", false);
        isSubmitting = false;
        button.disabled = false;
        button.textContent = "Create Account";
    }
});
</script>

</body>
</html>