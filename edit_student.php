<?php
require 'config.php';
require_login();

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { header('Location: index.php'); exit; }

$errors = [];
// fetch current
$stmt = $mysqli->prepare("SELECT name, age, grade FROM students WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->bind_result($name, $age, $grade);
if (!$stmt->fetch()) {
    $stmt->close();
    header('Location: index.php');
    exit;
}
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $grade = trim($_POST['grade'] ?? '');

    if ($name === '' || $age === '' || $grade === '') {
        $errors[] = "All fields are required.";
    }
    if (!ctype_digit($age)) {
        $errors[] = "Age must be a number.";
    }

    if (empty($errors)) {
        $up = $mysqli->prepare("UPDATE students SET name = ?, age = ?, grade = ? WHERE id = ?");
        $up->bind_param('sisi', $name, $age, $grade, $id);
        if ($up->execute()) {
            write_log("update_student: '{$_SESSION['username']}' updated student id $id to '$name' (age $age, grade $grade).");
            header('Location: index.php');
            exit;
        } else {
            $errors[] = "Update failed.";
        }
        $up->close();
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Student</title></head>
<body>
<p><a href="index.php">Back to list</a></p>
<h2>Edit Student</h2>
<?php foreach ($errors as $err): ?>
    <div style="color:red;"><?php echo e($err); ?></div>
<?php endforeach; ?>
<form method="post" action="edit_student.php?id=<?php echo e($id); ?>">
    <label>Name:<br><input name="name" value="<?php echo e($name); ?>" required></label><br><br>
    <label>Age:<br><input name="age" value="<?php echo e($age); ?>" required></label><br><br>
    <label>Grade:<br><input name="grade" value="<?php echo e($grade); ?>" required></label><br><br>
    <button type="submit">Save</button>
</form>
</body>
</html>
