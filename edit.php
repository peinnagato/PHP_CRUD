<?php include 'header.php'; 

?>



<div id="main-content">
    <h2>Update Record</h2>
    <?php
    include('connection.php');

    $id = $_GET['id'];
    $sql = "SELECT * FROM student WHERE id ={$id}";
    $result = mysqli_query($conn,$sql);
    $row = mysqli_fetch_assoc($result);

    ?>
    <form class="post-form" action="updatedata.php" method="post" enctype="multipart/form-data">
      <div class="form-group">
          <label>Name</label>
          <input type="hidden" name="sid" value="<?php echo $row['id']; ?>"/>
          <input type="text" name="sname" value="<?php echo $row['name']; ?>"/>
      </div>
      <div class="form-group">
          <label>Address</label>
          <input type="text" name="saddress" value="<?php echo $row['address']; ?>"/>
      </div>
      <div class="form-group">
          <label>Class</label>
          <select name="class">
                <option value="" selected disabled>Select Class</option>
                <?php
                include 'connection.php';

                $sql= "SELECT * FROM class";
                $result = mysqli_query($conn,$sql);
                while ($data = mysqli_fetch_assoc($result)) {
                ?>
                <option value="<?php echo $data['id'];?>"> <?php echo $data['classname'];?></option>
               
            <?php
            }
            ?>
            </select>
      </div>
      <div class="form-group">
          <label>Phone</label>
          <input type="text" name="sphone" value="<?php echo $row['phone']; ?>"/>
      </div>
      <div class="form-group">
            <label>Image</label>
            <input type="file" name="image" />
        </div>
      <input class="submit" type="submit" value="Update"/>
    </form>
</div>
</div>
</body>
</html>
