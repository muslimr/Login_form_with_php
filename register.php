<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
<h2>Register</h2>

<form method="POST">

<input type="text" name="first_name" placeholder="First Name" required>
<input type="text" name="last_name" placeholder="Last Name" required>
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>

<select name="department">
    <option>Computer Science</option>
    <option>IT</option>
</select>

<p>Gender:</p>
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female

<p>Hobbies:</p>
<input type="checkbox" name="hobbies[]" value="Reading"> Reading
<input type="checkbox" name="hobbies[]" value="Sports"> Sports

<textarea name="others" placeholder="Others"></textarea>

<br>
<button class="login-btn" name="register">Register</button>
</form>

<?php
if(isset($_POST['register'])){

include "db.php";

$first = $_POST['first_name'];
$last = $_POST['last_name'];
$user = $_POST['username'];
$pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
$dept = $_POST['department'];
$gender = $_POST['gender'];

$hobbies = "";
if(isset($_POST['hobbies'])){
    $hobbies = implode(",", $_POST['hobbies']);
}

$others = $_POST['others'];

$stmt = $conn->prepare("INSERT INTO users 
(first_name,last_name,username,password,department,gender,hobbies,others)
VALUES (?,?,?,?,?,?,?,?)");

$stmt->bind_param("ssssssss",$first,$last,$user,$pass,$dept,$gender,$hobbies,$others);

if($stmt->execute()){
    echo "<p style='color:green;'>Registered Successfully</p>";
} else {
    echo "<p style='color:red;'>Error</p>";
}
}
?>

<p><a href="index.php">Back to Login</a></p>
</div>

</body>
</html>