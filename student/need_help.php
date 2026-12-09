<?php
require_once "../config/security.php";
require_student();

$studentName     = $_SESSION["student_name"] ?? "Student";
$studentSemester = $_SESSION["student_semester"] ?? "";
$avatarLetter    = strtoupper(substr(trim($studentName), 0, 1)) ?: "S";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Need Help | Student Feedback System</title>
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
                <span>SUPPORT CENTER</span>
                <h1>Need Help?</h1>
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

        <div class="help-content">
            <header class="help-header">
                <span class="help-eyebrow">SUPPORT CENTER</span>
                <h1>Need Help?</h1>
                <p>Find answers to common questions about the Student Feedback System.</p>
            </header>

            <section class="help-hero">
                <div class="help-hero-content">
                    <h2>How can we help you?</h2>
                    <p>If you are having trouble with feedback, your profile, subjects / courses, or account settings, check the help topics below.</p>
                </div>
                <div class="help-hero-question">?</div>
            </section>

            <section class="help-topics">
                <a href="give_feedback.php" class="help-topic-card">
                    <div class="help-topic-icon">📝</div>
                    <h3>Give Feedback</h3>
                    <p>Learn how to select a subject / course and submit your feedback.</p>
                </a>

                <a href="my_feedback.php" class="help-topic-card">
                    <div class="help-topic-icon">📊</div>
                    <h3>My Feedback</h3>
                    <p>View feedback that you have submitted previously.</p>
                </a>

                <a href="profile.php" class="help-topic-card">
                    <div class="help-topic-icon">👤</div>
                    <h3>Profile Help</h3>
                    <p>Manage your name, email, and college from your student profile.</p>
                </a>

                <a href="settings.php" class="help-topic-card">
                    <div class="help-topic-icon">⚙️</div>
                    <h3>Account Settings</h3>
                    <p>Update your password and review your account details.</p>
                </a>

                <a href="subjects.php" class="help-topic-card">
                    <div class="help-topic-icon">📚</div>
                    <h3>Subjects / Courses</h3>
                    <p>View the subjects and courses available for your current semester.</p>
                </a>

                <a href="dashboard.php" class="help-topic-card">
                    <div class="help-topic-icon">🏠</div>
                    <h3>Dashboard</h3>
                    <p>Return to your student dashboard and view your account overview.</p>
                </a>
            </section>

            <section class="faq-section">
                <div class="faq-header">
                    <h2>Frequently Asked Questions</h2>
                    <p>Quick answers to common student questions.</p>
                </div>

                <div class="faq-list">
                    <div class="faq-item">
                        <button type="button" class="faq-question" onclick="toggleFAQ(this)">
                            <span>How can I submit feedback?</span>
                            <span class="faq-arrow">▼</span>
                        </button>
                        <div class="faq-answer">
                            Open <strong>Give Feedback</strong> from the sidebar. Select the required subject / course, enter your feedback comments, and submit the form.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button type="button" class="faq-question" onclick="toggleFAQ(this)">
                            <span>Can I see my previous feedback?</span>
                            <span class="faq-arrow">▼</span>
                        </button>
                        <div class="faq-answer">
                            Yes. Open <strong>My Feedback</strong> from the sidebar to view feedback that you have already submitted.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button type="button" class="faq-question" onclick="toggleFAQ(this)">
                            <span>How can I update my profile or college name?</span>
                            <span class="faq-arrow">▼</span>
                        </button>
                        <div class="faq-answer">
                            Open <strong>My Profile</strong> and update your name, email, or college name. Click <strong>Save Changes</strong> to save.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button type="button" class="faq-question" onclick="toggleFAQ(this)">
                            <span>Where can I see my subjects / courses?</span>
                            <span class="faq-arrow">▼</span>
                        </button>
                        <div class="faq-answer">
                            Open <strong>Subjects / Courses</strong> from the sidebar to see the subjects and courses available for your current semester and give feedback directly.
                        </div>
                    </div>

                    <div class="faq-item">
                        <button type="button" class="faq-question" onclick="toggleFAQ(this)">
                            <span>How can I change my password?</span>
                            <span class="faq-arrow">▼</span>
                        </button>
                        <div class="faq-answer">
                            Open <strong>Settings</strong> from the sidebar to change your account password.
                        </div>
                    </div>
                </div>
            </section>

            <div class="help-contact">
                <h3>Still need help?</h3>
                <p>If you cannot find the answer to your question, please contact your system administrator or college support team.</p>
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
function toggleFAQ(button) {
    const item = button.closest(".faq-item");
    document.querySelectorAll(".faq-item").forEach(function (otherItem) {
        if (otherItem !== item) {
            otherItem.classList.remove("active");
        }
    });
    if (item) {
        item.classList.toggle("active");
    }
}
</script>
</body>
</html>
