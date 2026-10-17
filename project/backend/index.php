<?php 
session_start(); 
include_once('../code/function.php'); 

$msg = ""; 

if (isset($_POST['flag']) && $_POST['flag'] == "login") { 
    $phone = $_POST['phone']; 
    $password = $_POST['password']; 

    $adminPhone = "7717778178"; 
    $adminPassword = "123456";


    if ($phone == $adminPhone && $password == $adminPassword) { 
        $_SESSION['admin_login'] = true; 
        $_SESSION['admin_phone'] = $phone;
        
         $loginData = [
            'phone' => $phone,
            'password' => $password 
        ];
        insertData('login', $loginData);
        header("Location: dashboard.php"); 
        exit(); 
    } else { 
        $msg = "<p style='color:red; font-weight:bold;'> Invalid Phone Number or Password! </p>"; 
    } 
} 
?> 

<html> 
<head> 
    <meta charset="UTF-8"> 
    <title>Admin Login - Kamla Nehru College for Women</title> 
    <link rel="stylesheet" href="../static/css/style.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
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
        <a href="#" class="nav-link">Infrastructure</a>
        <a href="../code/register.php" class="nav-link">Register</a>
        <a href="../backend/index.php" class="nav-link">Login</a>
    </nav>

    <div class="register-main-container"> 
        <div class="form-container"> 
            <h2>Admin Login</h2> 
            <div class="msg"> 
                <?php echo $msg; ?> 
            </div> 
            <form action="" method="POST"> 
                <div class="form-group"> 
                    <label>Phone Number</label> 
                    <input type="tel" name="phone" pattern="[0-9]{10}" placeholder="Enter phone number" required > 
                </div> 
                <div class="form-group"> 
                    <label>Password</label> 
                    <input type="password" name="password" placeholder="Enter password" required > 
                </div> 
                <input type="hidden" name="flag" value="login"> 
                
                <div class="btn-container">
                    <button type="submit" class="submit-btn">Login</button> 
                </div>
            </form> 
        </div> 
    </div>

    <footer>
        <p>&copy; 2026 Kamla Nehru College for Women. All Rights Reserved.</p>
    </footer>

</body> 
</html>