<?php
require_once "../config/security.php";
start_secure_session();

if (isset($_SESSION["student_id"])) {
    header("Location: dashboard.php");
    exit;
}

require_once "../config/db.php";

$colleges = get_colleges();
$semesters = [
    "Semester 1",
    "Semester 2",
    "Semester 3",
    "Semester 4",
    "Semester 5",
    "Semester 6",
];

$message = "";
$message_type = "";

$name         = "";
$email        = "";
$roll_no      = "";
$semester     = "";
$college_name = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name             = trim($_POST["name"] ?? "");
    $email            = trim($_POST["email"] ?? "");
    $roll_no          = trim($_POST["roll_no"] ?? "");
    $semester         = trim($_POST["semester"] ?? "");
    $college_name     = trim($_POST["college_name"] ?? "");
    $password         = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (!verify_csrf()) {
        $message = "Invalid security token. Please refresh and try again.";
        $message_type = "error";
    } elseif (
        $name === "" ||
        $email === "" ||
        $roll_no === "" ||
        $semester === "" ||
        $college_name === "" ||
        $password === ""
    ) {
        $message = "Please fill in all required fields.";
        $message_type = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $message_type = "error";
    } elseif (!in_array($semester, $semesters, true)) {
        $message = "Please select a valid semester.";
        $message_type = "error";
    } elseif (!in_array($college_name, $colleges, true)) {
        $message = "Please select a valid college from the list.";
        $message_type = "error";
    } elseif (strlen($password) < 6) {
        $message = "Password must contain at least 6 characters.";
        $message_type = "error";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match.";
        $message_type = "error";
    } else {
        $check = $conn->prepare("SELECT id FROM students WHERE email = ? OR roll_no = ?");
        if ($check) {
            $check->bind_param("ss", $email, $roll_no);
            $check->execute();
            $result = $check->get_result();

            if ($result && $result->num_rows > 0) {
                $message = "Email or Roll Number is already registered.";
                $message_type = "error";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $conn->prepare(
                    "INSERT INTO students (name, email, password, roll_no, semester, college_name)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );

                if ($stmt) {
                    $stmt->bind_param("ssssss", $name, $email, $hashed_password, $roll_no, $semester, $college_name);

                    if ($stmt->execute()) {
                        $message = "Registration successful! You can now login.";
                        $message_type = "success";
                        $name = $email = $roll_no = $semester = $college_name = "";
                    } else {
                        $message = "Something went wrong. Please try again.";
                        $message_type = "error";
                    }

                    $stmt->close();
                } else {
                    $message = "Database error. Please try again.";
                    $message_type = "error";
                }
            }

            $check->close();
        } else {
            $message = "Database error. Please try again.";
            $message_type = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | Student Feedback System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body>
<div class="auth-page">

    <div class="auth-left">
        <a href="../index.php" class="brand">
            <div class="brand-icon">SF</div>
            <div>
                <strong>Student</strong>
                <span>Feedback System</span>
            </div>
        </a>

        <div class="left-content">
            <span class="eyebrow">STUDENT PORTAL</span>
            <h1>Your voice can <span>make a difference.</span></h1>
            <p>Create your account and start sharing meaningful feedback about your learning experience.</p>

            <div class="benefits">
                <div><b>✓</b> Easy feedback submission</div>
                <div><b>✓</b> Secure student account</div>
                <div><b>✓</b> View your feedback history</div>
            </div>
        </div>

        <div class="left-footer">© 2026 Student Feedback System</div>
    </div>

    <div class="auth-right">
        <div class="auth-card">
            <div class="mobile-brand">
                <div class="brand-icon">SF</div>
            </div>

            <span class="form-label">CREATE ACCOUNT</span>
            <h2>Join the platform</h2>
            <p class="form-subtitle">Enter your details to create your student account.</p>

            <?php if ($message !== ""): ?>
                <div class="alert <?= e($message_type) ?>"><?= e($message) ?></div>
            <?php endif; ?>

            <form method="POST">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="<?= e($name) ?>"
                        placeholder="Enter your full name"
                        required
                    >
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= e($email) ?>"
                            placeholder="you@example.com"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="roll_no">Roll Number</label>
                        <input
                            type="text"
                            id="roll_no"
                            name="roll_no"
                            value="<?= e($roll_no) ?>"
                            placeholder="Enter roll number"
                            required
                        >
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="semester">Semester</label>
                        <select id="semester" name="semester" required>
                            <option value="">Select semester</option>
                            <?php foreach ($semesters as $sem): ?>
                                <option value="<?= e($sem) ?>" <?= $semester === $sem ? "selected" : "" ?>>
                                    <?= e($sem) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="college_name">College Name</label>
                        <select id="college_name" name="college_name" required>
                            <option value="">Select college</option>
                            <?php foreach ($colleges as $col): ?>
                                <option value="<?= e($col) ?>" <?= $college_name === $col ? "selected" : "" ?>>
                                    <?= e($col) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimum 6 characters"
                            minlength="6"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            placeholder="confirm password"
                            minlength="6"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    Create Account <span>→</span>
                </button>
            </form>

            <div class="auth-switch">
                Already have an account? <a href="login.php">Sign in</a>
            </div>

            <a href="../index.php" class="back-home">← Back to Home</a>
        </div>
    </div>
</div>
</body>
</html>
