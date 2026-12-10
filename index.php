<?php
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Feedback System</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- ================= NAVBAR ================= -->

<header class="navbar">

    <div class="nav-container">

        <a href="index.php" class="logo">
            <div class="logo-icon">
                <span>SF</span>
            </div>

            <div class="logo-text">
                <strong>Student</strong>
                <span>Feedback System</span>
            </div>
        </a>

        <nav class="nav-links">
            <a href="#home">Home</a>
            <a href="#features">Features</a>
            <a href="#how-it-works">How It Works</a>
            <a href="#about">About</a>
        </nav>

        <div class="nav-buttons">
            <a href="student/login.php" class="login-btn">
                Student Login
            </a>

            <a href="admin/login.php" class="admin-btn">
                Admin Portal
                <span>→</span>
            </a>
        </div>

    </div>

</header>


<!-- ================= HERO ================= -->

<section class="hero" id="home">

    <div class="hero-container">

        <div class="hero-content">

            <div class="hero-badge">
                <span class="pulse"></span>
                Smart • Secure • Student-Centered
            </div>

            <h1>
                Your Voice.
                <span>Our Improvement.</span>
            </h1>

            <p>
                A modern platform designed to make student feedback
                simple, meaningful and actionable.
            </p>

            <div class="hero-buttons">

                <a href="student/login.php" class="primary-btn">
                    Give Your Feedback
                    <span>→</span>
                </a>

                <a href="#how-it-works" class="secondary-btn">
                    How It Works
                </a>

            </div>

            <div class="hero-trust">

                <div class="avatars">
                    <div class="avatar">S</div>
                    <div class="avatar">A</div>
                    <div class="avatar">R</div>
                    <div class="avatar">+</div>
                </div>

                <div>
                    <strong>Student Powered</strong>
                    <small>Every response helps improve education</small>
                </div>

            </div>

        </div>


        <!-- HERO DASHBOARD CARD -->

        <div class="hero-dashboard">

            <div class="dashboard-window">

                <div class="window-top">

                    <div class="window-dots">
                        <i></i>
                        <i></i>
                        <i></i>
                    </div>

                    <span>Feedback Dashboard</span>

                    <div class="window-status">
                        ● Live
                    </div>

                </div>


                <div class="dashboard-body">

                    <div class="mini-sidebar">

                        <div class="mini-logo">SF</div>

                        <div class="mini-nav active">⌂</div>
                        <div class="mini-nav">▣</div>
                        <div class="mini-nav">★</div>
                        <div class="mini-nav">◉</div>

                    </div>


                    <div class="mini-content">

                        <div class="mini-header">
                            <div>
                                <small>Overview</small>
                                <h3>Feedback Analytics</h3>
                            </div>

                            <div class="mini-date">
                                This Semester ▾
                            </div>
                        </div>


                        <div class="stat-grid">

                            <div class="mini-card">
                                <small>Total Responses</small>
                                <strong>1,284</strong>
                                <span class="positive">↑ 12.5%</span>
                            </div>

                            <div class="mini-card">
                                <small>Active Subjects</small>
                                <strong>13+</strong>
                                <span class="positive">↑ All Semesters</span>
                            </div>

                            <div class="mini-card">
                                <small>Students</small>
                                <strong>842</strong>
                                <span class="positive">↑ 8.2%</span>
                            </div>

                        </div>


                        <div class="chart-card">

                            <div class="chart-title">
                                <strong>Feedback Overview</strong>
                                <span>Last 6 months</span>
                            </div>

                            <div class="fake-chart">

                                <div class="chart-bars">
                                    <i style="height:35%"></i>
                                    <i style="height:48%"></i>
                                    <i style="height:42%"></i>
                                    <i style="height:65%"></i>
                                    <i style="height:78%"></i>
                                    <i style="height:92%"></i>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- ================= STATS ================= -->

<section class="stats-section">

    <div class="stats-container">

        <div class="stat-item">
            <strong>100%</strong>
            <span>Digital Feedback</span>
        </div>

        <div class="stat-item">
            <strong>24/7</strong>
            <span>System Availability</span>
        </div>

        <div class="stat-item">
            <strong>Secure</strong>
            <span>Student Data</span>
        </div>

        <div class="stat-item">
            <strong>Real-Time</strong>
            <span>Analytics</span>
        </div>

    </div>

</section>


<!-- ================= FEATURES ================= -->

