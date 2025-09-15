<?php
require 'config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';

    if ($username === '' || $password === '' || $password2 === '') {
        $errors[] = "All fields are required.";
    } elseif ($password !== $password2) {
        $errors[] = "Passwords do not match.";
    } else {
        // check username exists
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = "Username already taken.";
        } else {
            // create user
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $mysqli->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $ins->bind_param('ss', $username, $hash);
            if ($ins->execute()) {
                write_log("register: user '$username' registered.");
                header('Location: login.php?registered=1');
                exit;
            } else {
                $errors[] = "Registration failed. Try again.";
            }
        }
        $stmt->close();
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Register</title></head>
<body>
<h2>Register</h2>
<?php foreach ($errors as $err): ?>
    <div style="color:red;"><?php echo e($err); ?></div>
<?php endforeach; ?>
<form method="post" action="register.php">
    <label>Username:<br><input name="username" required></label><br><br>
    <label>Password:<br><input type="password" name="password" required></label><br><br>
    <label>Confirm Password:<br><input type="password" name="password2" required></label><br><br>
    <button type="submit">Register</button>
</form>
<p>Already have account? <a href="login.php">Login</a></p>
</body>
</html>
