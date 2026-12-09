<?php
require_once "../config/security.php";
require_student();
require_once "../config/db.php";

$studentId       = (int) $_SESSION["student_id"];
$studentName     = $_SESSION["student_name"] ?? "Student";
$studentEmail    = $_SESSION["student_email"] ?? "";
$studentRoll     = $_SESSION["student_roll_no"] ?? "";
$studentSemester = $_SESSION["student_semester"] ?? "";
$studentCollege  = $_SESSION["student_college"] ?? "";

$firstName = explode(" ", trim($studentName))[0] ?: "Student";
$avatarLetter = strtoupper(substr(trim($studentName), 0, 1)) ?: "S";

/* =========================================================
   LIVE STATISTICS (NO RATINGS)
========================================================= */

$totalFeedback = 0;
$lastActivity  = null;

$statsStmt = $conn->prepare(
    "SELECT COUNT(*) AS total_feedback, MAX(created_at) AS last_activity
     FROM feedback
     WHERE student_id = ?"
);
if ($statsStmt) {
    $statsStmt->bind_param("i", $studentId);
    $statsStmt->execute();
    $statsResult = $statsStmt->get_result();
    if ($statsResult && $row = $statsResult->fetch_assoc()) {
        $totalFeedback = (int) $row["total_feedback"];
        $lastActivity  = $row["last_activity"];
    }
    $statsStmt->close();
}

$totalSubjects = 0;
$subStmt = $conn->prepare("SELECT COUNT(*) AS total_subjects FROM subjects WHERE semester = ?");
if ($subStmt) {
    $subStmt->bind_param("s", $studentSemester);
    $subStmt->execute();
    $subRes = $subStmt->get_result();
    if ($subRes && $row = $subRes->fetch_assoc()) {
        $totalSubjects = (int) $row["total_subjects"];
    }
    $subStmt->close();
}

/* =========================================================
   RECENT FEEDBACK
========================================================= */

$recentFeedback = [];
$feedbackStmt = $conn->prepare(
    "SELECT f.id, f.subject_id, s.subject_name, s.category, f.feedback_text, f.created_at
     FROM feedback f
     LEFT JOIN subjects s ON f.subject_id = s.id
     WHERE f.student_id = ?
     ORDER BY f.created_at DESC
     LIMIT 5"
);
if ($feedbackStmt) {
    $feedbackStmt->bind_param("i", $studentId);
    $feedbackStmt->execute();
    $feedbackResult = $feedbackStmt->get_result();
    while ($row = $feedbackResult->fetch_assoc()) {
        $recentFeedback[] = $row;
    }
    $feedbackStmt->close();
}

$lastActivityText = !empty($lastActivity) ? date("d M Y", strtotime($lastActivity)) : "No activity yet";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | Student Feedback System</title>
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
                <span>STUDENT PORTAL</span>
                <h1>Dashboard</h1>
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

        <div class="content">

            <section class="welcome-banner">
                <div class="welcome-content">
                    <div class="welcome-icon">👋</div>
                    <div>
                        <h1>Welcome back, <?= e($firstName) ?>!</h1>
                        <p>Manage your subject / course feedback and track your submissions from your student dashboard.</p>
                    </div>
                </div>
                <a href="give_feedback.php" class="welcome-button">
                    Give New Feedback <span>→</span>
                </a>
            </section>

            <section class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">📝</div>
                    <div class="stat-content">
                        <span>Total Feedback</span>
                        <strong><?= $totalFeedback ?></strong>
                        <small>Feedback submitted</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon purple">📚</div>
                    <div class="stat-content">
                        <span>Subjects / Courses</span>
                        <strong><?= $totalSubjects ?></strong>
                        <small>Available in <?= e($studentSemester) ?></small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">🕒</div>
                    <div class="stat-content">
                        <span>Last Activity</span>
                        <strong class="date-value"><?= e($lastActivityText) ?></strong>
                        <small>Latest feedback</small>
                    </div>
                </div>
            </section>

            <section class="dashboard-grid">

                <div class="dashboard-card feedback-card">
                    <div class="card-header">
                        <div>
                            <span class="card-label">RECENT FEEDBACK</span>
                            <h3>Your Latest Responses</h3>
                        </div>
                        <span class="card-icon">✦</span>
                    </div>

                    <?php if (count($recentFeedback) > 0): ?>
                        <div class="recent-feedback-list">
                            <?php foreach ($recentFeedback as $feedback): ?>
                                <div class="feedback-row">
                                    <div class="feedback-subject-icon">
                                        <?= (int) $feedback["subject_id"] ?>
                                    </div>
                                    <div class="feedback-info">
                                        <strong><?= e($feedback["subject_name"] ?? "Unknown Subject / Course") ?></strong>
                                        <span><?= e($feedback["feedback_text"]) ?></span>
                                        <small><?= date("d M Y", strtotime($feedback["created_at"])) ?></small>
                                    </div>
                                    <?php if (!empty($feedback["category"])): ?>
                                        <span class="badge-pill"><?= e($feedback["category"]) ?></span>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-icon">📝</div>
                            <h4>No feedback submitted yet</h4>
                            <p>Share your thoughts about your subjects / courses to help improve your learning experience.</p>
                            <a href="give_feedback.php" class="empty-btn">Give Feedback →</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="dashboard-card account-card">
                    <div class="card-header">
                        <div>
                            <span class="card-label">STUDENT DETAILS</span>
                            <h3>Account Overview</h3>
                        </div>
                        <a href="profile.php" class="card-link">Edit →</a>
                    </div>

                    <div class="account-details-list">
                        <div class="detail-item">
                            <span>Full Name</span>
                            <strong><?= e($studentName) ?></strong>
                        </div>
                        <div class="detail-item">
                            <span>Email</span>
                            <strong><?= e($studentEmail) ?></strong>
                        </div>
                        <div class="detail-item">
                            <span>Roll No</span>
                            <strong><?= e($studentRoll) ?></strong>
                        </div>
                        <div class="detail-item">
                            <span>Semester</span>
                            <strong><?= e($studentSemester) ?></strong>
                        </div>
                        <?php if ($studentCollege !== ""): ?>
                        <div class="detail-item">
                            <span>College</span>
                            <strong><?= e($studentCollege) ?></strong>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="dashboard-card tips-card">
                    <div class="tip-decoration">✦</div>
                    <span class="card-label">FEEDBACK TIP</span>
                    <h3>Be honest and constructive.</h3>
                    <p>Helpful feedback focuses on your actual learning experience and gives specific, respectful suggestions for improvement.</p>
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