<section class="features-section" id="features">

    <div class="section-heading">

        <span>POWERFUL FEATURES</span>

        <h2>
            Everything you need for
            <strong>better feedback.</strong>
        </h2>

        <p>
            A complete feedback management platform designed
            for students, faculty and administrators.
        </p>

    </div>


    <div class="features-grid">

        <div class="feature-card">

            <div class="feature-icon blue">
                ★
            </div>

            <h3>Easy Feedback</h3>

            <p>
                Students can quickly submit meaningful
                subject and course feedback through a simple interface.
            </p>

            <a href="#how-it-works">Learn more →</a>

        </div>


        <div class="feature-card">

            <div class="feature-icon purple">
                ◉
            </div>

            <h3>Smart Analytics</h3>

            <p>
                Turn feedback into useful insights with
                interactive charts and statistics.
            </p>

            <a href="#about">Explore analytics →</a>

        </div>


        <div class="feature-card">

            <div class="feature-icon green">
                ✓
            </div>

            <h3>Secure System</h3>

            <p>
                Student accounts and feedback are protected
                with secure authentication and CSRF protection.
            </p>

            <a href="student/register.php">Create account →</a>

        </div>


        <div class="feature-card">

            <div class="feature-icon orange">
                ⚡
            </div>

            <h3>Real-Time Management</h3>

            <p>
                Administrators can manage students, subjects / courses,
                and feedback from one dashboard.
            </p>

            <a href="admin/login.php">Admin portal →</a>

        </div>

    </div>

</section>


<!-- ================= HOW IT WORKS ================= -->

<section class="how-section" id="how-it-works">

    <div class="section-heading">

        <span>SIMPLE PROCESS</span>

        <h2>
            Feedback made
            <strong>simple.</strong>
        </h2>

        <p>
            Students can complete the entire process in just a few steps.
        </p>

    </div>


    <div class="steps-container">

        <div class="step">

            <div class="step-number">01</div>

            <div>
                <h3>Register / Login</h3>
                <p>
                    Create your student account or securely sign in.
                </p>
            </div>

        </div>


        <div class="step">

            <div class="step-number">02</div>

            <div>
                <h3>Select Subject</h3>
                <p>
                    Choose the subject and faculty you want to review.
                </p>
            </div>

        </div>


        <div class="step">

            <div class="step-number">03</div>

            <div>
                <h3>Share Feedback</h3>
                <p>
                    Share your experience and help improve the learning experience.
                </p>
            </div>

        </div>


        <div class="step">

            <div class="step-number">04</div>

            <div>
                <h3>Make an Impact</h3>
                <p>
                    Your feedback helps improve the learning experience.
                </p>
            </div>

        </div>

    </div>

</section>


<!-- ================= ABOUT ================= -->

<section class="about-section" id="about">

    <div class="about-container">

        <div class="about-content">

            <span>ABOUT THE PLATFORM</span>

            <h2>
                Building a better
                <strong>learning experience.</strong>
            </h2>

            <p>
                The Student Feedback System provides an organized
                digital platform where students can share their
                academic experiences and administrators can use
                feedback to identify opportunities for improvement.
            </p>

            <div class="about-points">

                <div>
                    <span>✓</span>
                    Student-friendly interface
                </div>

                <div>
                    <span>✓</span>
                    Centralized feedback management
                </div>

                <div>
                    <span>✓</span>
                    Data-driven analytics
                </div>

                <div>
                    <span>✓</span>
                    Secure authentication
                </div>

            </div>

        </div>


        <div class="about-card">

            <div class="quote-icon">“</div>

            <p>
                Every student's opinion can contribute
                to a better educational environment.
            </p>

            <div class="quote-line"></div>

            <small>
                Student Feedback System
            </small>

        </div>

    </div>

</section>


<!-- ================= CTA ================= -->

<section class="cta-section">

    <div class="cta-container">

        <div>

            <span>READY TO GET STARTED?</span>

            <h2>
                Your feedback
                <strong>matters.</strong>
            </h2>

            <p>
                Share your experience and help create
                a better learning environment.
            </p>

        </div>

        <a href="student/login.php" class="cta-button">
            Give Feedback →
        </a>

    </div>

</section>


<!-- ================= FOOTER ================= -->

<footer>

    <div class="footer-container">

        <div class="footer-brand">

            <div class="logo">
                <div class="logo-icon">
                    <span>SF</span>
                </div>

                <div class="logo-text">
                    <strong>Student</strong>
                    <span>Feedback System</span>
                </div>
            </div>

            <p>
                A modern platform for meaningful
                student feedback and educational improvement.
            </p>

        </div>


        <div class="footer-column">

            <h4>Platform</h4>

            <a href="#features">Features</a>
            <a href="#how-it-works">How It Works</a>
            <a href="#about">About</a>

        </div>


        <div class="footer-column">

            <h4>Account</h4>

            <a href="student/login.php">Student Login</a>
            <a href="student/register.php">Register</a>
            <a href="admin/login.php">Admin Portal</a>

        </div>


        <div class="footer-column">

            <h4>Support</h4>

            <a href="student/login.php">Help Center</a>
            <a href="#about">About Platform</a>
            <a href="student/register.php">Get Started</a>

        </div>

    </div>


    <div class="footer-bottom">

        <span>
            © 2026 Student Feedback System
        </span>

        <span>
            Designed for better education.
        </span>

    </div>

</footer>


</body>
</html>