<?php
session_start();
include "db.php";

$user = $_POST['username'];
$pass = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s", $user);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $row = $result->fetch_assoc();

    if (password_verify($pass, $row['password'])) {
        $_SESSION['user'] = $row['username'];
        $_SESSION['id'] = $row['id'];
        header("Location: dashboard.php");
        exit();
    } else {
        echo "Wrong Password";
    }

} else {
    echo "User Not Found";
}
?>