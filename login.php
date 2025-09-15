<?php
require 'config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = "All fields are required.";
    } else {
        $stmt = $mysqli->prepare("SELECT id, password FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $stmt->bind_result($id, $hash);
        if ($stmt->fetch()) {
            if (password_verify($password, $hash)) {
                // login success
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $username;
                // set cookie for last login time
                setcookie('last_login', date('Y-m-d H:i:s'), time() + (30*24*60*60)); // 30 days
                write_log("login: user '$username' logged in.");
                header('Location: index.php');
                exit;
            } else {
                $errors[] = "Wrong username or password.";
                write_log("login_failed: username '$username'.");
            }
        } else {
            $errors[] = "Wrong username or password.";
            write_log("login_failed: username '$username'.");
        }
        $stmt->close();
    }
}
$registered = isset($_GET['registered']);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login</title></head>
<body>
<h2>Login</h2>
<?php if ($registered): ?><div style="color:green;">Registration successful. Please login.</div><?php endif; ?>
<?php foreach ($errors as $err): ?>
    <div style="color:red;"><?php echo e($err); ?></div>
<?php endforeach; ?>
<form method="post" action="login.php">
    <label>Username:<br><input name="username" required></label><br><br>
    <label>Password:<br><input type="password" name="password" required></label><br><br>
    <button type="submit">Login</button>
</form>
<p>No account? <a href="register.php">Register</a></p>
</body>
</html>
