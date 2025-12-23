<?php
include 'connection.php';

$sql = "SELECT * FROM comments ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo "<p><b>Comment:</b> {$row['message']}</p><hr>";
}
?>
