<?php
require 'config.php';
require_login();

// fetch students
$result = $mysqli->query("SELECT id, name, age, grade FROM students ORDER BY id DESC");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Students</title></head>
<body>
<p>Logged in as: <strong><?php echo e($_SESSION['username']); ?></strong> |
    <a href="logout.php">Logout</a></p>

<?php if (isset($_COOKIE['last_login'])): ?>
    <div>Last login time (cookie): <?php echo e($_COOKIE['last_login']); ?></div>
<?php endif; ?>

<h2>Student List</h2>
<p><a href="add_student.php">Add New Student</a></p>
<table border="1" cellpadding="6" cellspacing="0">
    <thead><tr><th>ID</th><th>Name</th><th>Age</th><th>Grade</th><th>Actions</th></tr></thead>
    <tbody>
    <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo e($row['id']); ?></td>
            <td><?php echo e($row['name']); ?></td>
            <td><?php echo e($row['age']); ?></td>
            <td><?php echo e($row['grade']); ?></td>
            <td>
                <a href="edit_student.php?id=<?php echo e($row['id']); ?>">Edit</a> |
                <a href="delete_student.php?id=<?php echo e($row['id']); ?>" onclick="return confirm('Delete this student?');">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
</table>

<h3>Activity Log</h3>
<pre style="background:#f6f6f6;padding:10px;max-height:200px;overflow:auto;">
<?php
$logfile = LOG_FILE;
if (file_exists($logfile)) {
    echo e(implode('', array_slice(file($logfile), -50))); // show last ~50 lines
} else {
    echo "No logs yet.";
}
?>
</pre>

</body>
</html>
