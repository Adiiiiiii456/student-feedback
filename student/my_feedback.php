<?php
require_once "../config/security.php";
require_student();
require_once "../config/db.php";

$studentId       = (int) $_SESSION["student_id"];
$studentName     = $_SESSION["student_name"] ?? "Student";
$studentSemester = $_SESSION["student_semester"] ?? "";
$avatarLetter    = strtoupper(substr(trim($studentName), 0, 1)) ?: "S";

$feedbackList = [];
$stmt = $conn->prepare(
    "SELECT f.id, f.feedback_text, f.created_at,
            s.subject_name, s.category, s.semester AS subject_semester
     FROM feedback f
     LEFT JOIN subjects s ON f.subject_id = s.id
     WHERE f.student_id = ?
     ORDER BY f.created_at DESC"
);
if ($stmt) {
    $stmt->bind_param("i", $studentId);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $feedbackList[] = $row;
    }
    $stmt->close();
}

$totalFeedback    = count($feedbackList);
$lastActivityText = $totalFeedback > 0 && !empty($feedbackList[0]["created_at"])
    ? date("d M Y", strtotime($feedbackList[0]["created_at"]))
    : "No activity yet";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Feedback | Student Feedback System</title>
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
                <h1>My Feedback</h1>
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
            <div class="my-feedback-page">

                <div class="my-feedback-heading">
                    <div>
                        <h2>My Feedback</h2>
                        <p>View the feedback you have submitted for your subjects / courses.</p>
                    </div>
                    <a href="give_feedback.php" class="my-feedback-action">
                        <span>✦</span> Give New Feedback <span>→</span>
                    </a>
                </div>

                <section class="my-feedback-stats">
                    <div class="my-feedback-stat">
                        <div class="my-feedback-stat-icon">📝</div>
                        <div class="my-feedback-stat-info">
                            <span>Total Feedback</span>
                            <strong><?= $totalFeedback ?></strong>
                            <small>Responses submitted</small>
                        </div>
                    </div>

                    <div class="my-feedback-stat">
                        <div class="my-feedback-stat-icon star">🕒</div>
                        <div class="my-feedback-stat-info">
                            <span>Last Submission</span>
                            <strong style="font-size:22px;"><?= e($lastActivityText) ?></strong>
                            <small>Most recent activity</small>
                        </div>
                    </div>
                </section>

                <section class="submitted-feedback-card">
                    <div class="submitted-feedback-header">
                        <div>
                            <span class="card-label">FEEDBACK HISTORY</span>
                            <h3>Submitted Feedback</h3>
                            <p>Your previously submitted subject / course feedback.</p>
                        </div>
                        <span class="response-count">
                            <?= $totalFeedback ?> <?= $totalFeedback === 1 ? "Response" : "Responses" ?>
                        </span>
                    </div>

                    <?php if ($totalFeedback > 0): ?>
                        <div class="submitted-feedback-list">
                            <?php foreach ($feedbackList as $feedback): ?>
                                <article class="submitted-feedback-item">
                                    <div class="feedback-item-header">
                                        <div class="feedback-subject">
                                            <h4><?= e($feedback["subject_name"] ?? "Unknown Subject / Course") ?></h4>
                                            <div class="feedback-meta">
                                                <?php if (!empty($feedback["category"])): ?>
                                                    <span class="category"><?= e($feedback["category"]) ?></span>
                                                <?php endif; ?>
                                                <?php if (!empty($feedback["subject_semester"])): ?>
                                                    <span><?= e($feedback["subject_semester"]) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="feedback-created-date">
                                            🕒 <?= !empty($feedback["created_at"]) ? date("d M Y, h:i A", strtotime($feedback["created_at"])) : "Date unavailable" ?>
                                        </div>
                                    </div>

                                    <div class="feedback-text-box">
                                        <?= nl2br(e($feedback["feedback_text"] ?? "")) ?>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="feedback-empty">
                            <div class="feedback-empty-icon">📝</div>
                            <h4>No feedback submitted yet</h4>
                            <p>You haven't submitted any subject / course feedback yet. Share your experience by submitting your first feedback.</p>
                            <a href="give_feedback.php" class="my-feedback-action">
                                ✦ Give Your First Feedback →
                            </a>
                        </div>
                    <?php endif; ?>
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
