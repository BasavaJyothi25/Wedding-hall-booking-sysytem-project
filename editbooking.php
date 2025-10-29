<?php
// Database connection
include 'dbconfig.php';
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get booking ID from URL
$booking_id = $_GET['id'];

// Fetch booking details from the database
$sql = "SELECT * FROM booking WHERE id='$booking_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Fetch the booking details
    $row = $result->fetch_assoc();
} else {
    echo "No booking found with ID: $booking_id";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the updated details from the form
    $fdate = $_POST['fdate'];
    $tdate = $_POST['tdate'];
    $ftime = $_POST['ftime'];
    $ttime = $_POST['ttime'];
    $descript = $_POST['descript'];
    

    // Update the booking details in the database
    $update_sql = "UPDATE booking SET fdate='$fdate', tdate='$tdate', ftime='$ftime', ttime='$ttime', descript='$descript' WHERE id='$booking_id'";

    if ($conn->query($update_sql) === TRUE) {
        echo "Booking updated successfully.";
                echo "<meta http-equiv='refresh' content='0;managebookings.php'/>";

        exit();
    } else {
        echo "Error updating booking: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Booking</title>
        <link rel="stylesheet" href="styles.css">

</head>
<body>
            <?php include 'adminheader.php'; ?>

    <div class="container">
        <h3>Edit Booking</h3>
        <form action="" method="POST">
            <label for="fdate">From Date:</label>
            <input type="text" id="fdate" name="fdate" value="<?php echo $row['fdate']; ?>" required>

            <label for="tdate">To Date:</label>
            <input type="text" id="tdate" name="tdate" value="<?php echo $row['tdate']; ?>" required>

            <label for="ftime">From Time:</label>
            <input type="text" id="ftime" name="ftime" value="<?php echo $row['ftime']; ?>" required>

            <label for="ttime">To Time:</label>
            <input type="text" id="ttime" name="ttime" value="<?php echo $row['ttime']; ?>" required>

            <label for="descript">Description:</label>
            <input type="text" id="descript" name="descript" value="><?php echo $row['descript']; ?>" required>

            

            <input type="submit" value="Update Booking">
        </form>
    </div>
</body>
</html>
