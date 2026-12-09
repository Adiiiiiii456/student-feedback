<?php
require_once "../config/security.php";
require_admin();
require_once "../config/db.php";

$semester  = trim($_GET["semester"] ?? "");
$college   = trim($_GET["college"] ?? "");
$studentId = (int) ($_GET["student_id"] ?? 0);
$subjectId = (int) ($_GET["subject_id"] ?? 0);
$search    = trim($_GET["search"] ?? "");
$sort      = $_GET["sort"] ?? "latest";

$allowedSorts = [
    "latest"     => "f.created_at DESC",
    "oldest"     => "f.created_at ASC",
    "student_az" => "st.name ASC",
    "student_za" => "st.name DESC",
    "subject_az" => "s.subject_name ASC",
    "subject_za" => "s.subject_name DESC",
];

$orderBy = $allowedSorts[$sort] ?? $allowedSorts["latest"];

$semesterList = [];
if ($res = $conn->query("SELECT DISTINCT semester FROM students WHERE semester IS NOT NULL AND semester != '' ORDER BY semester ASC")) {
    while ($row = $res->fetch_assoc()) $semesterList[] = $row["semester"];
}

$collegeList = [];
if ($res = $conn->query("SELECT DISTINCT college_name FROM students WHERE college_name IS NOT NULL AND college_name != '' ORDER BY college_name ASC")) {
    while ($row = $res->fetch_assoc()) $collegeList[] = $row["college_name"];
}

$studentList = [];
if ($res = $conn->query("SELECT id, name, roll_no FROM students ORDER BY name ASC")) {
    while ($row = $res->fetch_assoc()) $studentList[] = $row;
}

$subjectList = [];
if ($res = $conn->query("SELECT id, subject_name, semester FROM subjects ORDER BY subject_name ASC")) {
    while ($row = $res->fetch_assoc()) $subjectList[] = $row;
}

$sql = "SELECT f.id, f.feedback_text, f.created_at,
               st.id AS student_id, st.name AS student_name, st.email AS student_email,
               st.roll_no, st.semester AS student_semester, st.college_name,
               s.id AS subject_id, s.subject_name, s.semester AS subject_semester, s.category
        FROM feedback f
        LEFT JOIN students st ON f.student_id = st.id
        LEFT JOIN subjects s ON f.subject_id = s.id
        WHERE 1 = 1";

$params = [];
$types  = "";

if ($semester !== "") {
    $sql .= " AND st.semester = ?";
    $types .= "s";
    $params[] = $semester;
}
if ($college !== "") {
    $sql .= " AND st.college_name = ?";
    $types .= "s";
    $params[] = $college;
}
if ($studentId > 0) {
    $sql .= " AND f.student_id = ?";
    $types .= "i";
    $params[] = $studentId;
}
if ($subjectId > 0) {
    $sql .= " AND f.subject_id = ?";
    $types .= "i";
    $params[] = $subjectId;
}
if ($search !== "") {
    $sql .= " AND (st.name LIKE ? OR st.email LIKE ? OR st.roll_no LIKE ? OR st.college_name LIKE ? OR s.subject_name LIKE ? OR f.feedback_text LIKE ?)";
    $sv = "%" . $search . "%";
    $types .= "ssssss";
    array_push($params, $sv, $sv, $sv, $sv, $sv, $sv);
}

$sql .= " ORDER BY $orderBy";

