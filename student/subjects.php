<?php
require_once "../config/security.php";
require_student();
require_once "../config/db.php";

$studentId       = (int) $_SESSION["student_id"];
$studentName     = $_SESSION["student_name"] ?? "";
$studentSemester = $_SESSION["student_semester"] ?? "";
$avatarLetter    = strtoupper(substr(trim($studentName), 0, 1)) ?: "S";

$subjects = [];
$stmt = $conn->prepare(
    "SELECT id, subject_name, semester, category
     FROM subjects
     WHERE semester = ?
     ORDER BY subject_name ASC"
);
if ($stmt) {
    $stmt->bind_param("s", $studentSemester);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $subjects[] = $row;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subjects / Courses | Student Feedback System</title>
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
                <span>ACADEMIC</span>
                <h1>Subjects / Courses</h1>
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
                    <span class="page-eyebrow">ACADEMIC</span>
                    <h1>My Subjects &amp; Courses</h1>
                    <p>View the subjects / courses available for <?= e($studentSemester) ?>.</p>
                </div>
                <div class="header-semester"><?= e($studentSemester) ?></div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📚</div>
                    <div class="stat-content">
                        <span>TOTAL SUBJECTS / COURSES</span>
                        <strong><?= count($subjects) ?></strong>
                        <small>Available for your semester</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">🎓</div>
                    <div class="stat-content">
                        <span>SEMESTER</span>
                        <strong style="font-size:22px;"><?= e($studentSemester) ?></strong>
                        <small>Current academic semester</small>
                    </div>
                </div>
            </div>

            <section class="content-card">
                <div class="content-card-header">
                    <div>
                        <h2>Available Subjects / Courses</h2>
                        <p>Select any subject or course to submit feedback.</p>
                    </div>
                    <span class="response-badge"><?= count($subjects) ?> Subjects / Courses</span>
                </div>

                <div class="subjects-grid">
                    <?php if (count($subjects) > 0): ?>
                        <?php foreach ($subjects as $subject): ?>
                            <div class="subject-card">
                                <div class="subject-card-top">
                                    <div class="subject-icon">📚</div>
                                    <span class="subject-number">#<?= (int) $subject["id"] ?></span>
                                </div>

                                <h3><?= e($subject["subject_name"]) ?></h3>

                                <div class="subject-meta">
                                    <span>🎓 <?= e($subject["semester"]) ?></span>
                                    <?php if (!empty($subject["category"])): ?>
                                        <span>📂 <?= e($subject["category"]) ?></span>
                                    <?php endif; ?>
                                </div>

                                <a href="give_feedback.php?subject_id=<?= (int) $subject["id"] ?>" class="subject-feedback-button">
                                    <span>✦</span> Give Feedback <span>→</span>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon">📚</div>
                            <h3>No Subjects / Courses Found</h3>
                            <p>No subjects or courses are currently available for your semester.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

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
