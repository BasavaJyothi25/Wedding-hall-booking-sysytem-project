

<!DOCTYPE html>
<html>
<head>
    <title>View Halls</title>
</head>
<body>
      <?php include 'adminheader.php'; ?>
        <div class="table-container">

    <h3 align="center">Halls</h3>

    <table>
        <tr>
            <th>Name</th>
            <th>Capacity</th>
            <th>Location</th>
            <th>Description</th>
            <th>Contact</th>
            <th></th>
        </tr>
        <?php
        include 'dbconfig.php';
    $sql="SELECT * FROM hall;";
        $result=$conn->query($sql);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['name'] . "</td>";
                echo "<td>" . $row['capacity'] . "</td>";
                echo "<td>" . $row['address'] . "</td>";
                echo "<td>" . $row['description'] . "</td>";
                echo "<td>" . $row['phno'] . "</td>";


                echo "<td><a href='booking.php?id=" . $row['id'] . "'><input type=button value=Book /></a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No halls found</td></tr>";
        }
        ?>
    </table>
        </div>
                           <?php include 'footer.php'; ?>

</body>
</html>


