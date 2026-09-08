<?php
session_start();
include_once('../function.php');

$msg = "";

if (isset($_POST['flag']) && $_POST['flag'] == "login") {

    $phone = $_POST['phone'];
    $password = $_POST['password'];

    // Admin login details
    $adminPhone = "9876543210";
    $adminPassword = "12345";

    if ($phone == $adminPhone && $password == $adminPassword) {

        $_SESSION['admin_login'] = true;
        $_SESSION['admin_phone'] = $phone;

        header("Location: dashboard.php");
        exit();

    } else {

        $msg = "<p style='color:red; font-weight:bold;'>
                    Invalid Phone Number or Password!
                </p>";
    }
}
?>

<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>

</head>

<body>

<div class="login-container">

    <h2>Admin Login</h2>

    <div class="msg">
        <?php echo $msg; ?>
    </div>

    <form action="index.php" method="POST">

        <div class="form-group">
            <label>Phone Number</label>
            <input
                type="tel"
                name="phone"
                pattern="[0-9]{10}"
                placeholder="Enter phone number"
                required
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Enter password"
                required
            >
        </div>

        <input type="hidden" name="flag" value="login">

        <button type="submit">OK / Login</button>

    </form>

</div>

</body>
</html>