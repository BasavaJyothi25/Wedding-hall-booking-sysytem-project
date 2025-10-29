<?php
include 'dbconfig.php';

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get booking ID from URL
$booking_id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Delete the booking from the database
    $delete_sql = "DELETE FROM booking WHERE id='$booking_id'";

    if ($conn->query($delete_sql) === TRUE) {
                echo "<script>alert('Booking deleted successfully')</script>";
        echo "<meta http-equiv='refresh' content='0;managebookings.php'/>";
        exit();
    } else {
        echo "Error deleting booking: " . $conn->error;
    }
} else {
    // Fetch booking details from the database to confirm deletion
    $sql = "SELECT * FROM booking WHERE id='$booking_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Fetch the booking details
        $row = $result->fetch_assoc();
    } else {
        echo "No booking found with ID: $booking_id";
        exit();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Booking</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php include 'adminheader.php' ; ?>
    <div class="container1">
        <h2>Delete Booking</h2>
        <p class="message">Are you sure you want to delete the following booking?</p>
        <div>
            <p>Booking ID: <?php echo $row['id']; ?></p>
            <p>From Date: <?php echo $row['fdate']; ?></p>
            <p>To Date: <?php echo $row['tdate']; ?></p>
            <p>From Time: <?php echo $row['ftime']; ?></p>
            <p>To Time: <?php echo $row['ttime']; ?></p>
            <p>Description: <?php echo $row['descript']; ?></p>
        </div>
        <form action="" method="POST">
            <input type="submit" value="Confirm Delete">
        </form>
        <form action="bookingdb.php" method="get">
            <input type="submit" value="Cancel">
        </form>
    </div>
    <?php include 'footer.php' ; ?>

</body>
</html>
