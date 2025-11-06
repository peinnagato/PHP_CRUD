 <?php
            include 'connection.php';

            $sql = "SELECT COUNT(*) AS total_students FROM student";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($result);
            echo "Total Students: " . $row['total_students'];


            $sql = "SELECT AVG(marks) AS avg_marks FROM student";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($result);
            echo "Average Marks: " . $row['avg_marks'];


            $sql = "SELECT SUM(marks) AS total_marks FROM student";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($result);
            echo "Total Marks: " . $row['total_marks'];


            $sql = "SELECT class.classname, COUNT(student.id) AS total_students
                    FROM class
                    JOIN student ON student.class_id = class.id
                    GROUP BY class.classname
                    ";
            $result = mysqli_query($conn, $sql);
            $row = mysqli_fetch_assoc($result);
           while ($row = mysqli_fetch_assoc($result)) {
            echo $row['classname'] . " - " . $row['total_students'] . "<br>";
            }


            $sql = "SELECT class, AVG(marks) AS avg_marks 
                FROM student 
                GROUP BY class 
                ORDER BY avg_marks DESC";
                $result = mysqli_query($conn, $sql);

                while ($row = mysqli_fetch_assoc($result)) {
            echo "Class: " . $row['class'] . " - Avg Marks: " . $row['avg_marks'] . "<br>";
                }


            
             
            ?>