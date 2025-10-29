<?php include 'header.php'; ?>

    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h3>Admin Login</h3>
        <form action="adminlogindb.php" method="POST">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="login-button" name="login" >Login</button>
        </form>
    </div>
    <?php include 'footer.php'; ?>

</body>
</html>
