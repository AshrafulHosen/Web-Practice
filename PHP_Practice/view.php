<?php
require_once "db.php";
$query="select * from students";
$result=mysqli_query($connection,$query);

$count=mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students</title>
</head>
<body>
    <h1>
        View Students
    </h1>
    <a href="index.php">Register new student</a>
    <br> <br>

    <?php if($count>0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Roll</th>
                <th>Dept</th>
                <th>Operation</th>
            </tr>
            <?php 
             while($row=mysqli_fetch_assoc($result)):
            ?>
            <tr>
                <td> <?php echo $row["id"]; ?> </td>
                <td> <?php echo $row["name"]; ?> </td>
                <td> <?php echo $row["roll"]; ?> </td>
                <td> <?php echo $row["dept"]; ?> </td>
                <td> <a href="edit.php?id= <?php echo $row["id"]; ?>">Update</a>
                     <a href="delete.php?id= <?php echo $row["id"]; ?>" onclik="return confirm('Delete this student?')">Delete</a> 
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No student found.</p>
    <?php endif; ?> 
    
<? mysqli_close($connection);

</body>
</html>