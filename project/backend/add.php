<?php
session_start();

if (!isset($_SESSION['admin_login'])) {
    header("Location: ../home.html");
    exit();
}

include_once('../code/function.php');

$msg = "";
$form_type = isset($_GET['type']) ? $_GET['type'] : (isset($_POST['form_type_hidden']) ? $_POST['form_type_hidden'] : 'faculty');

if (isset($_POST['flag']) && $_POST['flag'] == "submit") {
    
    if (isset($_POST['add_faculty_btn'])) {
        $data = array(
            "name"          => $_POST['faculty_name'],
            "department"    => $_POST['department'],
            "designation"   => $_POST['desgination_name'],
            "qualification" => $_POST['qualification_name'],
            "phno"          => $_POST['phone']
        );
        
        $result = insertData("faculty", $data);
        if ($result) {
            $msg = "<p style='color:green; font-weight:bold; text-align:center; background:#d4edda; padding:10px; border-radius:4px; border:1px solid #c3e6cb; margin-bottom:20px;'>Faculty Added Successfully!</p>";
        } else {
            $msg = "<p style='color:red; font-weight:bold; text-align:center; background:#f8d7da; padding:10px; border-radius:4px; border:1px solid #f5c6cb; margin-bottom:20px;'>Failed to Add Faculty!</p>";
        }
    }

    if (isset($_POST['add_course_btn'])) {
        $data = array(
            "course_name" => $_POST['course_name'],
            "duration" => $_POST['duration'],
            "semesters" => $_POST['semesters']
        );
        
        $result = insertData("course", $data);
        if ($result) {
            $msg = "<p style='color:green; font-weight:bold; text-align:center; background:#d4edda; padding:10px; border-radius:4px; border:1px solid #c3e6cb; margin-bottom:20px;'>Course Added Successfully!</p>";
        } else {
            $msg = "<p style='color:red; font-weight:bold; text-align:center; background:#f8d7da; padding:10px; border-radius:4px; border:1px solid #f5c6cb; margin-bottom:20px;'>Failed to Add Course!</p>";
        }
    }

    if (isset($_POST['add_activity_btn'])) {
        $data = array(
            "activity_title" => $_POST['activity_title'],
            "activity_date" => $_POST['activity_date'],
            "description" => $_POST['description']
        );
        
        $result = insertData("activity", $data);
        if ($result) {
            $msg = "<p style='color:green; font-weight:bold; text-align:center; background:#d4edda; padding:10px; border-radius:4px; border:1px solid #c3e6cb; margin-bottom:20px;'>Activity Added Successfully!</p>";
        } else {
            $msg = "<p style='color:red; font-weight:bold; text-align:center; background:#f8d7da; padding:10px; border-radius:4px; border:1px solid #f5c6cb; margin-bottom:20px;'>Failed to Add Activity!</p>";
        }
    }
}
?>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add <?php echo ucfirst($form_type); ?> - Kamla Nehru College for Women</title>
    <link rel="stylesheet" type="text/css" href="../static/css/style.css">
    <link rel="stylesheet" href="https://cloudflare.com">
</head>
<body>

    <div class="top-bar">
        <img src="../static/image/logo.jpg" alt="College Logo" class="logo">
        <h1 class="college-name"><span class="college-color">Kamla Nehru College for Women</span>, <span class="phagwara-color">Phagwara</span></h1>
        <div class="phone-number"><i class="fa-solid fa-phone"></i> Phone: +91-7814533315</div>
    </div>

    <nav class="nav-links-container">
        <a href="../code/home.php" class="nav-link">Home</a>
        <a href="#" class="nav-link">About</a>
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
        <a href="dashboard.php" class="nav-link">Dashboard</a>
        <a href="../code/register.php" class="nav-link">Register</a>
        <a href="../backend/index.php" class="nav-link">Login</a> 
    </nav>

    <div class="add-main-container">
        <div class="add-container">
             
            <?php echo $msg; ?>

            <?php if ($form_type == 'faculty'): ?>
                <h2>Add New Faculty</h2>
                <form action="add.php" method="POST">
                    <input type="hidden" name="form_type_hidden" value="faculty">

                    <div class="form-group">
                        <label>Faculty Name:</label>
                        <input type="text" name="faculty_name" required placeholder="Enter Full Name">
                    </div>
                    <div class="form-group">
                        <label>Department:</label>
                        <select name="department" required>
                            <option value="" disabled selected>Select Department</option>
                            <option value="Computer Science">Computer Science</option>
                            <option value="Commerce">Commerce & Management</option>
                            <option value="Arts">Arts & Humanities</option>
                            <option value="Science">Science</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Designation:</label>
                        <input type="text" name="desgination_name" required placeholder="e.g. Assistant Professor, HOD">
                    </div>
                    <div class="form-group">
                        <label>Qualification:</label>
                        <input type="text" name="qualification_name" required placeholder="e.g. MCA, Ph.D.">
                    </div>
                     <div class="form-group">
                        <label>Phone Number:</label>
                        <input type="text" name="phone" required placeholder="Enter Phone Number">
                    </div>

                    <input type="hidden" name="flag" value="submit">

                    <div class="btn-container">
                        <button type="submit" name="add_faculty_btn" class="submit-btn">Save Faculty</button>
                    </div>
                </form>

            <?php elseif ($form_type == 'course'): ?>
                <h2>Add New Course</h2>
                <form action="add.php" method="POST">
                    <input type="hidden" name="form_type_hidden" value="course">

                    <div class="form-group">
                        <label>Course Name:</label>
                        <input type="text" name="course_name" required placeholder="e.g. BCA, B.Com, M.Sc">
                    </div>
                    <div class="form-group">
                        <label>Duration (in Years):</label>
                        <select name="duration" required>
                            <option value="1">1 Year</option>
                            <option value="2">2 Years</option>
                            <option value="3">3 Years</option>
                            <option value="4">4 Years</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Total Semesters:</label>
                        <input type="number" name="semesters" required placeholder="e.g. 6">
                    </div>

                    <input type="hidden" name="flag" value="submit">

                    <div class="btn-container">
                        <button type="submit" name="add_course_btn" class="submit-btn">Save Course</button>
                    </div>
                </form>

            <?php elseif ($form_type == 'activity'): ?>
                <h2>Add New Activity</h2>
                <form action="add.php" method="POST">
                    <input type="hidden" name="form_type_hidden" value="activity">

                    <div class="form-group">
                        <label>Activity Title:</label>
                        <input type="text" name="activity_title" required placeholder="e.g. Youth Festival, Sports Meet">
                    </div>
                    <div class="form-group">
                        <label>Date of Event:</label>
                        <input type="date" name="activity_date" required>
                    </div>
                    <div class="form-group">
                        <label>Description:</label>
                        <textarea name="description" placeholder="Enter activity details..."></textarea>
                    </div>

                    <input type="hidden" name="flag" value="submit">

                    <div class="btn-container">
                        <button type="submit" name="add_activity_btn" class="submit-btn">Save Activity</button>
                    </div>
                </form>
            <?php endif; ?>

        </div>
    </div>

    <footer>
        <p>&copy; 2026 Kamla Nehru College for Women. All Rights Reserved. </p>
    </footer>

</body>
</html>
