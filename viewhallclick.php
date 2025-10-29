<?php
include 'dbconfig.php';

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get hall ID from URL
$hall_id = $_GET['id'];

// Fetch hall details from the database
$sql = "SELECT * FROM hall WHERE id='$hall_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Fetch the hall details
    $row = $result->fetch_assoc();
} else {
    echo "No hall found with ID: $hall_id";
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Hall</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="table-container">
        <h3>Hall Details</h3>
        <table>
            <tr>
                <th>Hall Name</th>
                <td><?php echo $row['name']; ?></td>
            </tr>
            <tr>
                <th>Address</th>
                <td><?php echo $row['address']; ?></td>
            </tr>
            <tr>
                <th>Capacity</th>
                <td><?php echo $row['capacity']; ?></td>
            </tr>
            <tr>
                <th>Description</th>
                <td><?php echo $row['description']; ?></td>
            </tr>
            <tr>
                <th>Contact Details</th>
                <td><?php echo $row['phno']; ?></td>
            </tr>
            <!-- Add more fields as necessary -->
        </table>
        <div class="booking-button-container">
            <button onclick="location.href='bookhall.php?id=<?php echo $hall_id; ?>'">Book</button>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>


