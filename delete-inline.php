<?php 

$id = $_GET['id'];
 
 include('connection.php');

 $sql = "DELETE FROM student WHERE id = {$id}";
 $result = mysqli_query($conn,$sql) or die("Query Failed");

 header("Location: index.php");

 mysql_close();
?>