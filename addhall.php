<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Hall</title>
        <link rel="stylesheet" href="styles.css">

</head>
<body>        
<?php include 'adminheader.php'; ?>

    <div class="container">

        <h3>Add New Hall</h3>
        <form action="addhalldb.php" method="POST">
            
            <label for="name">Hall Name:</label>
            <input type="text" id="name" name="name" required><br>
            
            <label for="address">Address:</label>
            <input type="text" id="address" name="address" required><br>
          
            
            <label for="capacity">Capacity:</label>
            <input type="number" id="capacity" name="capacity" required><br>
            
            <label for="description">Description:</label>
            <input type="text" id="description" name="description" required><br>
            
            <label for="phno">Contact details:</label>
            <input type="text" id="phno" name="phno" required><br>
            <button type="submit" name="add_hall">Add hall</button><br></br>
        </form>

    </div>
        <?php include 'footer.php'; ?>
    </body>
</html>
