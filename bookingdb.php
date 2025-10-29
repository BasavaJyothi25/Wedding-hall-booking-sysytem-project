<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['username'];
    $fdate = $_POST['fdate'];
    $tdate = $_POST['tdate'];
    $ftime = $_POST['ftime'];
    $ttime = $_POST['ttime'];
    $descript = $_POST['descript'];
    $hallname = $_POST['hallname'];

    include 'dbconfig.php';

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Check for overlapping bookings
    $checkOverlapSql = "SELECT * FROM booking 
                        WHERE hallname = '$hallname' 
                        AND fdate <= '$tdate' 
                        AND tdate >= '$fdate' 
                        AND ftime < '$ttime'
                        AND ttime > '$ftime'";

    $result = $conn->query($checkOverlapSql);

    if ($result->num_rows > 0) {
        // Booking conflict detected
        echo "<script>alert('Error: The hall is already booked for the selected date and time.')</script>";
        echo "<meta http-equiv='refresh' content='0;managebookings.php'/>";
    } else {
        // No conflict, proceed with booking
        $sql = "INSERT INTO booking (id, fdate, tdate, ftime, ttime, descript, hallname, username) 
                VALUES (null, '$fdate', '$tdate', '$ftime', '$ttime', '$descript', '$hallname', '$name')";

        if ($conn->query($sql) === TRUE) {
           echo "<script>alert('Hall Booked Successfully')</script>";
                echo "<meta http-equiv='refresh' content='0;adminheader.php'/>";        } 
        else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }

    $conn->close();
} else {
    echo "Invalid request method.";
}
?>
