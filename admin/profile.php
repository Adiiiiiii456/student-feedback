<?php
require_once "../config/security.php";
require_admin();
require_once "../config/db.php";

$adminId = (int) $_SESSION["admin_id"];
$message = "";
$error   = "";

$stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE id = ? LIMIT 1");
if (!$stmt) {
    die("Database error.");
}
$stmt->bind_param("i", $adminId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$admin = $result->fetch_assoc();
$stmt->close();

$currentUsername = $admin["username"];

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_username"])) {
    $newUsername     = trim($_POST["username"] ?? "");
    $currentPassword = $_POST["current_password_username"] ?? "";

    if (!verify_csrf()) {
        $error = "Invalid security token. Please refresh and try again.";
    } elseif ($newUsername === "" || $currentPassword === "") {
        $error = "Please fill all username fields.";
    } elseif (strlen($newUsername) < 3) {
        $error = "Username must contain at least 3 characters.";
    } elseif (!password_verify($currentPassword, $admin["password"])) {
        $error = "Current password is incorrect.";
    } else {
        $check = $conn->prepare("SELECT id FROM admins WHERE username = ? AND id != ? LIMIT 1");
        $check->bind_param("si", $newUsername, $adminId);
        $check->execute();
        $checkResult = $check->get_result();

        if ($checkResult->num_rows > 0) {
            $error = "This username is already in use.";
        } else {
            $update = $conn->prepare("UPDATE admins SET username = ? WHERE id = ?");
            $update->bind_param("si", $newUsername, $adminId);

            if ($update->execute()) {
                $_SESSION["admin_username"] = $newUsername;
                $currentUsername   = $newUsername;
                $admin["username"] = $newUsername;
                $message           = "Username updated successfully.";
            } else {
                $error = "Unable to update username.";
            }
            $update->close();
        }
        $check->close();
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["change_password"])) {
    $currentPassword = $_POST["current_password"] ?? "";
    $newPassword     = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (!verify_csrf()) {
        $error = "Invalid security token. Please refresh and try again.";
    } elseif ($currentPassword === "" || $newPassword === "" || $confirmPassword === "") {
        $error = "Please fill all password fields.";
    } elseif (!password_verify($currentPassword, $admin["password"])) {
        $error = "Current password is incorrect.";
    } elseif (strlen($newPassword) < 6) {
        $error = "New password must contain at least 6 characters.";
    } elseif ($newPassword !== $confirmPassword) {
        $error = "New password and confirm password do not match.";
    } elseif ($currentPassword === $newPassword) {
        $error = "New password must be different from current password.";
    } else {
        $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $updatePassword  = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
        $updatePassword->bind_param("si", $newPasswordHash, $adminId);

        if ($updatePassword->execute()) {
            $admin["password"] = $newPasswordHash;
            $message = "Password changed successfully.";
        } else {
            $error = "Unable to change password.";
        }
        $updatePassword->close();
    }
}

$initial = strtoupper(substr($currentUsername, 0, 1)) ?: "A";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile | Student Feedback System</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=20261128">
</head>
<body>
<div class="app-layout">

    <?php include "includes/sidebar.php"; ?>

    <main class="admin-main">
        <div class="container profile-page">

            <div class="mobile-admin-bar">
                <button type="button" class="mobile-admin-btn" id="openAdminSidebar" aria-label="Open menu">☰</button>
                <strong>Admin Profile</strong>
            </div>

            <div class="header">
                <div class="header-content">
                    <div class="header-text">
                        <h1>Admin Profile</h1>
                        <p>Manage your administrator account and security settings.</p>
                    </div>
                </div>
            </div>

            <?php if ($message !== ""): ?>
                <div class="message success">✅ <?= e($message) ?></div>
            <?php endif; ?>

            <?php if ($error !== ""): ?>
                <div class="message error">⚠️ <?= e($error) ?></div>
            <?php endif; ?>

            <div class="account-summary">
                <div class="account-avatar"><?= e($initial) ?></div>
                <div>
                    <h2>Administrator Account</h2>
                    <p>Username: <strong><?= e($currentUsername) ?></strong></p>
                    <span class="account-badge">🔐 Secure Admin Access</span>
                </div>
            </div>

            <div class="profile-grid">
                <div class="card">
                    <h2>👤 Account Information</h2>
                    <p class="profile-box-description">Your administrator account details.</p>

                    <div class="detail-row">
                        <span class="detail-label">Admin ID</span>
                        <span class="detail-value">#<?= (int) $admin["id"] ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Username</span>
                        <span class="detail-value"><?= e($currentUsername) ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Account Type</span>
                        <span class="detail-value">Administrator</span>
                    </div>

                    <form method="POST" class="profile-form">
                        <?= csrf_field() ?>

                        <div class="field">
                            <label for="username">New Username</label>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                value="<?= e($currentUsername) ?>"
                                placeholder="Enter new username"
                                required
                            >
                        </div>

                        <div class="field">
                            <label for="current_password_username">Current Password</label>
                            <input
                                type="password"
                                id="current_password_username"
                                name="current_password_username"
                                placeholder="Enter current password"
                                required
                            >
                        </div>

                        <button type="submit" name="update_username" class="btn btn-primary" style="width:100%;">
                            💾 Update Username
                        </button>
                    </form>
                </div>

                <div class="card">
                    <h2>🔐 Change Password</h2>
                    <p class="profile-box-description">Keep your administrator account secure.</p>

                    <form method="POST" class="profile-form">
                        <?= csrf_field() ?>

                        <div class="field">
                            <label for="current_password">Current Password</label>
                            <input
                                type="password"
                                id="current_password"
                                name="current_password"
                                placeholder="Enter current password"
                                required
                            >
                        </div>

                        <div class="field">
                            <label for="new_password">New Password</label>
                            <input
                                type="password"
                                id="new_password"
                                name="new_password"
                                placeholder="Minimum 6 characters"
                                minlength="6"
                                required
                            >
                        </div>

                        <div class="field">
                            <label for="confirm_password">Confirm New Password</label>
                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                placeholder="Re-enter new password"
                                minlength="6"
                                required
                            >
                        </div>

                        <button type="submit" name="change_password" class="btn btn-primary" style="width:100%;">
                            🔒 Change Password
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </main>
</div>
</body>
</html>
