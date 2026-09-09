<?php
session_start();

if (!isset($_SESSION['admin_login'])) {
    header("Location: ../home.html");
    exit();
}
?>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
</head>
<body>
<header>
    <h1>Kamla Nehru College for Women</h1>
    <p>Admin Dashboard</p>
</header>
<div class="dashboard">
    <div class="menu">
        <div class="menu-box">
            <h2>Faculty</h2>
            <a href="faculty/add.php">
                Add Faculty
            </a>
            <a href="faculty/manage.php">
                Manage Faculty
            </a>
        </div>
        <div class="menu-box">
            <h2>Course</h2>

            <a href="course/add.php">
                Add Course
            </a>

            <a href="course/manage.php">
                Manage Course
            </a>
        </div>
        <div class="menu-box">
            <h2>Activity</h2>
            <a href="activity/add.php">
                Add Activity
            </a>
            <a href="activity/manage.php">
                Manage Activity
            </a>
        </div>
    </div>
</div>
<footer>
    <p>
        &copy; 2026 Kamla Nehru College for Women.
        All Rights Reserved.
    </p>
    <a href="logout.php" style="color:white;">
        Logout
    </a>
</footer>
</body>
</html>