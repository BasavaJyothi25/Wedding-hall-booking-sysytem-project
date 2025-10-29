 <?php include 'header.php'; ?>
<?php
$hallid=$_GET['id'];
 include 'dbconfig.php';
    $sql="SELECT * FROM hall WHERE id='$hallid';";
        $result=$conn->query($sql);
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $hallname=$row['name'];
            }
        }
?>
    <div class="container">

        <h3 align="center">Book a hall</h3>
        <form action="bookingdb.php" method="POST">
        
        <label for="username">Customer Name:</label>
        <input type="text" id="username" name="username" required><br>
        
        <label for="fdate">From Date:</label>
        <input type="text" id="fdate" name="fdate" required><br>
        
        <label for="tdate">To Date:</label>
        <input type="text" id="tdate" name="tdate" required><br>
        
        <label for="ftime">From Time:</label>
        <input type="text" id="ftime" name="ftime" required><br>
        
        <label for="ttime">To Time:</label>
        <input type="text" id="ttime" name="ttime" required><br>
        
        <label for="descript">Description:</label>
        <input type="text" id="descript" name="descript" required><br>
        
        <label for="hallid">Hall Name:</label>
        <input type="text" id="hallid" name="hallname" value="<?php echo $hallname;?>" required><br>
        <button type="submit" >Book hall</button><br></br>
    </form>
    </div>
    <?php        include 'footer.php';?>

