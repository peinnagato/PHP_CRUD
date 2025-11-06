<?php



$id = $_POST['sid'];
$name = $_POST['sname'];
$address = $_POST['saddress'];
$class = $_POST['sclass'];
$phone = $_POST['sphone'];

include('connection.php');

if(!empty($_FILES['image']['name'])){
	// echo $_FILES['image']['name'];die;

	$sql = "SELECT image FROM student WHERE id = $id";
	$result = mysqli_query($conn,$sql) or die("Query Failed");
    $row = mysqli_fetch_assoc($result);
    $oldImage = "uploads/" . $row['image'];

    // New image upload
    $newImageName = $_FILES['image']['name'];
    $newImageTmp = $_FILES['image']['tmp_name'];
    $target = "uploads/" . $newImageName;

    // Delete old image
    if (file_exists($oldImage)) {
        unlink($oldImage);
    }

    // Move new image to uploads folder
    if (move_uploaded_file($newImageTmp, $target)) {
        // Update database record
        echo "✅ Image updated successfully!";
    } else {
        echo "❌ Failed to upload new image.";
    }
}


$sql = "UPDATE student SET name='$name', address='$address', class='$class', phone='$phone', image='$newImageName' WHERE id={$id}";
$result = mysqli_query($conn,$sql) or die('Query Failed');
    if($result > 0) {
        
    	header("Location: index.php");
    }else {
    	echo "data insert failed";
    }
?>