<?php
include 'header.php';

?>
<div id="main-content">
    <h2 id="header2">All Records</h2>
    <button onclick="fetchDatas()">Update</button>
    <table cellpadding="7px" id ="table">
        <thead>
        <th>Id</th>
        <th>Name</th>
        <th>Address</th>
        <th>Class</th>
        <th>Phone</th>
        <!-- <th>Image</th> -->
        <th>Action</th>
        </thead>
        <tbody id="tableData">
            <script>
                function fetchDatas() {
                var xhr = new XMLHttpRequest();
                xhr.open("GET", "fetch_student.php", true);
                xhr.onload = function () {
                if (this.status == 200) {
                document.getElementById("tableData").innerHTML = this.responseText;
            }
        };

        xhr.send();
    }

    window.onload = function () {
        fetchDatas();
    };

                </script>
        </tbody>
    </table>
</div>
</div>
<script type="text/javascript" src="dom.js"></script>
</body>
</html>
