<?php
require_once "db.php";

if(!isset($_REQUEST["id"])){
    header("Location: view.php");
    exit;
}

$edit_id=$_REQUEST["id"];
$edit_query="select * from students where id=$edit_id";
$result=mysqli_query($connection,$edit_query);
$row=mysqli_fetch_assoc($result);
if(!$row){
   echo "student not found";
   exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
</head>
<body>
    <h2>Edit Student</h2>
    <form method="POST" action="update.php">
        <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
        <label>Name: </label>
        <input type="text" name="name" value="<?php echo $row["name"]; ?>" > <br>
        <label>Roll: </label>
        <input type="text" name="roll" value="<?php echo $row["roll"]; ?>" > <br>
        <label>Dept: </label>
        <input type="text" name="dept" value="<?php echo $row["dept"]; ?>" > <br>
        <input type="submit" name="update" value="Update">
    </form>
    <br>
    <a href="view.php">Cancel</a>

    <?php mysqli_close($connection); ?>
</body>
</html>