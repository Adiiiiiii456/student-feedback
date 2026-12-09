<?php
require_once "../config/security.php";
require_student();
require_once "../config/db.php";

$studentId       = (int) ($_SESSION["student_id"] ?? 0);
$studentName     = $_SESSION["student_name"] ?? "";
$studentEmail    = $_SESSION["student_email"] ?? "";
$studentRoll     = $_SESSION["student_roll_no"] ?? "";
$studentSemester = $_SESSION["student_semester"] ?? "";
$studentCollege  = $_SESSION["student_college"] ?? "";

$avatarLetter = strtoupper(substr(trim($studentName), 0, 1)) ?: "S";

$successMessage  = "";
$errorMessage    = "";
$selectedSubject = isset($_GET["subject_id"]) ? (string) ((int) $_GET["subject_id"]) : "";
$enteredFeedback = "";

/* =========================================================
   HANDLE FEEDBACK SUBMISSION (NO RATING, WITH CSRF & DUPLICATE CHECK)
========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $subjectId    = isset($_POST["subject_id"]) ? (int) $_POST["subject_id"] : 0;
    $feedbackText = trim($_POST["feedback_text"] ?? "");

    $selectedSubject = (string) $subjectId;
    $enteredFeedback = $feedbackText;

    if (!verify_csrf()) {
        $errorMessage = "Invalid security token. Please refresh and try again.";
    } elseif ($subjectId <= 0) {
        $errorMessage = "Please select a subject / course.";
    } elseif ($feedbackText === "") {
        $errorMessage = "Please enter your feedback.";
    } elseif (strlen($feedbackText) < 5) {
        $errorMessage = "Feedback must contain at least 5 characters.";
    } elseif (strlen($feedbackText) > 1000) {
        $errorMessage = "Feedback must not exceed 1000 characters.";
    } else {
        $subjectCheck = $conn->prepare("SELECT id FROM subjects WHERE id = ? LIMIT 1");
        if (!$subjectCheck) {
            $errorMessage = "Unable to verify the selected subject / course.";
        } else {
            $subjectCheck->bind_param("i", $subjectId);
            $subjectCheck->execute();
            $subjectResult = $subjectCheck->get_result();

            if ($subjectResult->num_rows === 0) {
                $errorMessage = "Selected subject / course does not exist.";
            } else {
                $dupCheck = $conn->prepare("SELECT id FROM feedback WHERE student_id = ? AND subject_id = ? LIMIT 1");
                $dupCheck->bind_param("ii", $studentId, $subjectId);
                $dupCheck->execute();
                $dupRes = $dupCheck->get_result();

                if ($dupRes && $dupRes->num_rows > 0) {
                    $errorMessage = "You have already submitted feedback for this subject / course.";
                } else {
                    $insertStmt = $conn->prepare(
                        "INSERT INTO feedback (student_id, subject_id, feedback_text) VALUES (?, ?, ?)"
                    );
                    if (!$insertStmt) {
                        $errorMessage = "Unable to prepare feedback submission.";
                    } else {
                        $insertStmt->bind_param("iis", $studentId, $subjectId, $feedbackText);
                        if ($insertStmt->execute()) {
                            $successMessage  = "Your feedback has been submitted successfully!";
                            $selectedSubject = "";
                            $enteredFeedback = "";
                        } else {
                            $errorMessage = "Something went wrong while submitting your feedback.";
                        }
                        $insertStmt->close();
                    }
                }
                $dupCheck->close();
            }
            $subjectCheck->close();
        }
    }
}

/* =========================================================
   LOAD SUBJECTS / COURSES FOR STUDENT SEMESTER (FALLBACK ALL)
========================================================= */

$subjects = [];
$subjectStmt = $conn->prepare(
    "SELECT id, subject_name, semester, category
     FROM subjects
     WHERE semester = ?
     ORDER BY subject_name ASC"
);
if ($subjectStmt) {
    $subjectStmt->bind_param("s", $studentSemester);
    $subjectStmt->execute();
    $subjectResult = $subjectStmt->get_result();
    while ($row = $subjectResult->fetch_assoc()) {
        $subjects[] = $row;
    }
    $subjectStmt->close();
}

