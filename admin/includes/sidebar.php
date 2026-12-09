<?php
$currentPage = basename($_SERVER["PHP_SELF"]);
$adminUsername = $_SESSION["admin_username"] ?? "Administrator";
$adminInitial = strtoupper(substr(trim($adminUsername), 0, 1)) ?: "A";
?>
<aside class="admin-sidebar" id="adminSidebar">

    <div class="sidebar-brand">
        <div class="brand-icon">SF</div>
        <div>
            <strong>Student Feedback</strong>
            <span>Prime Admin</span>
        </div>
        <button type="button" class="close-admin-sidebar" id="closeAdminSidebar" aria-label="Close menu">×</button>
    </div>

    <nav class="sidebar-nav">
        <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">
            <span class="sidebar-icon">🏠</span>
            <span>Dashboard</span>
        </a>

        <a href="students.php" class="<?= $currentPage === 'students.php' ? 'active' : '' ?>">
            <span class="sidebar-icon">👨‍🎓</span>
            <span>Students</span>
        </a>

        <a href="feedback.php" class="<?= $currentPage === 'feedback.php' ? 'active' : '' ?>">
            <span class="sidebar-icon">📝</span>
            <span>Feedback</span>
        </a>

        <a href="subjects.php" class="<?= $currentPage === 'subjects.php' ? 'active' : '' ?>">
            <span class="sidebar-icon">📚</span>
            <span>Subjects / Courses</span>
        </a>
    </nav>

    <div class="sidebar-bottom">
        <a href="profile.php" class="admin-profile-link <?= $currentPage === 'profile.php' ? 'active' : '' ?>">
            <div class="admin-avatar"><?= e($adminInitial) ?></div>
            <div class="admin-info">
                <strong><?= e($adminUsername) ?></strong>
                <span>Admin Account</span>
            </div>
        </a>

        <a href="logout.php" class="sidebar-logout">
            <span class="sidebar-icon">🚪</span>
            <span>Logout</span>
        </a>
    </div>

</aside>
<div class="admin-sidebar-overlay" id="adminSidebarOverlay"></div>
<script>
(function () {
    const sidebar = document.getElementById("adminSidebar");
    const openBtn = document.getElementById("openAdminSidebar");
    const closeBtn = document.getElementById("closeAdminSidebar");
    const overlay = document.getElementById("adminSidebarOverlay");

    function openMenu() {
        if (sidebar) sidebar.classList.add("show");
        if (overlay) overlay.classList.add("show");
    }
    function closeMenu() {
        if (sidebar) sidebar.classList.remove("show");
        if (overlay) overlay.classList.remove("show");
    }

    if (openBtn) openBtn.addEventListener("click", openMenu);
    if (closeBtn) closeBtn.addEventListener("click", closeMenu);
    if (overlay) overlay.addEventListener("click", closeMenu);
})();
</script>
