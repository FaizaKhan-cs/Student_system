<?php
require 'config.php';
require_login();

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    // get student name for log
    $stmt = $mysqli->prepare("SELECT name FROM students WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($name);
    if ($stmt->fetch()) {
        $stmt->close();
        $del = $mysqli->prepare("DELETE FROM students WHERE id = ?");
        $del->bind_param('i', $id);
        if ($del->execute()) {
            write_log("delete_student: '{$_SESSION['username']}' deleted student id $id ('$name').");
        }
        $del->close();
    } else {
        $stmt->close();
    }
}
header('Location: index.php');
exit;
