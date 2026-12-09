<?php
require_once "../config/security.php";
require_student();
require_once "../config/db.php";

$student_id       = (int) $_SESSION["student_id"];
$student_name     = $_SESSION["student_name"] ?? "Student";
$student_email    = $_SESSION["student_email"] ?? "";
$student_roll     = $_SESSION["student_roll_no"] ?? "";
$student_semester = $_SESSION["student_semester"] ?? "";
$student_college  = $_SESSION["student_college"] ?? "";
$avatarLetter     = strtoupper(substr(trim($student_name), 0, 1)) ?: "S";

$message      = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["change_password"])) {
    $current_password = $_POST["current_password"] ?? "";
    $new_password     = $_POST["new_password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (!verify_csrf()) {
        $message = "Invalid security token. Please refresh and try again.";
        $message_type = "error";
    } elseif ($current_password === "" || $new_password === "" || $confirm_password === "") {
        $message = "Please fill all password fields.";
        $message_type = "error";
    } elseif ($new_password !== $confirm_password) {
        $message = "New password and confirm password do not match.";
        $message_type = "error";
    } elseif (strlen($new_password) < 6) {
        $message = "New password must contain at least 6 characters.";
        $message_type = "error";
    } else {
        $stmt = $conn->prepare("SELECT password FROM students WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $student = $result->fetch_assoc();

            if (password_verify($current_password, $student["password"])) {
                $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                $update   = $conn->prepare("UPDATE students SET password = ? WHERE id = ?");
                $update->bind_param("si", $new_hash, $student_id);

                if ($update->execute()) {
                    $message = "Password changed successfully.";
                    $message_type = "success";
                } else {
                    $message = "Unable to update password.";
                    $message_type = "error";
                }
                $update->close();
            } else {
                $message = "Current password is incorrect.";
                $message_type = "error";
            }
        } else {
            $message = "Student account not found.";
            $message_type = "error";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings | Student Feedback System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/student-dashboard.css?v=20261128">
</head>
<body>
<div class="dashboard-layout">

    <?php include "includes/sidebar.php"; ?>

    <main class="main-content">

        <header class="topbar">
            <button type="button" class="mobile-menu" id="openSidebar" aria-label="Open menu">☰</button>
            <div class="page-title">
                <span>ACCOUNT SETTINGS</span>
                <h1>Settings</h1>
            </div>
            <div class="topbar-actions">
                <a href="profile.php" class="profile-mini">
                    <div class="profile-avatar"><?= e($avatarLetter) ?></div>
                    <div class="profile-info">
                        <strong><?= e($student_name) ?></strong>
                        <span><?= e($student_semester) ?></span>
                    </div>
                    <span class="profile-arrow">▾</span>
                </a>
            </div>
        </header>

        <div class="page-container">

            <div class="page-header">
                <div>
                    <span class="page-eyebrow">ACCOUNT SETTINGS</span>
                    <h1>Settings</h1>
                    <p>Manage your account, security, and preferences.</p>
                </div>
            </div>

            <?php if ($message !== ""): ?>
                <div class="profile-alert <?= e($message_type) ?>">
                    <span><?= $message_type === "success" ? "✓" : "!" ?></span>
                    <?= e($message) ?>
                </div>
            <?php endif; ?>

            <div class="settings-grid">

                <section class="content-card">
                    <div class="content-card-header">
                        <div>
                            <h2>👤 Account Information</h2>
                            <p>Your current student account details</p>
                        </div>
                        <a href="profile.php" class="card-link">Edit Profile →</a>
                    </div>

                    <div class="account-grid">
                        <div class="info-box">
                            <span class="info-label">Student Name</span>
                            <div class="info-value"><?= e($student_name) ?></div>
                        </div>
                        <div class="info-box">
                            <span class="info-label">Email Address</span>
                            <div class="info-value"><?= e($student_email) ?></div>
                        </div>
                        <div class="info-box">
                            <span class="info-label">Roll Number</span>
                            <div class="info-value"><?= e($student_roll) ?></div>
                        </div>
                        <div class="info-box">
                            <span class="info-label">Semester</span>
                            <div class="info-value"><?= e($student_semester) ?></div>
                        </div>
                        <div class="info-box" style="grid-column: 1 / -1;">
                            <span class="info-label">College Name</span>
                            <div class="info-value"><?= e($student_college ?: "Not specified") ?></div>
                        </div>
                    </div>
                </section>

                <section class="content-card">
                    <div class="content-card-header">
                        <div>
                            <h2>🔒 Change Password</h2>
                            <p>Keep your student account secure</p>
                        </div>
                    </div>

                    <form method="POST" autocomplete="off" class="settings-form">
                        <?= csrf_field() ?>

                        <div class="profile-form-group">
                            <label for="current_password">Current Password</label>
                            <input
                                type="password"
                                id="current_password"
                                name="current_password"
                                placeholder="Enter current password"
                                required
                            >
                        </div>

                        <div class="profile-form-group">
                            <label for="new_password">New Password</label>
                            <input
                                type="password"
                                id="new_password"
                                name="new_password"
                                placeholder="Enter new password"
                                minlength="6"
                                required
                            >
                            <small>Password must contain at least 6 characters.</small>
                        </div>

                        <div class="profile-form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                placeholder="Confirm new password"
                                minlength="6"
                                required
                            >
                        </div>

                        <button type="submit" name="change_password" class="profile-save-button">
                            🔒 Change Password
                        </button>
                    </form>
                </section>

            </div>

            <footer class="dashboard-footer">
                <span>© 2026 Student Feedback System</span>
                <span>Student Portal</span>
            </footer>
        </div>
    </main>
</div>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
<script src="../assets/js/feedback.js"></script>
</body>
</html>
