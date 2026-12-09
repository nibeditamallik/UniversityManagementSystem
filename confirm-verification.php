<?php

define("UMS_JSON_API", true);
require_once "db.php";

header("Content-Type: application/json; charset=UTF-8");

function sendResponse($success, $message, $status = 200, $extra = []) {
    http_response_code($status);

    echo json_encode(array_merge([
        "success" => $success,
        "message" => $message
    ], $extra));

    exit();
}

function base64UrlDecode($value) {
    $value = strtr($value, "-_", "+/");
    $value .= str_repeat("=", (4 - strlen($value) % 4) % 4);
    return base64_decode($value, true);
}

function getFirebaseConfigValues() {
    $projectId = "university-management-sy-155fa";
    $apiKey = "";

    $configPath = __DIR__ . "/firebase-config.js";
    if (is_readable($configPath)) {
        $configContent = file_get_contents($configPath);
        if ($configContent !== false) {
            if (preg_match('/projectId\s*:\s*["\']([^"\']+)["\']/', $configContent, $m)) {
                $projectId = $m[1];
            }
            if (preg_match('/apiKey\s*:\s*["\']([^"\']+)["\']/', $configContent, $m)) {
                $apiKey = $m[1];
            }
        }
    }

    return [$projectId, $apiKey];
}

function httpRequest($url, $method = "GET", $body = null, $headers = []) {
    if (function_exists("curl_init")) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 15);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);

        if ($method === "POST") {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body ?? "");
        }

        if (!empty($headers)) {
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        }

        $responseBody = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($responseBody === false) {
            return [false, 0, $curlError];
        }

        return [$responseBody, $httpCode, ""];
    }

    $options = [
        "http" => [
            "method" => $method,
            "timeout" => 15,
            "ignore_errors" => true
        ]
    ];

    if (!empty($headers)) {
        $options["http"]["header"] = implode("\r\n", $headers);
    }

    if ($method === "POST" && $body !== null) {
        $options["http"]["content"] = $body;
    }

    $context = stream_context_create($options);
    $responseBody = @file_get_contents($url, false, $context);

    if ($responseBody === false) {
        return [false, 0, "HTTP request failed (cURL unavailable and file_get_contents failed)."];
    }

    $httpCode = 200;
    if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
        $httpCode = (int)$m[1];
    }

    return [$responseBody, $httpCode, ""];
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendResponse(false, "Invalid request method.", 405);
}

$data = json_decode(file_get_contents("php://input"), true);
$idToken = trim($data["idToken"] ?? "");
$oobCode = trim($data["oobCode"] ?? "");

if ($idToken === "" && $oobCode === "") {
    sendResponse(false, "Firebase verification token or action code is missing.", 400);
}

list($projectId, $apiKey) = getFirebaseConfigValues();
$verifiedEmail = "";

