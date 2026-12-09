<?php
require_once "../config/security.php";
require_admin();
require_once "../config/db.php";

$view      = $_GET["view"] ?? "students";
$semester  = trim($_GET["semester"] ?? "");
$category  = trim($_GET["category"] ?? "");
$college   = trim($_GET["college"] ?? "");
$subjectId = trim($_GET["subject_id"] ?? "");
$search    = trim($_GET["search"] ?? "");
$sort      = $_GET["sort"] ?? "default";

$allowedViews = ["students", "subjects", "feedback"];
if (!in_array($view, $allowedViews, true)) {
    $view = "students";
}

/* =========================================================
   FILTER DROPDOWN DATA
========================================================= */

$semesters = [];
$res = $conn->query("SELECT DISTINCT semester FROM students WHERE semester IS NOT NULL AND semester != '' ORDER BY semester");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $semesters[] = $row["semester"];
    }
}

$colleges = [];
$res = $conn->query("SELECT DISTINCT college_name FROM students WHERE college_name IS NOT NULL AND college_name != '' ORDER BY college_name");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $colleges[] = $row["college_name"];
    }
}

$categories = [];
$res = $conn->query("SELECT DISTINCT category FROM subjects WHERE category IS NOT NULL AND category != '' ORDER BY category");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $categories[] = $row["category"];
    }
}

$subjectsList = [];
$res = $conn->query("SELECT id, subject_name, semester, category FROM subjects ORDER BY subject_name ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $subjectsList[] = $row;
    }
}

/* =========================================================
   DASHBOARD STATISTICS (NO RATINGS)
========================================================= */

$totalStudents = (int) ($conn->query("SELECT COUNT(*) AS c FROM students")->fetch_assoc()["c"] ?? 0);
$totalSubjects = (int) ($conn->query("SELECT COUNT(*) AS c FROM subjects")->fetch_assoc()["c"] ?? 0);
$totalFeedback = (int) ($conn->query("SELECT COUNT(*) AS c FROM feedback")->fetch_assoc()["c"] ?? 0);
$totalColleges = (int) ($conn->query("SELECT COUNT(DISTINCT college_name) AS c FROM students WHERE college_name != ''")->fetch_assoc()["c"] ?? 0);

/* =========================================================
   CHARTS DATA
========================================================= */

$semesterLabels   = [];
$semesterFeedback = [];
$res = $conn->query(
    "SELECT s.semester, COUNT(f.id) AS total_feedback
     FROM feedback f
     INNER JOIN students s ON f.student_id = s.id
     GROUP BY s.semester
     ORDER BY s.semester"
);
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $semesterLabels[]   = $row["semester"];
        $semesterFeedback[] = (int) $row["total_feedback"];
    }
}

$subjectLabels   = [];
$subjectFeedback = [];
$res = $conn->query(
    "SELECT sub.subject_name, COUNT(f.id) AS total_feedback
     FROM feedback f
     INNER JOIN subjects sub ON f.subject_id = sub.id
     GROUP BY sub.id, sub.subject_name
     ORDER BY total_feedback DESC"
);
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $subjectLabels[]   = $row["subject_name"];
        $subjectFeedback[] = (int) $row["total_feedback"];
    }
}

/* =========================================================
   TABLE DATA BY VIEW
========================================================= */

$data = [];

