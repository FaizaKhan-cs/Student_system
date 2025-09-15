<?php
require 'config.php';
if (isset($_SESSION['username'])) {
    write_log("logout: user '{$_SESSION['username']}' logged out.");
}
session_unset();
session_destroy();
header('Location: login.php');
exit;
