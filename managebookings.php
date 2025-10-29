
<html>
    <head>
        <title> Manage bookings </title>
             <link rel="stylesheet" href="styles.css">
  
    </head>
    <body1>
             <?php include 'adminheader.php'; ?>
        <div class="table-container">

        <h3 align="center">Manage Bookings</h3>

    <table>
        <tr>
            <th>Booking ID</th>
            <th>Hall name</th>
            <th>User Name</th>
            <th>From Date</th>
            <th>To Date</th>
            <th>From Time</th>
            <th>To time</th>
            <th>Actions</th>
        </tr>
            <form action="managedb.php" method="POST">

        <?php
        include 'dbconfig.php';
    $sql="SELECT * FROM booking;";
        $result=$conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['hallname'] . "</td>";
                echo "<td>" . $row['username'] . "</td>";
                echo "<td>" . $row['fdate'] . "</td>";
                echo "<td>" . $row['tdate'] . "</td>";
                echo "<td>" . $row['ftime'] . "</td>";
                echo "<td>" . $row['ttime'] . "</td>";
                echo "<td>";
                echo "<a href='editbooking.php?id=" . $row['id'] . "'>Edit</a> | ";
                echo "<a href='delete.php?id=" . $row['id'] . "' onclick='return confirm(\"Are you sure you want to delete this booking?\")'>Delete</a>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No bookings found</td></tr>";
        }
        ?>
    </table>
        </div>

                       <?php include 'footer.php'; ?>
    </body1>
</html>