<?php
require_once "../config/security.php";
start_secure_session();

if (isset($_SESSION["admin_id"])) {
    header("Location: dashboard.php");
    exit;
}

require_once "../config/db.php";

$errorMessage = "";
$username     = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!verify_csrf()) {
        $errorMessage = "Invalid security token. Please refresh and try again.";
    } elseif ($username === "" || $password === "") {
        $errorMessage = "Please enter username and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = ? LIMIT 1");

        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $admin = $result->fetch_assoc();

                if (password_verify($password, $admin["password"])) {
                    session_regenerate_id(true);
                    $_SESSION["admin_id"]       = (int) $admin["id"];
                    $_SESSION["admin_username"] = $admin["username"];

                    header("Location: dashboard.php");
                    exit;
                } else {
                    $errorMessage = "Invalid username or password.";
                }
            } else {
                $errorMessage = "Invalid username or password.";
            }

            $stmt->close();
        } else {
            $errorMessage = "Database connection error.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Student Feedback System</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=20261128">
</head>
<body class="login-body">

<div class="login-wrapper">
    <div class="login-card">

        <div class="brand">
            <div class="brand-icon">A</div>
            <h1>Admin Login</h1>
            <p>Student Feedback Management System</p>
        </div>

        <?php if ($errorMessage !== ""): ?>
            <div class="error"><?= e($errorMessage) ?></div>
        <?php endif; ?>

        <form method="POST" autocomplete="off">
            <?= csrf_field() ?>

            <div class="field">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="<?= e($username) ?>"
                    placeholder="Enter admin username"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter admin password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="login-button">
                Login to Admin Panel
            </button>
        </form>

        <div class="security-note">🔒 Secure administrator access</div>

        <a href="../index.php" class="back-link">← Back to Home Page</a>
    </div>
</div>

</body>
</html>
