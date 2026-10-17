<?php
session_start();
if (!isset($_SESSION['admin_login'])) {
    header("Location: ../home.html");
    exit();
}
include_once('../code/function.php');

$msg = "";
$form_type = isset($_GET['type']) ? $_GET['type'] : 'faculty';

if (!in_array($form_type, array('faculty','course','activity'))) {
    $form_type = 'faculty';
}

$table = $form_type;
$conn = connections();

if (!$conn) die("Database connection failed.");

if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);
    if ($delete_id > 0) {
        $result = deleteData($table, "id = :id", array(":id" => $delete_id));
        if ($result) {
            header("Location: manage.php?type=".$form_type);
            exit();
        }
        $msg = '<p style="color:red;background:#f8d7da;padding:10px;border-radius:4px;">Failed to Delete Record!</p>';
    }
}

try {
    $result = $conn->query("SELECT * FROM $table ORDER BY id DESC");
    $rows = $result->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database Error: ".$e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Manage <?php echo ucfirst($form_type); ?> - Kamla Nehru College for Women</title>
<link rel="stylesheet" href="../static/css/style.css">
</head>
<body>

<div class="top-bar">
    <img src="../static/image/logo.jpg" alt="College Logo" class="logo">
    <h1 class="college-name">
        <span class="college-color">Kamla Nehru College for Women</span>,
        <span class="phagwara-color">Phagwara</span>
    </h1>
    <div class="phone-number">Phone: +91-7814533315</div>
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
    <a href="dashboard.php" class="nav-link">Dashboard</a>
    <a href="../backend/index.php" class="nav-link">Login</a>
</nav>

<div class="manage-main-container">
<div class="manage-container">
<?php echo $msg; ?>

<div class="manage-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <h2>Manage <?php echo ucfirst($form_type); ?><?php echo $form_type == 'faculty' ? ' Members' : ($form_type == 'course' ? 's' : 's'); ?></h2>
    <a href="add.php?type=<?php echo $form_type; ?>" class="submit-btn" style="text-decoration:none;padding:10px 20px;">
        Add New <?php echo ucfirst($form_type); ?>
    </a>
</div>

<?php if ($form_type == 'faculty'): ?>

<table class="manage-table">
<thead><tr><th>ID</th><th>Name</th><th>Department</th><th>Designation</th><th>Qualification</th><th>Phone</th><th>Update</th><th>Delete</th></tr></thead>
<tbody>
<?php if (count($rows) > 0): foreach ($rows as $row): ?>
<tr>
<td><?php echo htmlspecialchars($row['id']); ?></td>
<td><?php echo htmlspecialchars($row['name']); ?></td>
<td><?php echo htmlspecialchars($row['department']); ?></td>
<td><?php echo htmlspecialchars($row['designation']); ?></td>
<td><?php echo htmlspecialchars($row['qualification']); ?></td>
<td><?php echo htmlspecialchars($row['phno']); ?></td>
<td><a href="update.php?type=faculty&id=<?php echo $row['id']; ?>" class="action-btn edit-btn">Update</a></td>
<td><a href="manage.php?type=faculty&delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this faculty?')" class="action-btn delete-btn">Delete</a></td>
</tr>
<?php endforeach; else: ?>
<tr><td colspan="8" style="text-align:center;">No Faculty Found</td></tr>
<?php endif; ?>
</tbody>
</table>

<?php elseif ($form_type == 'course'): ?>

<table class="manage-table">
<thead><tr><th>ID</th><th>Course Name</th><th>Duration</th><th>Semesters</th><th>Update</th><th>Delete</th></tr></thead>
<tbody>
<?php if (count($rows) > 0): foreach ($rows as $row): ?>
<tr>
<td><?php echo htmlspecialchars($row['id']); ?></td>
<td><?php echo htmlspecialchars($row['course_name']); ?></td>
<td><?php echo htmlspecialchars($row['duration']); ?> Years</td>
<td><?php echo htmlspecialchars($row['semesters']); ?></td>
<td><a href="update.php?type=course&id=<?php echo $row['id']; ?>" class="action-btn edit-btn">Update</a></td>
<td><a href="manage.php?type=course&delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this course?')" class="action-btn delete-btn">Delete</a></td>
</tr>
<?php endforeach; else: ?>
<tr><td colspan="6" style="text-align:center;">No Courses Found</td></tr>
<?php endif; ?>
</tbody>
</table>

<?php else: ?>

<table class="manage-table">
<thead><tr><th>ID</th><th>Activity Title</th><th>Date</th><th>Description</th><th>Update</th><th>Delete</th></tr></thead>
<tbody>
<?php if (count($rows) > 0): foreach ($rows as $row): ?>
<tr>
<td><?php echo htmlspecialchars($row['id']); ?></td>
<td><?php echo htmlspecialchars($row['activity_title']); ?></td>
<td><?php echo htmlspecialchars($row['activity_date']); ?></td>
<td><?php echo htmlspecialchars($row['description']); ?></td>
<td><a href="update.php?type=activity&id=<?php echo $row['id']; ?>" class="action-btn edit-btn">Update</a></td>
<td><a href="manage.php?type=activity&delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this activity?')" class="action-btn delete-btn">Delete</a></td>
</tr>
<?php endforeach; else: ?>
<tr><td colspan="6" style="text-align:center;">No Activities Found</td></tr>
<?php endif; ?>
</tbody>
</table>

<?php endif; ?>
</div>
</div>

<footer>
<p>&copy; 2026 Kamla Nehru College for Women. All Rights Reserved.</p>
</footer>

</body>
</html>
