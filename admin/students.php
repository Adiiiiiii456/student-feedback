<?php
require_once "../config/security.php";
require_admin();
require_once "../config/db.php";

$search   = trim($_GET["search"] ?? "");
$semester = trim($_GET["semester"] ?? "");
$college  = trim($_GET["college"] ?? "");
$sort     = $_GET["sort"] ?? "created_at";
$order    = strtoupper($_GET["order"] ?? "DESC");

$allowedSorts = [
    "name"         => "name",
    "email"        => "email",
    "roll_no"      => "roll_no",
    "semester"     => "semester",
    "college_name" => "college_name",
    "created_at"   => "created_at",
];

if (!array_key_exists($sort, $allowedSorts)) {
    $sort = "created_at";
}
if ($order !== "ASC" && $order !== "DESC") {
    $order = "DESC";
}
$sortColumn = $allowedSorts[$sort];

$semesters = [];
$semesterResult = $conn->query("SELECT DISTINCT semester FROM students WHERE semester IS NOT NULL AND semester != '' ORDER BY semester ASC");
if ($semesterResult) {
    while ($row = $semesterResult->fetch_assoc()) {
        $semesters[] = $row["semester"];
    }
}

$colleges = [];
$collegeResult = $conn->query("SELECT DISTINCT college_name FROM students WHERE college_name IS NOT NULL AND college_name != '' ORDER BY college_name ASC");
if ($collegeResult) {
    while ($row = $collegeResult->fetch_assoc()) {
        $colleges[] = $row["college_name"];
    }
}

$sql    = "SELECT id, name, email, roll_no, semester, college_name, created_at FROM students WHERE 1=1";
$params = [];
$types  = "";

if ($search !== "") {
    $sql .= " AND (name LIKE ? OR email LIKE ? OR roll_no LIKE ? OR college_name LIKE ?)";
    $sv = "%" . $search . "%";
    array_push($params, $sv, $sv, $sv, $sv);
    $types .= "ssss";
}
if ($semester !== "") {
    $sql .= " AND semester = ?";
    $params[] = $semester;
    $types .= "s";
}
if ($college !== "") {
    $sql .= " AND college_name = ?";
    $params[] = $college;
    $types .= "s";
}

$sql .= " ORDER BY $sortColumn $order";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Database error.");
}
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$totalStudents = $result->num_rows;

function sortUrl(string $column): string
{
    $currentOrder = $_GET["order"] ?? "DESC";
    $newOrder = (($_GET["sort"] ?? "") === $column && strtoupper($currentOrder) === "ASC") ? "DESC" : "ASC";
    $params = $_GET;
    $params["sort"]  = $column;
    $params["order"] = $newOrder;
    return "?" . http_build_query($params);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students | Student Feedback System</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=20261128">
</head>
<body>
<div class="app-layout">

    <?php include "includes/sidebar.php"; ?>

    <main class="admin-main">
        <div class="container">

            <div class="mobile-admin-bar">
                <button type="button" class="mobile-admin-btn" id="openAdminSidebar" aria-label="Open menu">☰</button>
                <strong>Students</strong>
            </div>

            <div class="header">
                <div class="header-content">
                    <div class="header-text">
                        <h1>Manage Students</h1>
                        <p>Search, filter, and sort registered students by semester or college.</p>
                    </div>
                </div>
            </div>

            <div class="filter-box">
                <form method="GET" class="filter-form">
                    <div class="filter-grid">
                        <div class="field">
                            <label>Search Student</label>
                            <input type="text" name="search" placeholder="Name, email, roll no, college..." value="<?= e($search) ?>">
                        </div>

                        <div class="field">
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

                        <div class="field">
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

                        <div class="field">
                            <label>Sort By</label>
                            <select name="sort">
                                <option value="created_at" <?= $sort === "created_at" ? "selected" : "" ?>>Registration Date</option>
                                <option value="name" <?= $sort === "name" ? "selected" : "" ?>>Student Name</option>
                                <option value="roll_no" <?= $sort === "roll_no" ? "selected" : "" ?>>Roll Number</option>
                                <option value="semester" <?= $sort === "semester" ? "selected" : "" ?>>Semester</option>
                                <option value="college_name" <?= $sort === "college_name" ? "selected" : "" ?>>College Name</option>
                                <option value="email" <?= $sort === "email" ? "selected" : "" ?>>Email</option>
                            </select>
                        </div>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary">Apply</button>
                        <a href="students.php" class="btn btn-reset">Clear</a>
                    </div>
                </form>
            </div>

            <div class="table-card">
                <div class="table-header">
                    <h2>Student List</h2>
                    <span class="count"><?= $totalStudents ?> student(s)</span>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th><a href="<?= e(sortUrl('name')) ?>">Student Name<?= $sort === 'name' ? ($order === 'ASC' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a href="<?= e(sortUrl('email')) ?>">Email<?= $sort === 'email' ? ($order === 'ASC' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a href="<?= e(sortUrl('roll_no')) ?>">Roll Number<?= $sort === 'roll_no' ? ($order === 'ASC' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a href="<?= e(sortUrl('semester')) ?>">Semester<?= $sort === 'semester' ? ($order === 'ASC' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a href="<?= e(sortUrl('college_name')) ?>">College Name<?= $sort === 'college_name' ? ($order === 'ASC' ? ' ↑' : ' ↓') : '' ?></a></th>
                                <th><a href="<?= e(sortUrl('created_at')) ?>">Registered<?= $sort === 'created_at' ? ($order === 'ASC' ? ' ↑' : ' ↓') : '' ?></a></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php $number = 1; ?>
                                <?php while ($student = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $number++ ?></td>
                                        <td><span class="student-name"><?= e($student["name"]) ?></span></td>
                                        <td><?= e($student["email"]) ?></td>
                                        <td><span class="roll"><?= e($student["roll_no"]) ?></span></td>
                                        <td><span class="semester"><?= e($student["semester"]) ?></span></td>
                                        <td><?= e($student["college_name"] ?? "-") ?></td>
                                        <td><?= date("d M Y", strtotime($student["created_at"])) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="empty">No students found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>
</body>
</html>
