<?php
require_once "../config/security.php";
require_admin();
require_once "../config/db.php";

$successMessage = "";
$errorMessage   = "";

$semesters = [
    "Semester 1",
    "Semester 2",
    "Semester 3",
    "Semester 4",
    "Semester 5",
    "Semester 6",
];

$categories = [
    "Programming",
    "Web Development",
    "Database",
    "Data Science",
    "Networking",
    "IoT",
    "Computer Fundamentals",
    "Other",
];

/* =========================================================
   ADD SUBJECT / COURSE
========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_subject"])) {
    $subjectName = trim($_POST["subject_name"] ?? "");
    $semester    = trim($_POST["semester"] ?? "");
    $category    = trim($_POST["category"] ?? "");

    if (!verify_csrf()) {
        $errorMessage = "Invalid security token. Please refresh and try again.";
    } elseif ($subjectName === "" || $semester === "" || $category === "") {
        $errorMessage = "Please fill all fields.";
    } else {
        $checkStmt = $conn->prepare("SELECT id FROM subjects WHERE subject_name = ? AND semester = ?");
        if ($checkStmt) {
            $checkStmt->bind_param("ss", $subjectName, $semester);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();

            if ($checkResult && $checkResult->num_rows > 0) {
                $errorMessage = "This subject / course already exists for this semester.";
            } else {
                $insertStmt = $conn->prepare("INSERT INTO subjects (subject_name, semester, category) VALUES (?, ?, ?)");
                if ($insertStmt) {
                    $insertStmt->bind_param("sss", $subjectName, $semester, $category);
                    if ($insertStmt->execute()) {
                        $successMessage = "Subject / course added successfully.";
                    } else {
                        $errorMessage = "Unable to add subject / course.";
                    }
                    $insertStmt->close();
                } else {
                    $errorMessage = "Database error.";
                }
            }
            $checkStmt->close();
        } else {
            $errorMessage = "Database error.";
        }
    }
}

/* =========================================================
   DELETE SUBJECT / COURSE
========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_subject"])) {
    $subjectId = (int) ($_POST["subject_id"] ?? 0);

    if (!verify_csrf()) {
        $errorMessage = "Invalid security token. Please refresh and try again.";
    } elseif ($subjectId > 0) {
        $deleteStmt = $conn->prepare("DELETE FROM subjects WHERE id = ?");
        if ($deleteStmt) {
            $deleteStmt->bind_param("i", $subjectId);
            if ($deleteStmt->execute()) {
                $successMessage = "Subject / course deleted successfully.";
            } else {
                $errorMessage = "Unable to delete subject / course.";
            }
            $deleteStmt->close();
        } else {
            $errorMessage = "Database error.";
        }
    }
}

/* =========================================================
   EDIT SUBJECT / COURSE
========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["edit_subject"])) {
    $subjectId   = (int) ($_POST["subject_id"] ?? 0);
    $subjectName = trim($_POST["subject_name"] ?? "");
    $semester    = trim($_POST["semester"] ?? "");
    $category    = trim($_POST["category"] ?? "");

    if (!verify_csrf()) {
        $errorMessage = "Invalid security token. Please refresh and try again.";
    } elseif ($subjectId <= 0 || $subjectName === "" || $semester === "" || $category === "") {
        $errorMessage = "Please fill all fields.";
    } else {
        $updateStmt = $conn->prepare("UPDATE subjects SET subject_name = ?, semester = ?, category = ? WHERE id = ?");
        if ($updateStmt) {
            $updateStmt->bind_param("sssi", $subjectName, $semester, $category, $subjectId);
            if ($updateStmt->execute()) {
                $successMessage = "Subject / course updated successfully.";
            } else {
                $errorMessage = "Unable to update subject / course.";
            }
            $updateStmt->close();
        } else {
            $errorMessage = "Database error.";
        }
    }
}

/* =========================================================
   FILTERS & FETCH
========================================================= */

$search         = trim($_GET["search"] ?? "");
$filterSemester = trim($_GET["semester"] ?? "");
$filterCategory = trim($_GET["category"] ?? "");
$sort           = $_GET["sort"] ?? "newest";

switch ($sort) {
    case "name_asc":      $orderBy = "subject_name ASC"; break;
    case "name_desc":     $orderBy = "subject_name DESC"; break;
    case "semester_asc":  $orderBy = "semester ASC, subject_name ASC"; break;
    case "semester_desc": $orderBy = "semester DESC, subject_name ASC"; break;
    case "category_asc":  $orderBy = "category ASC, subject_name ASC"; break;
    case "oldest":        $orderBy = "created_at ASC"; break;
    default:              $orderBy = "created_at DESC"; break;
}

$subjects = [];
$sql      = "SELECT id, subject_name, semester, category, created_at FROM subjects WHERE 1 = 1";
$params   = [];
$types    = "";

if ($search !== "") {
    $sql .= " AND subject_name LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s";
}
if ($filterSemester !== "") {
    $sql .= " AND semester = ?";
    $params[] = $filterSemester;
    $types .= "s";
}
if ($filterCategory !== "") {
    $sql .= " AND category = ?";
    $params[] = $filterCategory;
    $types .= "s";
}

$sql .= " ORDER BY $orderBy";

$stmt = $conn->prepare($sql);
if ($stmt) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $subjects[] = $row;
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
    <title>Manage Subjects / Courses | Student Feedback System</title>
    <link rel="stylesheet" href="../assets/css/admin.css?v=20261128">
