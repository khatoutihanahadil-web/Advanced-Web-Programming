
<?php
$conn = mysqli_connect("localhost", "root", "", "attendance");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM user_account WHERE username = ?";
$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if ($user = mysqli_fetch_assoc($result)) {

    if (password_verify($password, $user['password'])) {

        session_start();
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'student') {
            header("Location: student.php");
        } elseif ($user['role'] == 'prof') {
            header("Location: professor.php");
        } else {
            header("Location: admin.php");
        }

        exit();

    } else {
        echo "Incorrect password!";
    }

} else {
    echo "Username not found!";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
