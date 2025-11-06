<?php
include 'header.php';

?>
<div id="main-content">
    <h2>All Records</h2>
    <table cellpadding="7px">
        <thead>
        <th>Id</th>
        <th>Name</th>
        <th>Address</th>
        <th>Class</th>
        <th>Phone</th>
        <th>Image</th>
        <th>Action</th>
        </thead>
        <tbody>
            <?php
            include 'connection.php';

            $sql= "SELECT * FROM student JOIN class ON student.class_id=class.id ORDER BY class_id DESC";
            $result = mysqli_query($conn,$sql);
            while ($data = mysqli_fetch_assoc($result)) {
             
            ?>
            <tr>
                <td><?php echo $data['id']; ?></td>
                <td><?php echo $data['name']; ?></td>
                <td><?php echo $data['address']; ?></td>
                <td><?php echo $data['classname']; ?></td>
                <td><?php echo $data['phone']; ?></td>
                <td><img src="uploads/<?php echo $data['image']; ?>" height="100px" width="200px"></td>
                <td>
                    <a href='edit.php?id=<?php echo $data['id']; ?>'>Edit</a>
                    <a href='delete-inline.php?id=<?php echo $data['id']; ?>'>Delete</a>
                </td>
            </tr>
        <?php } ?>
           
        </tbody>
    </table>
</div>
</div>
</body>
</html>
