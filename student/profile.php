<?php
require_once "../config/security.php";
require_student();
require_once "../config/db.php";

$studentId = (int) $_SESSION["student_id"];
$colleges  = get_colleges();

$message     = "";
$messageType = "";

$stmt = $conn->prepare(
    "SELECT id, name, email, roll_no, semester, college_name
     FROM students
     WHERE id = ?
     LIMIT 1"
);
$stmt->bind_param("i", $studentId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    session_destroy();
    header("Location: login.php");
    exit;
}

$student = $result->fetch_assoc();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name        = trim($_POST["name"] ?? "");
    $email       = trim($_POST["email"] ?? "");
    $collegeName = trim($_POST["college_name"] ?? "");

    if (!verify_csrf()) {
        $message = "Invalid security token. Please refresh and try again.";
        $messageType = "error";
    } elseif ($name === "" || $email === "" || $collegeName === "") {
        $message = "Name, email, and college name are required.";
        $messageType = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $messageType = "error";
    } elseif (!in_array($collegeName, $colleges, true)) {
        $message = "Please select a valid college.";
        $messageType = "error";
    } else {
        $check = $conn->prepare("SELECT id FROM students WHERE email = ? AND id != ? LIMIT 1");
        $check->bind_param("si", $email, $studentId);
        $check->execute();
        $emailResult = $check->get_result();

        if ($emailResult->num_rows > 0) {
            $message = "This email address is already registered.";
            $messageType = "error";
        } else {
            $update = $conn->prepare("UPDATE students SET name = ?, email = ?, college_name = ? WHERE id = ?");
            $update->bind_param("sssi", $name, $email, $collegeName, $studentId);

            if ($update->execute()) {
                $_SESSION["student_name"]    = $name;
                $_SESSION["student_email"]   = $email;
                $_SESSION["student_college"] = $collegeName;

                $student["name"]         = $name;
                $student["email"]        = $email;
                $student["college_name"] = $collegeName;

                $message = "Profile updated successfully.";
                $messageType = "success";
            } else {
                $message = "Unable to update your profile.";
                $messageType = "error";
            }
            $update->close();
        }
        $check->close();
    }
}

$studentName     = $student["name"];
$studentEmail    = $student["email"];
$studentRoll     = $student["roll_no"];
$studentSemester = $student["semester"];
$studentCollege  = $student["college_name"] ?? "";
$avatarLetter    = strtoupper(substr(trim($studentName), 0, 1)) ?: "S";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Student Feedback System</title>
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
                <span>ACCOUNT</span>
                <h1>My Profile</h1>
            </div>
            <div class="topbar-actions">
                <a href="profile.php" class="profile-mini">
                    <div class="profile-avatar"><?= e($avatarLetter) ?></div>
                    <div class="profile-info">
                        <strong><?= e($studentName) ?></strong>
                        <span><?= e($studentSemester) ?></span>
                    </div>
                    <span class="profile-arrow">▾</span>
                </a>
            </div>
        </header>

        <div class="page-container">

            <div class="page-header">
                <div>
                    <span class="page-eyebrow">ACCOUNT</span>
                    <h1>My Profile</h1>
                    <p>Manage your personal student information.</p>
                </div>
            </div>

            <?php if ($message !== ""): ?>
                <div class="profile-alert <?= e($messageType) ?>">
                    <span><?= $messageType === "success" ? "✓" : "!" ?></span>
                    <?= e($message) ?>
                </div>
            <?php endif; ?>

            <div class="profile-grid">

                <section class="profile-card">
                    <div class="profile-card-header">
                        <div class="large-avatar"><?= e($avatarLetter) ?></div>
                        <div>
                            <h2><?= e($studentName) ?></h2>
                            <p><?= e($studentEmail) ?></p>
                        </div>
                    </div>

                    <div class="profile-info-list">
                        <div class="profile-info-row">
                            <div class="profile-info-icon">🎓</div>
                            <div>
                                <span>Student ID</span>
                                <strong>#<?= (int) $student["id"] ?></strong>
                            </div>
                        </div>

                        <div class="profile-info-row">
                            <div class="profile-info-icon">🪪</div>
                            <div>
                                <span>Roll Number</span>
                                <strong><?= e($studentRoll) ?></strong>
                            </div>
                        </div>

                        <div class="profile-info-row">
                            <div class="profile-info-icon">📚</div>
                            <div>
                                <span>Semester</span>
                                <strong><?= e($studentSemester) ?></strong>
                            </div>
                        </div>

                        <div class="profile-info-row">
                            <div class="profile-info-icon">🏛️</div>
                            <div>
                                <span>College Name</span>
                                <strong><?= e($studentCollege ?: "Not specified") ?></strong>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="edit-profile-card">
                    <div class="edit-card-header">
                        <div>
                            <h2>Personal Information</h2>
                            <p>Update your name, email address, and college.</p>
                        </div>
                        <span class="edit-icon">✏️</span>
                    </div>

                    <form method="POST">
                        <?= csrf_field() ?>

                        <div class="profile-form-group">
                            <label for="name">Full Name</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                value="<?= e($studentName) ?>"
                                placeholder="Enter your full name"
                                required
                            >
                        </div>

                        <div class="profile-form-group">
                            <label for="email">Email Address</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="<?= e($studentEmail) ?>"
                                placeholder="Enter your email"
                                required
                            >
                        </div>

                        <div class="profile-form-group">
                            <label for="college_name">College Name</label>
                            <select id="college_name" name="college_name" required>
                                <option value="">Select college</option>
                                <?php foreach ($colleges as $col): ?>
                                    <option value="<?= e($col) ?>" <?= $studentCollege === $col ? "selected" : "" ?>>
                                        <?= e($col) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="profile-form-group">
                            <label>Roll Number</label>
                            <input type="text" value="<?= e($studentRoll) ?>" readonly class="readonly-input">
                            <small>Roll number cannot be changed.</small>
                        </div>

                        <div class="profile-form-group">
                            <label>Semester</label>
                            <input type="text" value="<?= e($studentSemester) ?>" readonly class="readonly-input">
                            <small>Semester is managed by the administrator.</small>
                        </div>

                        <button type="submit" class="profile-save-button">
                            <span>✓</span> Save Changes
                        </button>
                    </form>
                </section>

            </div>

            <div class="profile-security-note">
                <div class="security-icon">🔒</div>
                <div>
                    <strong>Your information is secure</strong>
                    <p>Your profile information is stored securely and is only accessible through your account.</p>
                </div>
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
