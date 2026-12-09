<?php
session_start();
require_once "db.php";

$error = "";

if (isset($_SESSION["admin_id"])) {
    header("Location: admin_dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT id, full_name, email, password FROM admins WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($admin = $result->fetch_assoc()) {

        if (password_verify($password, $admin["password"])) {

            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_name"] = $admin["full_name"];

            header("Location: admin_dashboard.php");
            exit();

        } else {
            $error = "Incorrect email or password!";
        }

    } else {
        $error = "Incorrect email or password!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | University Management System</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1f4fa;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 35px rgba(20, 40, 80, 0.10);
        }

        .logo {
            width: 55px;
            height: 55px;
            background: #245fbd;
            color: white;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            font-weight: bold;
            margin: 0 auto 20px;
        }

        h2 {
            text-align: center;
            color: #17243b;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #8491a5;
            font-size: 13px;
            margin-bottom: 30px;
        }

        label {
            display: block;
            color: #34425b;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #dce2ec;
            border-radius: 8px;
            margin-bottom: 20px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #2865c5;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #245fbd;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
        }

        button:hover {
            background: #194d9e;
        }

        .error {
            color: #c62828;
            background: #fff0f0;
            padding: 10px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 18px;
            text-align: center;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #245fbd;
            font-size: 13px;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="logo">U</div>

        <h2>Admin Login</h2>

        <p class="subtitle">
            University Management System
        </p>

        <?php if (!empty($error)): ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">

            <label for="email">Admin Email</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter admin email"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter password"
                required
            >

            <button type="submit">Login to Dashboard</button>

        </form>

        <a href="login.php" class="back-link">
            Back to Student Login
        </a>

    </div>

</body>
</html>