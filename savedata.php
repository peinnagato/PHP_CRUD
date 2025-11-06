<?php

$name = $_POST['sname'];
$address = $_POST['saddress'];
$class = $_POST['class'];
$phone = $_POST['sphone'];


$targetDir = "uploads/"; // Folder to store images
$targetFile = $targetDir . basename($_FILES["image"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
$tmp_name = $_FILES["image"]["name"];

if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.<br>";
    } else {
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            echo "The file " . htmlspecialchars(basename($_FILES["image"]["name"])) . " has been uploaded.<br>";
        } else {
            echo "Sorry, there was an error uploading your file.<br>";
        }
    }

    include('connection.php');
    $sql = "INSERT INTO student (name,address,phone,class_id,image) VALUES('$name','$address','$phone','$class','$tmp_name')";
    $result = mysqli_query($conn,$sql);
    if($result > 0) {
        
    	header("Location: index.php");
    }else {
    	echo "data insert failed";
    }

?>

C:\xampp\htdocs\crud_html\uploads\PBS_1703.jpg