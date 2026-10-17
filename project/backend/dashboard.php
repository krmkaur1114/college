<?php
session_start();

if (!isset($_SESSION['admin_login'])) {
    header("Location: ../home.html");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Kamla Nehru College for Women</title>
    <link rel="stylesheet" type="text/css" href="../static/css/style.css">
    <link rel="stylesheet" href="https://cloudflare.com">
</head>

<body>

    <div class="top-bar">
        <img src="../static/image/logo.jpg" alt="College Logo" class="logo">
        <h1 class="college-name">Kamla Nehru College for Women, Phagwara</h1>
        <div class="phone-number"><i class="fa-solid fa-phone"></i> Phone: +91-7814533315</div>
    </div>

    <nav class="nav-links-container">
        <a href="../code/home.php" class="nav-link">Home</a>
        <a href="../code/about.php" class="nav-link">About</a>
        
        <div class="dropdown">
            <a href="#" class="nav-link">Academics</a>

            <div class="dropdown-menu">
                <a href="#">Courses Offered</a>
                <a href="#">Faculty Profiles</a>
                <a href="#">Academic Calendar</a>
                <a href="#">Syllabus</a>
                <a href="#">Admissions</a>
            </div>
        </div>
        <a href="../code/infrastructure.php" class="nav-link">Infrastructure</a>
        <a href="../code/register.php" class="nav-link">Register</a>
        <a href="../backend/index.php" class="nav-link">Login</a> 
    </nav>

    <div class="dashboard">
        <div class="menu">
            <div class="menu-box">
                <h2>Faculty</h2>
                <a href="add.php?type=faculty">Add Faculty</a>
                <a href="manage.php?type=faculty">Manage Faculty</a>

            </div>
            <div class="menu-box">
                <h2>Course</h2>
                <a href="add.php?type=course">Add Course</a>
                <a href="manage.php?type=activity">Manage Activity</a>

            </div>
            <div class="menu-box">
                <h2>Activity</h2>
                <a href="add.php?type=activity">Add Activity</a>
                <a href="manage.php?type=activity">Manage Activity</a>

            </div>
        </div>

    </div>

    <footer>
        <p>&copy; 2026 Kamla Nehru College for Women. All Rights Reserved. </p>
    </footer>

</body>
</html>
