<?php
require_once "db.php";

if(isset($_REQUEST["id"])){
    $del_id=$_REQUEST["id"];

    $del_query="DELETE from students where id=$del_id";
    $result=mysqli_query($connection,$del_query);

    if($result){
        header("Location: view.php");
    }
    else{
        echo "failed to delete student";
    }

}
else{
    header("Location: view.php");
}

mysqli_close($connection);
?>