<?php
$email = strtolower(trim($_GET["email"] ?? ""));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email | University Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="ums-login-header">
    <a href="index.html" class="ums-login-logo">
        University Management System
    </a>
    <a href="index.html" class="ums-back-home">Home</a>
</header>

<main class="ums-login-main">
    <div class="ums-login-card">

        <h1>Email Verification</h1>

        <p class="ums-login-subtitle" id="verifyMessage">
            Verifying your email address, please wait...
        </p>

        <p id="verifyStatus" style="text-align:center; margin-top:15px;"></p>

        <button type="button" class="ums-signin-button" id="retryButton"
            style="display:none; margin-top:15px;">
            Check Verification Status
        </button>

        <a href="login.php" id="loginLink"
           class="ums-signin-button"
           style="display:none; text-align:center; text-decoration:none; margin-top:15px;">
            Go to Login
        </a>

        <a href="index.html" class="ums-home-bottom">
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
    applyActionCode,
    onAuthStateChanged,
    reload,
    signOut
} from "https://www.gstatic.com/firebasejs/13.4.0/firebase-auth.js";

const message = document.getElementById("verifyMessage");
const status = document.getElementById("verifyStatus");
const retryButton = document.getElementById("retryButton");
const loginLink = document.getElementById("loginLink");

function waitForAuthState() {
    return new Promise((resolve) => {
        const unsubscribe = onAuthStateChanged(auth, (user) => {
            unsubscribe();
            resolve(user);
        });
    });
}

async function confirmWithServer(payload) {
    const response = await fetch("confirm-verification.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(payload)
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
        throw new Error(result.message || "Could not verify your account in the database.");
    }

    return result;
}

async function runAutomaticVerification() {
    retryButton.style.display = "none";
    loginLink.style.display = "none";
    status.style.color = "black";
    message.textContent = "Verifying your email address, please wait...";
    status.textContent = "Confirming verification with the server...";

    const params = new URLSearchParams(window.location.search);
    const mode = params.get("mode") || "";
    const oobCode = params.get("oobCode") || "";

    try {
        const user = await waitForAuthState();

        if (oobCode && (!mode || mode === "verifyEmail")) {
            if (user) {
                try {
                    await applyActionCode(auth, oobCode);
                } catch (applyErr) {
                    // Code may already be applied; reload user below
                }

                await reload(user);

                if (!user.emailVerified) {
                    throw new Error("Verification link is invalid or expired. Please request a new one.");
                }

                const idToken = await user.getIdToken(true);
                await confirmWithServer({ idToken: idToken });
            } else {
                await confirmWithServer({ oobCode: oobCode });
            }
        } else if (user) {
            await reload(user);

            if (!user.emailVerified) {
                message.textContent = "Email Not Verified Yet";
                status.textContent = "Please click the verification link in your Gmail inbox first, then click the button below.";
                status.style.color = "#b45309";
                retryButton.style.display = "block";
                return;
            }

            const idToken = await user.getIdToken(true);
            await confirmWithServer({ idToken: idToken });
        } else {
            message.textContent = "Session Not Found in This Browser";
            status.textContent = "Please click the verification link using the same browser you used to register, or sign in after verifying.";
            status.style.color = "red";
            loginLink.style.display = "block";
            return;
        }

        if (auth.currentUser) {
            await signOut(auth);
        }

        message.textContent = "Email Verified Successfully!";
        status.textContent = "Redirecting to login page...";
        status.style.color = "green";

        window.location.replace("login.php?verified=1");

    } catch (error) {
        message.textContent = "Verification Failed";
        status.textContent = error.message || "Unable to complete verification.";
        status.style.color = "red";
        retryButton.style.display = "block";
        loginLink.style.display = "block";
    }
}

retryButton.addEventListener("click", runAutomaticVerification);
runAutomaticVerification();
</script>

</body>
</html>