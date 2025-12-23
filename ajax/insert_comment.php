<?php

include 'connection.php';

if (isset($_POST['comment']) && $_POST['comment'] != '') {

    $comment = $_POST['comment'];
    

    $sql = "INSERT INTO comments (message) VALUES ('$comment')";
    mysqli_query($conn, $sql);

} else {
    echo "Comment is empty or not received";
    die;
}
?>