if (count($subjects) === 0) {
    $allStmt = $conn->prepare(
        "SELECT id, subject_name, semester, category
         FROM subjects
         ORDER BY semester ASC, subject_name ASC"
    );
    if ($allStmt) {
        $allStmt->execute();
        $allResult = $allStmt->get_result();
        while ($row = $allResult->fetch_assoc()) {
            $subjects[] = $row;
        }
        $allStmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Give Feedback | Student Feedback System</title>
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
                <h1>Give Feedback</h1>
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

        <div class="feedback-content">
            <div class="feedback-heading">
                <span class="heading-label">FEEDBACK FORM</span>
                <h1>Share Your Experience</h1>
                <p>Select a subject / course and share your honest feedback to help improve teaching and learning.</p>
            </div>

            <section class="feedback-card">
                <div class="form-card-header">
                    <div class="form-header-icon">✦</div>
                    <div>
                        <h2>Subject / Course Feedback Form</h2>
                        <p>Your response is stored securely and reviewed by administrators.</p>
                    </div>
                </div>

                <?php if ($successMessage !== ""): ?>
                    <div class="alert success-alert">
                        <div class="alert-icon">✓</div>
                        <div>
                            <strong>Thank you!</strong>
                            <p><?= e($successMessage) ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($errorMessage !== ""): ?>
                    <div class="alert error-alert">
                        <div class="alert-icon">!</div>
                        <div>
                            <strong>Unable to submit feedback</strong>
                            <p><?= e($errorMessage) ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" id="feedbackForm">
                    <?= csrf_field() ?>

                    <div class="form-section">
                        <div class="section-title">
                            <span>01</span>
                            <div>
                                <strong>Student Information</strong>
                                <small>Verified from your logged-in account</small>
                            </div>
                        </div>

                        <div class="student-info-grid">
                            <div class="info-box">
                                <label>Name</label>
                                <div class="info-value"><?= e($studentName) ?></div>
                            </div>
                            <div class="info-box">
                                <label>Roll Number</label>
                                <div class="info-value"><?= e($studentRoll) ?></div>
                            </div>
                            <div class="info-box">
                                <label>Semester</label>
                                <div class="info-value"><?= e($studentSemester) ?></div>
                            </div>
                            <div class="info-box">
                                <label>College</label>
                                <div class="info-value"><?= e($studentCollege ?: "Not specified") ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-title">
                            <span>02</span>
                            <div>
                                <strong>Select Subject / Course</strong>
                                <small>Choose the subject or course you want to review</small>
                            </div>
                        </div>

                        <label class="form-label" for="subject_id">
                            Subject / Course <span>*</span>
                        </label>

                        <select name="subject_id" id="subject_id" class="form-control" required>
                            <option value="">Select a subject / course</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option
                                    value="<?= (int) $subject["id"] ?>"
                                    <?= (string) $selectedSubject === (string) $subject["id"] ? "selected" : "" ?>
                                >
                                    <?= e($subject["subject_name"]) ?> — <?= e($subject["semester"]) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <?php if (count($subjects) === 0): ?>
                            <p class="field-warning">No subjects / courses are currently available. Please contact the administrator.</p>
                        <?php endif; ?>
                    </div>

                    <div class="form-section">
                        <div class="section-title">
                            <span>03</span>
                            <div>
                                <strong>Your Feedback</strong>
                                <small>Tell us about your learning experience</small>
                            </div>
                        </div>

                        <label class="form-label" for="feedback_text">
                            Feedback <span>*</span>
                        </label>

                        <textarea
                            name="feedback_text"
                            id="feedback_text"
                            class="feedback-textarea"
                            rows="7"
                            maxlength="1000"
                            placeholder="Write your honest feedback here..."
                            required
                        ><?= e($enteredFeedback) ?></textarea>

                        <div class="textarea-footer">
                            <span>Please be respectful and constructive.</span>
                            <span id="charCount">0 / 1000</span>
                        </div>
                    </div>

                    <div class="form-footer">
                        <a href="dashboard.php" class="cancel-btn">Cancel</a>
                        <button type="submit" class="submit-btn" <?= count($subjects) === 0 ? "disabled" : "" ?>>
                            <span>✓</span> Submit Feedback <span>→</span>
                        </button>
                    </div>
                </form>
            </section>

            <div class="feedback-note">
                <span>🔒</span>
                <div>
                    <strong>Your feedback matters</strong>
                    <p>Your response is securely stored and used to improve the student experience.</p>
                </div>
            </div>
        </div>

        <footer class="dashboard-footer">
            <span>© 2026 Student Feedback System</span>
            <span>Student Portal</span>
        </footer>
    </main>
</div>

<div class="sidebar-overlay" id="sidebarOverlay"></div>
<script src="../assets/js/feedback.js"></script>
<script>
const feedbackForm = document.getElementById("feedbackForm");
if (feedbackForm) {
    feedbackForm.addEventListener("submit", function () {
        const button = feedbackForm.querySelector(".submit-btn");
        if (button) {
            button.disabled = true;
            button.innerHTML = "<span>✓</span> Submitting...";
        }
    });
}
</script>
</body>
</html>
