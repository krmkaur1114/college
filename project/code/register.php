<?php
include_once('function.php');

$msg = "";

if (isset($_POST['flag']) && $_POST['flag'] == "submit") {
    $data = array(
        "name" => $_POST['name'],
        "class" => $_POST['class'],
        "address" => $_POST['address'],
        "phno" => $_POST['phone'],
        "email" => $_POST['email']
    );

    $result = insertData("registration", $data);

    if ($result) {
        $msg = "<p style='color:green; font-weight:bold;text-align:center;'>Registration Successfully Completed!</p>";
    } else {
        $msg = "<p style='color:red; font-weight:bold;text-align:center;'>Registration Failed!</p>";
    }
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <title>Registration Form</title>
    <link rel="stylesheet" href="../static/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body>

<div class="top-bar">
    <img src="../static/image/logo.jpg" alt="College Logo" class="logo">
    <h1 class="college-name"><span class="college-color">Kamla Nehru College for Women</span>, <span class="phagwara-color">Phagwara</span></h1>
    <div class="phone-number"><i class="fa-solid fa-phone"></i> Phone: +91-7814533315</div>
</div>

<nav class="nav-links-container">
    <a href="../code/home.php" class="nav-link">Home</a>
    <a href="../code/about.php" class="nav-link">About</a>
    <a href="#" class="nav-link">Academics</a>
        <div class="dropdown-menu">
            <a href="#">Courses Offered</a>
            <a href="#">Faculty Profiles</a>
            <a href="#">Academic Calendar</a>
            <a href="#">Syllabus</a>
            <a href="#">Admissions</a>
        </div>
    <a href="../code/infrastructure.php" class="nav-link">Infrastructure</a>
    <a href="../code/register.php" class="nav-link">Register</a>
    <a href="../backend/index.php" class="nav-link">Login</a>
</nav>

<div class="register-main-container">
    <div class="form-container">
        <h2>Student Registration</h2>

        <?php echo $msg; ?>

        <form action="register.php" method="POST">

            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Enter full name" required>
            </div>

            <div class="form-group">
                <label for="class">Select Class</label>
                <select id="class" name="class" required>
                    <option value="" disabled selected>--- Choose your course ---</option>
                    <option value="BCA">BCA (Bachelor of Computer Applications)</option>
                    <option value="B.Sc IT">B.Sc IT (Information Technology)</option>
                    <option value="B.Com">B.Com (Bachelor of Commerce)</option>
                    <option value="BBA">BBA (Bachelor of Business Administration)</option>
                    <option value="B.Sc Non-Med">B.Sc (Non-Medical)</option>
                    <option value="B.Sc Medical">B.Sc (Medical)</option>
                    <option value="B.Sc Biotech">B.Sc (Biotechnology)</option>
                    <option value="BA">B.A. (Bachelor of Arts)</option>
                    <option value="BA Honors">B.A. (Honors)</option>
                    <option value="B.Voc">B.Voc (Bachelor of Vocation)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" placeholder="Enter complete address" required></textarea>
            </div>

            <div class="form-group">
                <label for="phone">Phone No.</label>
                <input type="tel" id="phone" name="phone" pattern="[0-9]{10}" placeholder="10-digit mobile number" required>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="example@gmail.com" required>
            </div>

            <input type="hidden" name="flag" value="submit">

            <div class="btn-container">
                <button type="submit" class="submit-btn">Submit</button>
            </div>

        </form>
    </div>
</div>

<footer>
    <p>&copy; 2026 Kamla Nehru College for Women. All Rights Reserved.</p>
</footer>

</body>
</html>