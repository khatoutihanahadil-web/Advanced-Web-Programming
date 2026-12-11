
<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== 'prof') {
    header("Location: student.php");
    exit();
}

echo "Welcome Professor! You can manage your sessions.";
?>
