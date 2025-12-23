<?php
include 'connection.php';

$sql = "SELECT * FROM student 
        JOIN class ON student.class_id = class.id 
        ORDER BY class_id DESC";

$result = mysqli_query($conn, $sql);

$output = "";

while ($data = mysqli_fetch_assoc($result)) {
    $output .= "
    <tr>
        <td>{$data['id']}</td>
        <td>{$data['name']}</td>
        <td>{$data['address']}</td>
        <td>{$data['classname']}</td>
        <td>{$data['phone']}</td>
        <td>
            <a href='edit.php?id={$data['id']}'>Edit</a>
            <a href='delete-inline.php?id={$data['id']}'>Delete</a>
        </td>
    </tr>";
}

echo $output;
?>