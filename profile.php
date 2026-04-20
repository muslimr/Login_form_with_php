<?php
session_start();
include "db.php";

if(!isset($_SESSION['id'])){
    header("Location: index.php");
}

$id = $_SESSION['id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card p-4 shadow">

<h3>User Profile</h3>

<p><b>First Name:</b> <?php echo $user['first_name']; ?></p>
<p><b>Last Name:</b> <?php echo $user['last_name']; ?></p>
<p><b>Username:</b> <?php echo $user['username']; ?></p>
<p><b>Department:</b> <?php echo $user['department']; ?></p>
<p><b>Gender:</b> <?php echo $user['gender']; ?></p>
<p><b>Hobbies:</b> <?php echo $user['hobbies']; ?></p>
<p><b>Other Info:</b> <?php echo $user['others']; ?></p>

<a href="dashboard.php" class="btn btn-secondary mt-3">Back</a>

</div>
</div>

</body>
</html>