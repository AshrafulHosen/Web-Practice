<?php
require_once "db.php";

$last_student="";

if(isset($_COOKIE["last_student"])){
    $last_student = $_COOKIE["last_student"];
}

$message = "";

if(isset($_POST["submit"])){
    $name = $_POST["name"];
    $roll = $_POST["roll"];
    $dept = $_POST["dept"];

    $sql = "INSERT INTO students (name, roll, dept) VALUES ('$name', '$roll', '$dept')";
    
    $result = mysqli_query($connection, $sql);
    if($result){
        $message = "Student added successfully";
        setcookie("last_student",$name,time()+3600,"/");

        $lasrt_student = $name;
    }
    else{
        $message = "Failed to add student";
    }
}
mysqli_close($connection);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management</title>
</head>
<body>
    <h1>Student Management</h1>

    <?php if($last_student!=""): ?>
    <p>Last student: <?php echo $last_student; ?></p>
    <?php endif; ?>

    <?php if($message!=""): ?>
    <p><?php echo $message; ?></p>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <label>Full Name: </label>
        <input type="text" name="name" required> <br>
        <label>Roll: </label>
        <input type="text" name="roll" required> <br>
        <label>Dept: </label>
        <input type="text" name="dept" required> <br>
        <button type="submit" name="submit">Add Student</button>
    </form>

    <br>
    <a href="view.php">View Students</a>
    <a href="login.php">Login</a>

</body>
</html>

