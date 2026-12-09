<?php

/* =========================================================
   SECURITY HEADERS & SESSION HARDENING
========================================================= */

if (!headers_sent()) {
    header("X-Frame-Options: SAMEORIGIN");
    header("X-Content-Type-Options: nosniff");
    header("Referrer-Policy: strict-origin-when-cross-origin");
    header("X-XSS-Protection: 1; mode=block");
}

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        $isHttps = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";

        ini_set("session.use_strict_mode", "1");
        ini_set("session.cookie_httponly", "1");

        session_set_cookie_params([
            "lifetime" => 0,
            "path"     => "/",
            "domain"   => "",
            "secure"   => $isHttps,
            "httponly" => true,
            "samesite" => "Lax",
        ]);

        session_start();
    }
}

/* =========================================================
   CSRF PROTECTION
========================================================= */

function csrf_token(): string
{
    start_secure_session();

    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

function csrf_field(): string
{
    $token = htmlspecialchars(csrf_token(), ENT_QUOTES, "UTF-8");
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

function verify_csrf(): bool
{
    start_secure_session();

    $sessionToken = $_SESSION["csrf_token"] ?? "";
    $postToken    = $_POST["csrf_token"] ?? "";

    if (!is_string($sessionToken) || !is_string($postToken) || $sessionToken === "" || $postToken === "") {
        return false;
    }

    return hash_equals($sessionToken, $postToken);
}

/* =========================================================
   AUTH GUARDS & OUTPUT ESCAPING
========================================================= */

function require_student(): void
{
    start_secure_session();

    if (!isset($_SESSION["student_id"])) {
        header("Location: login.php");
        exit;
    }
}

function require_admin(): void
{
    start_secure_session();

    if (!isset($_SESSION["admin_id"])) {
        header("Location: login.php");
        exit;
    }
}

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ""), ENT_QUOTES, "UTF-8");
}

/* =========================================================
   SHARED COLLEGE LIST
========================================================= */

function get_colleges(): array
{
    return [
        "Government Engineering College",
        "National Institute of Technology",
        "St. Xavier's College of Science & Technology",
        "Delhi Technological University",
        "Vellore Institute of Technology",
        "PSG College of Technology",
        "R.V. College of Engineering",
        "Loyola College of Arts & Science",
        "Christ University",
        "Other",
    ];
}