$feedbackRows = [];
$stmt = $conn->prepare($sql);
if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $feedbackRows[] = $row;
        }
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Management | Student Feedback System</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=20261128">
</head>
<body>
<div class="app-layout">

    <?php include "includes/sidebar.php"; ?>

    <main class="admin-main">
        <div class="container">

            <div class="mobile-admin-bar">
                <button type="button" class="mobile-admin-btn" id="openAdminSidebar" aria-label="Open menu">☰</button>
                <strong>Feedback</strong>
            </div>

            <div class="header">
                <div class="header-content">
                    <div class="header-text">
                        <h1>Feedback Management</h1>
                        <p>View, filter, and sort student feedback submissions.</p>
                    </div>
                </div>
            </div>

            <div class="filter-box">
                <div class="filter-title">🔎 Filter &amp; Sort Feedback</div>

                <form method="GET">
                    <div class="filters">
                        <div class="field">
                            <label>Search</label>
                            <input type="text" name="search" value="<?= e($search) ?>" placeholder="Student, roll no, college, subject...">
                        </div>

                        <div class="field">
                            <label>Semester</label>
                            <select name="semester">
                                <option value="">All Semesters</option>
                                <?php foreach ($semesterList as $sem): ?>
                                    <option value="<?= e($sem) ?>" <?= $semester === $sem ? "selected" : "" ?>>
                                        <?= e($sem) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="field">
                            <label>College</label>
                            <select name="college">
                                <option value="">All Colleges</option>
                                <?php foreach ($collegeList as $col): ?>
                                    <option value="<?= e($col) ?>" <?= $college === $col ? "selected" : "" ?>>
                                        <?= e($col) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="field">
                            <label>Student</label>
                            <select name="student_id">
                                <option value="">All Students</option>
                                <?php foreach ($studentList as $st): ?>
                                    <option value="<?= (int) $st["id"] ?>" <?= $studentId === (int) $st["id"] ? "selected" : "" ?>>
                                        <?= e($st["name"]) ?> - <?= e($st["roll_no"]) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="field">
                            <label>Subject / Course</label>
                            <select name="subject_id">
                                <option value="">All Subjects / Courses</option>
                                <?php foreach ($subjectList as $sub): ?>
                                    <option value="<?= (int) $sub["id"] ?>" <?= $subjectId === (int) $sub["id"] ? "selected" : "" ?>>
                                        <?= e($sub["subject_name"]) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="field">
                            <label>Sort By</label>
                            <select name="sort">
                                <option value="latest" <?= $sort === "latest" ? "selected" : "" ?>>Latest First</option>
                                <option value="oldest" <?= $sort === "oldest" ? "selected" : "" ?>>Oldest First</option>
                                <option value="student_az" <?= $sort === "student_az" ? "selected" : "" ?>>Student: A → Z</option>
                                <option value="student_za" <?= $sort === "student_za" ? "selected" : "" ?>>Student: Z → A</option>
                                <option value="subject_az" <?= $sort === "subject_az" ? "selected" : "" ?>>Subject: A → Z</option>
                                <option value="subject_za" <?= $sort === "subject_za" ? "selected" : "" ?>>Subject: Z → A</option>
                            </select>
                        </div>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                        <a href="feedback.php" class="btn btn-reset">Reset</a>
                    </div>
                </form>
            </div>

            <div class="table-box">
                <div class="table-wrapper">
                    <?php if (!empty($feedbackRows)): ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student</th>
                                    <th>College</th>
                                    <th>Semester</th>
                                    <th>Subject / Course</th>
                                    <th>Feedback</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($feedbackRows as $index => $fb): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td>
                                            <span class="student-name"><?= e($fb["student_name"] ?? "Unknown Student") ?></span>
                                            <span class="student-email"><?= e($fb["roll_no"] ?? "-") ?> • <?= e($fb["student_email"] ?? "-") ?></span>
                                        </td>
                                        <td><?= e($fb["college_name"] ?? "-") ?></td>
                                        <td><span class="semester"><?= e($fb["student_semester"] ?? "Unknown") ?></span></td>
                                        <td>
                                            <span class="subject-name"><?= e($fb["subject_name"] ?? "Unknown Subject / Course") ?></span>
                                            <?php if (!empty($fb["category"])): ?>
                                                <span class="muted"><?= e($fb["category"]) ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td><div class="feedback-text"><?= nl2br(e($fb["feedback_text"] ?? "")) ?></div></td>
                                        <td><span class="date"><?= date("d M Y, h:i A", strtotime($fb["created_at"])) ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <div class="empty">
                            <div class="empty-icon">📭</div>
                            <strong>No feedback found</strong>
                            <p>Try changing your filters or search.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>
</div>
</body>
</html>
