<?php
session_start();

if (!isset($_SESSION['admin_login'])) {
    header("Location: ../home.html");
    exit();
}

include_once('../code/function.php');

$msg = "";
$form_type = isset($_GET['type']) ? $_GET['type'] : 'faculty';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!in_array($form_type, array('faculty','course','activity'))) {
    $form_type = 'faculty';
}

$conn = connections();
$table = $form_type;

if (!$conn) {
    die("Database connection failed.");
}

if (isset($_POST['flag']) && $_POST['flag'] == 'update') {

    $update_id = intval($_POST['id_hidden']);

    if ($form_type == 'faculty') {
        $data = array(
            "name" => $_POST['faculty_name'],
            "department" => $_POST['department'],
            "designation" => $_POST['desgination_name'],
            "qualification" => $_POST['qualification_name'],
            "phno" => $_POST['phone']
        );
    } elseif ($form_type == 'course') {
        $data = array(
            "course_name" => $_POST['course_name'],
            "duration" => $_POST['duration'],
            "semesters" => $_POST['semesters']
        );
    } else {
        $data = array(
            "activity_title" => $_POST['activity_title'],
            "activity_date" => $_POST['activity_date'],
            "description" => $_POST['description']
        );
    }

    if (updateData($table, $data, "id = :id",
        array(":id" => $update_id))) {

        header("Location: manage.php?type=" . $form_type);
        exit();
    }

    $msg = "Failed to Update Record!";
}

$old_data = null;

if ($id > 0) {
    try {
        $stmt = $conn->prepare(
            "SELECT * FROM $table WHERE id = :id"
        );
        $stmt->execute(array(":id" => $id));
        $old_data = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $msg = "Database Error!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Update <?php echo ucfirst($form_type); ?></title>
    <link rel="stylesheet" href="../static/css/style.css">
</head>

<body>

<div class="top-bar">
    <img src="../static/image/logo.jpg"
         alt="College Logo" class="logo">

    <h1 class="college-name">
        <span class="college-color">
            Kamla Nehru College for Women
        </span>,
        <span class="phagwara-color">Phagwara</span>
    </h1>

    <div class="phone-number">
        Phone: +91-7814533315
    </div>
</div>

<nav class="nav-links-container">
    <a href="../code/home.php" class="nav-link">Home</a>
    <a href="dashboard.php" class="nav-link">Dashboard</a>
</nav>

<div class="add-main-container">
<div class="add-container">

<?php if ($msg): ?>
    <p style="color:red;text-align:center;">
        <?php echo $msg; ?>
    </p>
<?php endif; ?>


<?php if ($form_type == 'faculty' && $old_data): ?>

<h2>Update Faculty Member</h2>

<form action="update.php?type=faculty&id=<?php echo $id; ?>"
      method="POST">

    <input type="hidden" name="id_hidden"
           value="<?php echo $old_data['id']; ?>">

    <input type="hidden" name="flag" value="update">

    <div class="form-group">
        <label>Faculty Name:</label>
        <input type="text" name="faculty_name"
               value="<?php echo htmlspecialchars($old_data['name']); ?>"
               required>
    </div>

    <div class="form-group">
        <label>Department:</label>
        <select name="department" required>
            <option value="Computer Science"
                <?php if ($old_data['department']=='Computer Science')
                    echo 'selected'; ?>>
                Computer Science
            </option>

            <option value="Commerce"
                <?php if ($old_data['department']=='Commerce')
                    echo 'selected'; ?>>
                Commerce & Management
            </option>

            <option value="Arts"
                <?php if ($old_data['department']=='Arts')
                    echo 'selected'; ?>>
                Arts & Humanities
            </option>

            <option value="Science"
                <?php if ($old_data['department']=='Science')
                    echo 'selected'; ?>>
                Science
            </option>
        </select>
    </div>

    <div class="form-group">
        <label>Designation:</label>
        <input type="text" name="desgination_name"
               value="<?php echo htmlspecialchars($old_data['designation']); ?>"
               required>
    </div>

    <div class="form-group">
        <label>Qualification:</label>
        <input type="text" name="qualification_name"
               value="<?php echo htmlspecialchars($old_data['qualification']); ?>"
               required>
    </div>

    <div class="form-group">
        <label>Phone Number:</label>
        <input type="text" name="phone"
               value="<?php echo htmlspecialchars($old_data['phno']); ?>"
               required>
    </div>

    <div class="btn-container">
        <button type="submit"
                name="update_faculty_btn"
                class="submit-btn">
            Update Faculty
        </button>
    </div>
</form>


<?php elseif ($form_type == 'course' && $old_data): ?>

<h2>Update Course</h2>

<form action="update.php?type=course&id=<?php echo $id; ?>"
      method="POST">

    <input type="hidden" name="id_hidden"
           value="<?php echo $old_data['id']; ?>">

    <input type="hidden" name="flag" value="update">

    <div class="form-group">
        <label>Course Name:</label>
        <input type="text" name="course_name"
               value="<?php echo htmlspecialchars($old_data['course_name']); ?>"
               required>
    </div>

    <div class="form-group">
        <label>Duration:</label>
        <select name="duration" required>
            <?php for ($i=1; $i<=4; $i++): ?>
                <option value="<?php echo $i; ?>"
                    <?php if ($old_data['duration']==$i)
                        echo 'selected'; ?>>
                    <?php echo $i; ?> Year<?php echo $i>1?'s':''; ?>
                </option>
            <?php endfor; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Total Semesters:</label>
        <input type="number" name="semesters"
               value="<?php echo htmlspecialchars($old_data['semesters']); ?>"
               required>
    </div>

    <div class="btn-container">
        <button type="submit"
                name="update_course_btn"
                class="submit-btn">
            Update Course
        </button>
    </div>
</form>


<?php elseif ($form_type == 'activity' && $old_data): ?>

<h2>Update Activity</h2>

<form action="update.php?type=activity&id=<?php echo $id; ?>"
      method="POST">

    <input type="hidden" name="id_hidden"
           value="<?php echo $old_data['id']; ?>">

    <input type="hidden" name="flag" value="update">

    <div class="form-group">
        <label>Activity Title:</label>
        <input type="text" name="activity_title"
               value="<?php echo htmlspecialchars($old_data['activity_title']); ?>"
               required>
    </div>

    <div class="form-group">
        <label>Date of Event:</label>
        <input type="date" name="activity_date"
               value="<?php echo htmlspecialchars($old_data['activity_date']); ?>"
               required>
    </div>

    <div class="form-group">
        <label>Description:</label>
        <textarea name="description"
                  required><?php echo htmlspecialchars($old_data['description']); ?></textarea>
    </div>

    <div class="btn-container">
        <button type="submit"
                name="update_activity_btn"
                class="submit-btn">
            Update Activity
        </button>
    </div>
</form>


<?php else: ?>

<p style="text-align:center;color:red;font-weight:bold;">
    No record found to update.
</p>

<?php endif; ?>

</div>
</div>

<footer>
    <p>
        &copy; 2026 Kamla Nehru College for Women.
        All Rights Reserved.
    </p>
</footer>

</body>
</html>
