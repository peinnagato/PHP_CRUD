<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "crud";

$conn = mysqli_connect($servername,$username,$password,$database) or die ("Connection failed".mysqli_connect_error());
?>