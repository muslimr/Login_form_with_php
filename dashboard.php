<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 shadow">
    <h2>Welcome, <?php echo $_SESSION['user']; ?> 🎉</h2>

    <a href="profile.php" class="btn btn-primary mt-3">View Profile</a>
    <a href="logout.php" class="btn btn-danger mt-3">Logout</a>
</div>

</div>

</body>
</html>