<?php include 'header.php';?>
  
<body>
            <div class="table-container">

    <h3 align="center">View Bookings</h3>

    <table>
        <tr>
            <th>Hall name</th>
            <th>User Name</th>
            <th>From Date</th>
            <th>To Date</th>
            <th>From Time</th>
            <th>To Time</th>
        </tr>
        <?php
        include 'dbconfig.php';
    $sql="SELECT * FROM booking;";
        $result=$conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['hallname'] . "</td>";
                echo "<td>" . $row['username'] . "</td>";
                echo "<td>" . $row['fdate'] . "</td>";
                echo "<td>" . $row['tdate'] . "</td>";
                echo "<td>" . $row['ftime'] . "</td>";
                echo "<td>" . $row['ttime'] . "</td>";
                
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No bookings found</td></tr>";
        }
        ?>
    </table>
            </div>
    
                       <?php include 'footer.php'; ?>

</body>
</html>
