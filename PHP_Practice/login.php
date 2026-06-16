<?php
session_start();
 if(isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true){
    header("Location: welcome.php");
    exit;
 }
require_once "db.php";
$error="";
if(isset($_POST["submit"])){
    $username=$_POST["username"];
    $password=$_POST["password"];

    $query="select * from users where username='$username' and password='$password'";
    $result=mysqli_query($connection,$query);
    if(mysqli_num_rows($result) > 0){
        $user=mysqli_fetch_assoc($result);
        $_SESSION["logged_in"]=true;
        $_SESSION["username"]=$username;
        $_SESSION["id"]=$user["id"];
        $_SESSION["visit_count"]=0;

        header("Location: welcome.php");
        exit;
    }
    else{
        $error="Invalid username or password";
    }
}

mysqli_close($connection);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    <form method="post" action="login.php">
        <label for="username">Username:</label>
        <input type="text"  name="username" required>
        <br>
        <label for="password">Password:</label>
        <input type="password"  name="password" required>
        <br>
        <input type="submit" name="submit" value="Login">
    </form>
    <?php if($error!=""): ?>
        <p><?php echo $error; ?></p>
    <?php endif; ?>
</body>
</html>