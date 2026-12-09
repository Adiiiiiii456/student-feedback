<?php
$currentPage = basename($_SERVER["PHP_SELF"]);
?>
<aside class="sidebar" id="sidebar">

    <div class="sidebar-top">
        <a href="../index.php" class="brand">
            <div class="brand-icon">SF</div>
            <div class="brand-text">
                <strong>Student</strong>
                <span>Feedback System</span>
            </div>
        </a>
        <button type="button" class="close-sidebar" id="closeSidebar" aria-label="Close menu">×</button>
    </div>

    <div class="menu-section">
        <span class="menu-title">MAIN MENU</span>

        <a href="dashboard.php" class="menu-item <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            <span class="menu-icon">⌂</span>
            <span>Dashboard</span>
        </a>

        <a href="give_feedback.php" class="menu-item <?= $currentPage === 'give_feedback.php' ? 'active' : '' ?>">
            <span class="menu-icon">✦</span>
            <span>Give Feedback</span>
        </a>

        <a href="my_feedback.php" class="menu-item <?= $currentPage === 'my_feedback.php' ? 'active' : '' ?>">
            <span class="menu-icon">▤</span>
            <span>My Feedback</span>
        </a>

        <a href="subjects.php" class="menu-item <?= $currentPage === 'subjects.php' ? 'active' : '' ?>">
            <span class="menu-icon">▦</span>
            <span>Subjects / Courses</span>
        </a>
    </div>

    <div class="menu-section">
        <span class="menu-title">ACCOUNT</span>

        <a href="profile.php" class="menu-item <?= $currentPage === 'profile.php' ? 'active' : '' ?>">
            <span class="menu-icon">◉</span>
            <span>My Profile</span>
        </a>

        <a href="settings.php" class="menu-item <?= $currentPage === 'settings.php' ? 'active' : '' ?>">
            <span class="menu-icon">⚙</span>
            <span>Settings</span>
        </a>
    </div>

    <div class="menu-section">
        <span class="menu-title">HELP</span>

        <a href="need_help.php" class="menu-item <?= $currentPage === 'need_help.php' ? 'active' : '' ?>">
            <span class="menu-icon">?</span>
            <span>Need Help</span>
        </a>
    </div>

    <div class="sidebar-bottom">
        <a href="logout.php" class="logout">
            <span>↪</span>
            <span>Logout</span>
        </a>
    </div>

</aside>
