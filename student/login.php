<?php
require_once "../config/security.php";
start_secure_session();

if (isset($_SESSION["student_id"])) {
    header("Location: dashboard.php");
    exit;
}

require_once "../config/db.php";

$message = "";
$rememberedEmail = $_COOKIE["remember_student_email"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $remember = isset($_POST["remember"]);

    if (!verify_csrf()) {
        $message = "Invalid security token. Please refresh and try again.";
    } elseif ($email === "" || $password === "") {
        $message = "Please enter your email and password.";
    } else {
        $stmt = $conn->prepare(
            "SELECT id, name, email, password, roll_no, semester, college_name
             FROM students
             WHERE email = ?
             LIMIT 1"
        );

        if ($stmt) {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $student = $result->fetch_assoc();

                if (password_verify($password, $student["password"])) {
                    session_regenerate_id(true);

                    $_SESSION["student_id"]       = (int) $student["id"];
                    $_SESSION["student_name"]     = $student["name"];
                    $_SESSION["student_email"]    = $student["email"];
                    $_SESSION["student_roll_no"]  = $student["roll_no"];
                    $_SESSION["student_semester"] = $student["semester"];
                    $_SESSION["student_college"]  = $student["college_name"];

                    if ($remember) {
                        setcookie("remember_student_email", $student["email"], [
                            "expires"  => time() + (86400 * 30),
                            "path"     => "/",
                            "httponly" => true,
                            "samesite" => "Lax",
                        ]);
                    } else {
                        setcookie("remember_student_email", "", [
                            "expires"  => time() - 3600,
                            "path"     => "/",
                            "httponly" => true,
                            "samesite" => "Lax",
                        ]);
                    }

                    header("Location: dashboard.php");
                    exit;
                } else {
                    $message = "Invalid email or password.";
                }
            } else {
                $message = "Invalid email or password.";
            }

            $stmt->close();
        } else {
            $message = "Database error. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login | Student Feedback System</title>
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
            <span class="eyebrow">WELCOME BACK</span>
            <h1>Share your <span>voice.</span></h1>
            <p>Sign in to submit feedback, review your previous responses, and contribute to a better learning experience.</p>

            <div class="benefits">
                <div><b>✓</b> Secure student access</div>
                <div><b>✓</b> Submit subject / course feedback</div>
                <div><b>✓</b> Track your feedback history</div>
            </div>
        </div>

        <div class="left-footer">© 2026 Student Feedback System</div>
    </div>

    <div class="auth-right">
        <div class="auth-card">
            <div class="mobile-brand">
                <div class="brand-icon">SF</div>
            </div>

            <span class="form-label">STUDENT PORTAL</span>
            <h2>Welcome back</h2>
            <p class="form-subtitle">Sign in to continue to your student dashboard.</p>

            <?php if ($message !== ""): ?>
                <div class="alert error"><?= e($message) ?></div>
            <?php endif; ?>

            <div id="forgotNotice" class="alert success" style="display:none;">
                Please contact your college administrator to reset your student account password.
            </div>

            <form method="POST">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= e($_POST["email"] ?? $rememberedEmail) ?>"
                        placeholder="you@example.com"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="login-options">
                    <label class="remember">
                        <input type="checkbox" name="remember" <?= $rememberedEmail !== "" ? "checked" : "" ?>>
                        <span>Remember me</span>
                    </label>
                    <button type="button" onclick="toggleForgotNotice()" style="background:none;border:none;color:#2563eb;font-weight:600;font-size:10px;cursor:pointer;padding:0;">
                        Forgot password?
                    </button>
                </div>

                <button type="submit" class="submit-btn">
                    Sign In <span>→</span>
                </button>
            </form>

            <div class="auth-switch">
                Don't have an account? <a href="register.php">Create account</a>
            </div>

            <a href="../index.php" class="back-home">← Back to Home</a>
        </div>
    </div>
</div>

<script>
function toggleForgotNotice() {
    const el = document.getElementById("forgotNotice");
    if (el) {
        el.style.display = el.style.display === "none" ? "block" : "none";
    }
}
</script>
</body>
</html>