if ($view === "students") {
    $sql    = "SELECT id, name, email, roll_no, semester, college_name, created_at FROM students WHERE 1=1";
    $types  = "";
    $params = [];

    if ($semester !== "") {
        $sql .= " AND semester = ?";
        $types .= "s";
        $params[] = $semester;
    }
    if ($college !== "") {
        $sql .= " AND college_name = ?";
        $types .= "s";
        $params[] = $college;
    }
    if ($search !== "") {
        $sql .= " AND (name LIKE ? OR email LIKE ? OR roll_no LIKE ? OR college_name LIKE ?)";
        $sv = "%" . $search . "%";
        $types .= "ssss";
        array_push($params, $sv, $sv, $sv, $sv);
    }

    switch ($sort) {
        case "name_asc":  $sql .= " ORDER BY name ASC"; break;
        case "name_desc": $sql .= " ORDER BY name DESC"; break;
        case "roll_asc":  $sql .= " ORDER BY roll_no ASC"; break;
        case "roll_desc": $sql .= " ORDER BY roll_no DESC"; break;
        case "newest":    $sql .= " ORDER BY created_at DESC"; break;
        case "oldest":    $sql .= " ORDER BY created_at ASC"; break;
        default:          $sql .= " ORDER BY id DESC"; break;
    }

    $stmt = $conn->prepare($sql);
    if ($types !== "") {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    $stmt->close();

} elseif ($view === "subjects") {
    $sql    = "SELECT id, subject_name, semester, category, created_at FROM subjects WHERE 1=1";
    $types  = "";
    $params = [];

    if ($semester !== "") {
        $sql .= " AND semester = ?";
        $types .= "s";
        $params[] = $semester;
    }
    if ($category !== "") {
        $sql .= " AND category = ?";
        $types .= "s";
        $params[] = $category;
    }
    if ($search !== "") {
        $sql .= " AND subject_name LIKE ?";
        $types .= "s";
        $params[] = "%" . $search . "%";
    }

    switch ($sort) {
        case "name_asc":      $sql .= " ORDER BY subject_name ASC"; break;
        case "name_desc":     $sql .= " ORDER BY subject_name DESC"; break;
        case "semester_asc":  $sql .= " ORDER BY semester ASC, subject_name ASC"; break;
        case "semester_desc": $sql .= " ORDER BY semester DESC, subject_name ASC"; break;
        case "newest":        $sql .= " ORDER BY created_at DESC"; break;
        case "oldest":        $sql .= " ORDER BY created_at ASC"; break;
        default:              $sql .= " ORDER BY id ASC"; break;
    }

    $stmt = $conn->prepare($sql);
    if ($types !== "") {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    $stmt->close();

} else {
    $sql = "SELECT f.id, f.student_id, f.subject_id, f.feedback_text, f.created_at,
                   s.name AS student_name, s.email AS student_email, s.roll_no, s.semester, s.college_name,
                   sub.subject_name, sub.category
            FROM feedback f
            LEFT JOIN students s ON f.student_id = s.id
            LEFT JOIN subjects sub ON f.subject_id = sub.id
            WHERE 1=1";
    $types  = "";
    $params = [];

    if ($semester !== "") {
        $sql .= " AND s.semester = ?";
        $types .= "s";
        $params[] = $semester;
    }
    if ($college !== "") {
        $sql .= " AND s.college_name = ?";
        $types .= "s";
        $params[] = $college;
    }
    if ($category !== "") {
        $sql .= " AND sub.category = ?";
        $types .= "s";
        $params[] = $category;
    }
    if ($subjectId !== "" && ctype_digit($subjectId)) {
        $sql .= " AND f.subject_id = ?";
        $types .= "i";
        $params[] = (int) $subjectId;
    }
    if ($search !== "") {
        $sql .= " AND (s.name LIKE ? OR s.email LIKE ? OR s.roll_no LIKE ? OR s.college_name LIKE ? OR sub.subject_name LIKE ? OR f.feedback_text LIKE ?)";
        $sv = "%" . $search . "%";
        $types .= "ssssss";
        array_push($params, $sv, $sv, $sv, $sv, $sv, $sv);
    }

    switch ($sort) {
        case "newest":       $sql .= " ORDER BY f.created_at DESC"; break;
        case "oldest":       $sql .= " ORDER BY f.created_at ASC"; break;
        case "student_asc":  $sql .= " ORDER BY s.name ASC"; break;
        case "student_desc": $sql .= " ORDER BY s.name DESC"; break;
        case "subject_asc":  $sql .= " ORDER BY sub.subject_name ASC"; break;
        case "subject_desc": $sql .= " ORDER BY sub.subject_name DESC"; break;
        default:             $sql .= " ORDER BY f.created_at DESC"; break;
    }

    $stmt = $conn->prepare($sql);
    if ($types !== "") {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    $stmt->close();
}

function viewTabUrl(string $viewName): string
{
    return "dashboard.php?" . http_build_query(["view" => $viewName]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Student Feedback System</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../assets/css/admin.css?v=20261128">
</head>
<body>
<div class="app-layout">

    <?php include "includes/sidebar.php"; ?>

    <main class="admin-main">
        <div class="container">

            <div class="mobile-admin-bar">
                <button type="button" class="mobile-admin-btn" id="openAdminSidebar" aria-label="Open menu">☰</button>
                <strong>Admin Dashboard</strong>
            </div>

            <div class="header">
                <div class="header-content">
                    <div class="header-text">
                        <h1>Admin Dashboard</h1>
                        <p>Overview of students, subjects / courses, colleges, and feedback submissions</p>
                    </div>
                    <div class="header-actions">
                        <a href="subjects.php" class="header-pill-btn">+ Manage Subjects / Courses</a>
                    </div>
                </div>
            </div>

            <div class="stats-grid">
                <a href="students.php" class="stat-card stat-card-link">
                    <div class="stat-icon blue">👨‍🎓</div>
                    <div>
                        <span>Total Students</span>
                        <strong><?= $totalStudents ?></strong>
                    </div>
                </a>

                <a href="subjects.php" class="stat-card stat-card-link">
                    <div class="stat-icon indigo">📚</div>
                    <div>
                        <span>Subjects / Courses</span>
                        <strong><?= $totalSubjects ?></strong>
                    </div>
                </a>

                <a href="feedback.php" class="stat-card stat-card-link">
                    <div class="stat-icon green">📝</div>
                    <div>
                        <span>Total Feedback</span>
                        <strong><?= $totalFeedback ?></strong>
                    </div>
                </a>

                <a href="students.php" class="stat-card stat-card-link">
                    <div class="stat-icon amber">🏛️</div>
                    <div>
                        <span>Colleges</span>
                        <strong><?= $totalColleges ?></strong>
                    </div>
                </a>
            </div>

            <div class="charts-grid">
                <div class="chart-card">
                    <div class="chart-header">
                        <div>
                            <h2>📊 Feedback by Semester</h2>
                            <p>Total feedback submitted by each semester</p>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="semesterFeedbackChart"></canvas>
                    </div>
                </div>

                <div class="chart-card">
                    <div class="chart-header">
                        <div>
                            <h2>📚 Feedback by Subject / Course</h2>
                            <p>Total feedback received for each subject / course</p>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="subjectFeedbackChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- VIEW SWITCHER TABS -->
            <div class="view-tabs">
                <a href="<?= e(viewTabUrl('students')) ?>" class="view-tab <?= $view === 'students' ? 'active' : '' ?>">
                    👨‍🎓 Students
                </a>
                <a href="<?= e(viewTabUrl('subjects')) ?>" class="view-tab <?= $view === 'subjects' ? 'active' : '' ?>">
                    📚 Subjects / Courses
                </a>
                <a href="<?= e(viewTabUrl('feedback')) ?>" class="view-tab <?= $view === 'feedback' ? 'active' : '' ?>">
                    📝 Feedback
                </a>
            </div>

            <div class="filter-box">
                <div class="filter-title">🔎 Filter &amp; Sort</div>

                <form method="GET" action="dashboard.php">
                    <input type="hidden" name="view" value="<?= e($view) ?>">

                    <div class="filter-grid">
                        <div class="filter-group">
                            <label>Search</label>
                            <input type="text" name="search" placeholder="Search..." value="<?= e($search) ?>">
                        </div>

                        <div class="filter-group">
                            <label>Semester</label>
                            <select name="semester">
                                <option value="">All Semesters</option>
                                <?php foreach ($semesters as $sem): ?>
                                    <option value="<?= e($sem) ?>" <?= $semester === $sem ? "selected" : "" ?>>
                                        <?= e($sem) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <?php if ($view === "students" || $view === "feedback"): ?>
                            <div class="filter-group">
                                <label>College</label>
                                <select name="college">
                                    <option value="">All Colleges</option>
                                    <?php foreach ($colleges as $col): ?>
                                        <option value="<?= e($col) ?>" <?= $college === $col ? "selected" : "" ?>>
                                            <?= e($col) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>

                        <?php if ($view === "subjects" || $view === "feedback"): ?>
                            <div class="filter-group">
                                <label>Category</label>
                                <select name="category">
                                    <option value="">All Categories</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= e($cat) ?>" <?= $category === $cat ? "selected" : "" ?>>
                                            <?= e($cat) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>

                        <?php if ($view === "feedback"): ?>
                            <div class="filter-group">
                                <label>Subject / Course</label>
                                <select name="subject_id">
                                    <option value="">All Subjects / Courses</option>
                                    <?php foreach ($subjectsList as $sub): ?>
                                        <option value="<?= (int) $sub["id"] ?>" <?= $subjectId == $sub["id"] ? "selected" : "" ?>>
                                            <?= e($sub["subject_name"]) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>

                        <div class="filter-group">
                            <label>Sort By</label>
                            <select name="sort">
                                <?php if ($view === "students"): ?>
                                    <option value="default" <?= $sort === "default" ? "selected" : "" ?>>Default</option>
                                    <option value="name_asc" <?= $sort === "name_asc" ? "selected" : "" ?>>Name A → Z</option>
                                    <option value="name_desc" <?= $sort === "name_desc" ? "selected" : "" ?>>Name Z → A</option>
                                    <option value="roll_asc" <?= $sort === "roll_asc" ? "selected" : "" ?>>Roll No ↑</option>
                                    <option value="roll_desc" <?= $sort === "roll_desc" ? "selected" : "" ?>>Roll No ↓</option>
                                    <option value="newest" <?= $sort === "newest" ? "selected" : "" ?>>Newest First</option>
                                    <option value="oldest" <?= $sort === "oldest" ? "selected" : "" ?>>Oldest First</option>
                                <?php elseif ($view === "subjects"): ?>
                                    <option value="default" <?= $sort === "default" ? "selected" : "" ?>>Default</option>
                                    <option value="name_asc" <?= $sort === "name_asc" ? "selected" : "" ?>>Subject A → Z</option>
                                    <option value="name_desc" <?= $sort === "name_desc" ? "selected" : "" ?>>Subject Z → A</option>
                                    <option value="semester_asc" <?= $sort === "semester_asc" ? "selected" : "" ?>>Semester ↑</option>
                                    <option value="semester_desc" <?= $sort === "semester_desc" ? "selected" : "" ?>>Semester ↓</option>
                                    <option value="newest" <?= $sort === "newest" ? "selected" : "" ?>>Newest First</option>
                                    <option value="oldest" <?= $sort === "oldest" ? "selected" : "" ?>>Oldest First</option>
                                <?php else: ?>
                                    <option value="default" <?= $sort === "default" ? "selected" : "" ?>>Latest Feedback</option>
                                    <option value="newest" <?= $sort === "newest" ? "selected" : "" ?>>Newest First</option>
                                    <option value="oldest" <?= $sort === "oldest" ? "selected" : "" ?>>Oldest First</option>
                                    <option value="student_asc" <?= $sort === "student_asc" ? "selected" : "" ?>>Student A → Z</option>
                                    <option value="student_desc" <?= $sort === "student_desc" ? "selected" : "" ?>>Student Z → A</option>
                                    <option value="subject_asc" <?= $sort === "subject_asc" ? "selected" : "" ?>>Subject A → Z</option>
                                    <option value="subject_desc" <?= $sort === "subject_desc" ? "selected" : "" ?>>Subject Z → A</option>
                                <?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                        <a href="<?= e(viewTabUrl($view)) ?>" class="btn btn-reset">Reset</a>
                    </div>
                </form>
            </div>

            <div class="results">
                <div class="results-header">
                    <h2>
                        <?php
                        if ($view === "students") echo "👨‍🎓 Students";
                        elseif ($view === "subjects") echo "📚 Subjects / Courses";
                        else echo "📝 Feedback";
                        ?>
                    </h2>
                    <span class="result-count">
                        <?= count($data) ?> result<?= count($data) !== 1 ? "s" : "" ?>
                    </span>
                </div>

                <?php if (empty($data)): ?>
                    <div class="empty">
                        <div class="empty-icon">🔍</div>
                        <strong>No records found</strong>
                        <p>Try changing your filters or search.</p>
                    </div>
                <?php else: ?>
                    <div class="table-wrapper">
                        <table>
                            <?php if ($view === "students"): ?>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Roll No</th>
                                        <th>Semester</th>
                                        <th>College Name</th>
                                        <th>Registered</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data as $index => $row): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><strong><?= e($row["name"]) ?></strong></td>
                                            <td><?= e($row["email"]) ?></td>
                                            <td><?= e($row["roll_no"]) ?></td>
                                            <td><span class="badge"><?= e($row["semester"]) ?></span></td>
                                            <td><?= e($row["college_name"] ?? "-") ?></td>
                                            <td class="date"><?= date("d M Y", strtotime($row["created_at"])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            <?php elseif ($view === "subjects"): ?>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Subject / Course</th>
                                        <th>Semester</th>
                                        <th>Category</th>
                                        <th>Created</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data as $index => $row): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><strong><?= e($row["subject_name"]) ?></strong></td>
                                            <td><span class="badge"><?= e($row["semester"]) ?></span></td>
                                            <td>
                                                <?php if (!empty($row["category"])): ?>
                                                    <span class="badge category"><?= e($row["category"]) ?></span>
                                                <?php else: ?>
                                                    <span class="date">No Category</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="date"><?= date("d M Y", strtotime($row["created_at"])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            <?php else: ?>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Student</th>
                                        <th>College</th>
                                        <th>Semester</th>
                                        <th>Subject / Course</th>
                                        <th>Category</th>
                                        <th>Feedback</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data as $index => $row): ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td>
                                                <strong><?= e($row["student_name"] ?? "Unknown") ?></strong><br>
                                                <span class="date"><?= e($row["roll_no"] ?? "-") ?> • <?= e($row["student_email"] ?? "") ?></span>
                                            </td>
                                            <td><?= e($row["college_name"] ?? "-") ?></td>
                                            <td><span class="badge"><?= e($row["semester"] ?? "-") ?></span></td>
                                            <td><strong><?= e($row["subject_name"] ?? "Unknown") ?></strong></td>
                                            <td>
                                                <?php if (!empty($row["category"])): ?>
                                                    <span class="badge category"><?= e($row["category"]) ?></span>
                                                <?php else: ?>
                                                    <span class="date">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= nl2br(e($row["feedback_text"])) ?></td>
                                            <td class="date"><?= date("d M Y", strtotime($row["created_at"])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            <?php endif; ?>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </main>
</div>

<script>
const chartColors = ["#4f46e5", "#2563eb", "#0ea5e9", "#10b981", "#f59e0b", "#8b5cf6"];

new Chart(document.getElementById("semesterFeedbackChart").getContext("2d"), {
    type: "bar",
    data: {
        labels: <?= json_encode($semesterLabels) ?>,
        datasets: [{
            label: "Feedback Submissions",
            data: <?= json_encode($semesterFeedback) ?>,
            backgroundColor: "rgba(79, 70, 229, 0.85)",
            borderColor: "#4f46e5",
            borderWidth: 1,
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: true } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
    }
});

new Chart(document.getElementById("subjectFeedbackChart").getContext("2d"), {
    type: "bar",
    data: {
        labels: <?= json_encode($subjectLabels) ?>,
        datasets: [{
            label: "Feedback Count",
            data: <?= json_encode($subjectFeedback) ?>,
            backgroundColor: chartColors,
            borderWidth: 0,
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: true } },
        scales: {
            x: { ticks: { autoSkip: false } },
            y: { beginAtZero: true, ticks: { precision: 0 } }
        }
    }
});
</script>
</body>
</html>
