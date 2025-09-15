<?php
require 'config.php';
require_login();

$errors = [];
$name = $age = $grade = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // sanitize inputs
    $name = trim($_POST['name'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $grade = trim($_POST['grade'] ?? '');

    // validation
    if ($name === '' || $age === '' || $grade === '') {
        $errors[] = "All fields are required.";
    }
    if (!ctype_digit($age)) {
        $errors[] = "Age must be a number.";
    }

    if (empty($errors)) {
        $stmt = $mysqli->prepare("INSERT INTO students (name, age, grade) VALUES (?, ?, ?)");
        $stmt->bind_param('sis', $name, $age, $grade);
        if ($stmt->execute()) {
            write_log("add_student: '{$_SESSION['username']}' added student '$name' (age $age, grade $grade).");
            header('Location: index.php');
            exit;
        } else {
            $errors[] = "Failed to add student.";
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Add Student</title></head>
<body>
<p><a href="index.php">Back to list</a></p>
<h2>Add Student</h2>
<?php foreach ($errors as $err): ?>
    <div style="color:red;"><?php echo e($err); ?></div>
<?php endforeach; ?>
<form method="post" action="add_student.php">
    <label>Name:<br><input name="name" value="<?php echo e($name); ?>" required></label><br><br>
    <label>Age:<br><input name="age" value="<?php echo e($age); ?>" required></label><br><br>
    <label>Grade:<br><input name="grade" value="<?php echo e($grade); ?>" required></label><br><br>
    <button type="submit">Add</button>
</form>
</body>
</html>
