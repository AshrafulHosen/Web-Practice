<?php
require_once "db.php";
if(isset($_POST["update"])){
    $update_id=$_POST["id"];
    $name=$_POST["name"];
    $roll=$_POST["roll"];
    $dept=$_POST["dept"];

    $update_query="UPDATE students SET name='$name', roll='$roll', dept='$dept' where id=$update_id";
    $result=mysqli_query($connection,$update_query);

    if($result){
        header("Location: view.php");
    }
    else{
        echo "failed to update student";
    }

}
else{
    header("Location: view.php");
}

mysqli_close($connection);
?>