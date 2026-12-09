<?php

// Database server name
$host = "localhost";

// Database username
$username = "root";

// Database password (XAMPP default is empty)
$password = "";

// Database name
$database = "university_management_system";

// Connect PHP with MySQL database
$conn = @mysqli_connect($host, $username, $password, $database);

// Check database connection
if (!$conn) {
    if (defined("UMS_JSON_API") && UMS_JSON_API === true) {
        http_response_code(500);
        header("Content-Type: application/json; charset=UTF-8");
        echo json_encode([
            "success" => false,
            "message" => "Database Connection Failed: " . mysqli_connect_error()
        ]);
        exit();
    }

    die("Database Connection Failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");