if ($idToken !== "") {
    $parts = explode(".", $idToken);
    if (count($parts) !== 3) {
        sendResponse(false, "Invalid Firebase token.", 401);
    }

    $header = json_decode(base64UrlDecode($parts[0]), true);
    $payload = json_decode(base64UrlDecode($parts[1]), true);
    $signature = base64UrlDecode($parts[2]);

    if (!$header || !$payload || $signature === false) {
        sendResponse(false, "Invalid token data.", 401);
    }

    $now = time();
    $leeway = 300;

    if (
        ($header["alg"] ?? "") !== "RS256" ||
        empty($header["kid"]) ||
        ($payload["aud"] ?? "") !== $projectId ||
        ($payload["iss"] ?? "") !== "https://securetoken.google.com/" . $projectId ||
        empty($payload["sub"]) ||
        empty($payload["email"]) ||
        ($payload["email_verified"] ?? false) !== true ||
        ($payload["exp"] ?? 0) <= ($now - $leeway) ||
        ($payload["iat"] ?? 0) > ($now + $leeway) ||
        ($payload["auth_time"] ?? 0) > ($now + $leeway)
    ) {
        sendResponse(false, "Firebase email verification is not confirmed.", 401);
    }

    $certUrl = "https://www.googleapis.com/robot/v1/metadata/x509/securetoken@system.gserviceaccount.com";
    list($certContent, $certHttpCode, $certErr) = httpRequest($certUrl, "GET");

    if ($certContent === false || $certHttpCode !== 200) {
        sendResponse(
            false,
            "Could not connect to Firebase certificate service. " . $certErr,
            503
        );
    }

    $certificates = json_decode($certContent, true);
    $kid = $header["kid"];

    if (!is_array($certificates) || !isset($certificates[$kid])) {
        sendResponse(false, "Firebase signing key not found.", 401);
    }

    $certificate = openssl_x509_read($certificates[$kid]);
    if (!$certificate) {
        sendResponse(false, "Invalid Firebase certificate.", 401);
    }

    $publicKey = openssl_pkey_get_public($certificate);
    if (!$publicKey) {
        sendResponse(false, "Could not read Firebase public key.", 401);
    }

    $verified = openssl_verify(
        $parts[0] . "." . $parts[1],
        $signature,
        $publicKey,
        OPENSSL_ALGO_SHA256
    );

    if ($verified !== 1) {
        sendResponse(false, "Firebase token signature verification failed.", 401);
    }

    $verifiedEmail = strtolower(trim($payload["email"]));
} else {
    if ($apiKey === "") {
        sendResponse(false, "Firebase API key is not configured.", 500);
    }

    $endpoint = "https://identitytoolkit.googleapis.com/v1/accounts:update?key=" . urlencode($apiKey);
    list($respBody, $respCode, $respErr) = httpRequest(
        $endpoint,
        "POST",
        json_encode(["oobCode" => $oobCode]),
        ["Content-Type: application/json"]
    );

    if ($respBody === false) {
        sendResponse(false, "Could not reach Firebase verification service. " . $respErr, 503);
    }

    $respData = json_decode($respBody, true);
    if ($respCode !== 200 || !is_array($respData) || ($respData["emailVerified"] ?? false) !== true || empty($respData["email"])) {
        $fbErrMsg = $respData["error"]["message"] ?? "Invalid or expired verification link.";
        sendResponse(false, "Firebase verification failed: " . $fbErrMsg, 401);
    }

    $verifiedEmail = strtolower(trim($respData["email"]));
}

$find = mysqli_prepare(
    $conn,
    "SELECT id, email, is_verified
     FROM students
     WHERE LOWER(TRIM(email)) = ?
     LIMIT 1"
);

if (!$find) {
    sendResponse(false, "Database lookup failed: " . mysqli_error($conn), 500);
}

mysqli_stmt_bind_param($find, "s", $verifiedEmail);
mysqli_stmt_execute($find);
mysqli_stmt_bind_result($find, $studentRowId, $studentEmail, $currentVerified);
$found = mysqli_stmt_fetch($find);
mysqli_stmt_close($find);

if (!$found) {
    sendResponse(false, "No student record found for verified email: " . $verifiedEmail, 404);
}

$affectedRows = 0;
if ((int)$currentVerified !== 1) {
    $update = mysqli_prepare(
        $conn,
        "UPDATE students SET is_verified = 1 WHERE id = ? LIMIT 1"
    );

    if (!$update) {
        sendResponse(false, "Database update query failed: " . mysqli_error($conn), 500);
    }

    mysqli_stmt_bind_param($update, "i", $studentRowId);

    if (!mysqli_stmt_execute($update)) {
        $error = mysqli_stmt_error($update);
        mysqli_stmt_close($update);
        sendResponse(false, "Database update failed: " . $error, 500);
    }

    $affectedRows = mysqli_stmt_affected_rows($update);
    mysqli_stmt_close($update);
}

$check = mysqli_prepare(
    $conn,
    "SELECT id, email, is_verified
     FROM students
     WHERE id = ?
     LIMIT 1"
);

if (!$check) {
    sendResponse(false, "Database confirmation query failed.", 500);
}

mysqli_stmt_bind_param($check, "i", $studentRowId);
mysqli_stmt_execute($check);
mysqli_stmt_bind_result($check, $confirmedId, $confirmedEmail, $confirmedVerified);
$confirmedFound = mysqli_stmt_fetch($check);
mysqli_stmt_close($check);

if (!$confirmedFound || (int)$confirmedVerified !== 1) {
    sendResponse(false, "Database still shows is_verified = 0.", 500, [
        "student_id" => $studentRowId,
        "email" => $studentEmail,
        "is_verified" => (int)$confirmedVerified,
        "database" => "university_management_system"
    ]);
}

sendResponse(true, "Email verified and registration completed!", 200, [
    "student_id" => $confirmedId,
    "email" => $confirmedEmail,
    "is_verified" => (int)$confirmedVerified,
    "database" => "university_management_system",
    "affected_rows" => $affectedRows
]);