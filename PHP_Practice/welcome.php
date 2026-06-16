<?php
session_start();
if(!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true){
    header("Location: login.php");
    exit;
}

if(isset($_SESSION["visit_count"])){
    $_SESSION["visit_count"]++;
}
else{
    $_SESSION["visit_count"]=1;
}

$username=$_SESSION["username"];
$visit_count=$_SESSION["visit_count"];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
</head>
<body>
    <h1>Welcome, <?php echo $username; ?>!</h1>
    <p>You have visited this page <?php echo $visit_count; ?> times.</p>
    <p>Refresh page to see the count increase.</p>
    <a href="welcome.php">Refresh</a>

    <br>
    <a href="logout.php">Logout</a> 
    <a href="view.php">View Students</a>
</body>
</html>