</head>
<body>
<div class="app-layout">

    <?php include "includes/sidebar.php"; ?>

    <main class="admin-main">
        <div class="container">

            <div class="mobile-admin-bar">
                <button type="button" class="mobile-admin-btn" id="openAdminSidebar" aria-label="Open menu">☰</button>
                <strong>Subjects / Courses</strong>
            </div>

            <div class="header">
                <div class="header-content">
                    <div class="header-text">
                        <h1>Manage Subjects &amp; Courses</h1>
                        <p>Add, organize, and manage subjects / courses by semester and category.</p>
                    </div>
                </div>
            </div>

            <?php if ($successMessage !== ""): ?>
                <div class="message success"><?= e($successMessage) ?></div>
            <?php endif; ?>

            <?php if ($errorMessage !== ""): ?>
                <div class="message error"><?= e($errorMessage) ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-title">Add New Subject / Course</div>

                <form method="POST">
                    <?= csrf_field() ?>

                    <div class="form-grid">
                        <div class="field">
                            <label for="add_subject_name">Subject / Course Name</label>
                            <input type="text" id="add_subject_name" name="subject_name" placeholder="Enter subject or course name" required>
                        </div>

                        <div class="field">
                            <label for="add_semester">Semester</label>
                            <select id="add_semester" name="semester" required>
                                <option value="">Select Semester</option>
                                <?php foreach ($semesters as $sem): ?>
                                    <option value="<?= e($sem) ?>"><?= e($sem) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="field">
                            <label for="add_category">Category</label>
                            <select id="add_category" name="category" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <button type="submit" name="add_subject" class="btn btn-primary">+ Add Subject / Course</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="card-title">Subject / Course List</div>

                <form method="GET">
                    <div class="filters">
                        <input type="text" name="search" placeholder="Search subject / course..." value="<?= e($search) ?>">

                        <select name="semester">
                            <option value="">All Semesters</option>
                            <?php foreach ($semesters as $sem): ?>
                                <option value="<?= e($sem) ?>" <?= $filterSemester === $sem ? "selected" : "" ?>>
                                    <?= e($sem) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <select name="category">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= e($cat) ?>" <?= $filterCategory === $cat ? "selected" : "" ?>>
                                    <?= e($cat) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <select name="sort">
                            <option value="newest" <?= $sort === "newest" ? "selected" : "" ?>>Newest</option>
                            <option value="oldest" <?= $sort === "oldest" ? "selected" : "" ?>>Oldest</option>
                            <option value="name_asc" <?= $sort === "name_asc" ? "selected" : "" ?>>Name A-Z</option>
                            <option value="name_desc" <?= $sort === "name_desc" ? "selected" : "" ?>>Name Z-A</option>
                            <option value="semester_asc" <?= $sort === "semester_asc" ? "selected" : "" ?>>Semester ↑</option>
                            <option value="semester_desc" <?= $sort === "semester_desc" ? "selected" : "" ?>>Semester ↓</option>
                            <option value="category_asc" <?= $sort === "category_asc" ? "selected" : "" ?>>Category A-Z</option>
                        </select>

                        <button type="submit" class="filter-button">Filter</button>
                        <a href="subjects.php" class="clear-button">Clear</a>
                    </div>
                </form>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Subject / Course</th>
                                <th>Semester</th>
                                <th>Category</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($subjects)): ?>
                                <tr>
                                    <td colspan="6" class="empty">No subjects / courses found.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($subjects as $subject): ?>
                                    <tr>
                                        <td><?= (int) $subject["id"] ?></td>
                                        <td><strong><?= e($subject["subject_name"]) ?></strong></td>
                                        <td><span class="badge"><?= e($subject["semester"]) ?></span></td>
                                        <td><span class="badge category-badge"><?= e($subject["category"] ?: "Other") ?></span></td>
                                        <td><?= date("d M Y", strtotime($subject["created_at"])) ?></td>
                                        <td>
                                            <div class="actions">
                                                <button
                                                    type="button"
                                                    class="action-btn edit-btn"
                                                    onclick="editSubject(
                                                        <?= (int) $subject['id'] ?>,
                                                        <?= e(json_encode($subject['subject_name'])) ?>,
                                                        <?= e(json_encode($subject['semester'])) ?>,
                                                        <?= e(json_encode($subject['category'])) ?>
                                                    )"
                                                >
                                                    Edit
                                                </button>

                                                <form method="POST" onsubmit="return confirm('Are you sure you want to delete this subject / course?');">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="subject_id" value="<?= (int) $subject['id'] ?>">
                                                    <button type="submit" name="delete_subject" class="action-btn delete-btn">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>

<div id="editModal" class="modal-backdrop" style="display:none;">
    <div class="modal-card">
        <h2>Edit Subject / Course</h2>
        <form method="POST">
            <?= csrf_field() ?>
            <input type="hidden" name="subject_id" id="editSubjectId">

            <div class="field">
                <label for="editSubjectName">Subject / Course Name</label>
                <input type="text" name="subject_name" id="editSubjectName" required>
            </div>

            <div class="field" style="margin-top:14px;">
                <label for="editSemester">Semester</label>
                <select name="semester" id="editSemester" required>
                    <?php foreach ($semesters as $sem): ?>
                        <option value="<?= e($sem) ?>"><?= e($sem) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field" style="margin-top:14px;">
                <label for="editCategory">Category</label>
                <select name="category" id="editCategory" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn btn-reset" onclick="closeEditModal()">Cancel</button>
                <button type="submit" name="edit_subject" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function editSubject(id, name, semester, category) {
    document.getElementById("editSubjectId").value = id;
    document.getElementById("editSubjectName").value = name;
    document.getElementById("editSemester").value = semester;
    document.getElementById("editCategory").value = category;
    document.getElementById("editModal").style.display = "flex";
}

function closeEditModal() {
    document.getElementById("editModal").style.display = "none";
}

window.addEventListener("click", function (event) {
    const modal = document.getElementById("editModal");
    if (event.target === modal) {
        closeEditModal();
    }
});
</script>
</body>
</html>
