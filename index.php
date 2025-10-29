<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wedding Hall Booking System</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <h1>VENUE HUB</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="adminlogin.php">Admin Login</a></li>
                <li><a href="viewbookings.php">View Bookings</a></li>
            </ul>
        </nav>
    </header>

    <!-- About Section -->
    <section id="about">
        <div class="about-content">
            <h2>About Us</h2>
            <p>Welcome to the Wedding Hall Booking System, your one-stop solution for booking the perfect venue for your special day. Whether you’re planning a grand wedding or a small gathering, we have the ideal hall for you. Explore our selection of halls and find the one that fits your needs.</p>
        </div>
    </section>

    <!-- Halls Section -->
    <section id="halls">
        <h2>Our Halls</h2>
        <div class="halls-grid">
            <div class="hall-item" onclick="location.href='viewhallclick.php?id=1'">
                <img src="shubh2.jpg" alt="Royal Hall">
                <h3>SHUBHA MANGALA KALYANA MANDIRA</h3>
            </div>
            <div class="hall-item" onclick="location.href='viewhallclick.php?id=2'">
                <img src="mallesh.jpg" alt="Elegant Hall">
                <h3>MALLESH CONVENTIONAL HALL</h3>
            </div>
            <div class="hall-item" onclick="location.href='viewhallclick.php?id=3'">
                <img src="sarji.jpg" alt="Elegant Hall">
                <h3>SARJI CONVENTIONAL HALL</h3>
            </div>
            <div class="hall-item" onclick="location.href='viewhallclick.php?id=4'">
                <img src="dwaraka.jpg" alt="Grand Hall">
                <h3>DWARAKA HALL</h3>
            </div>
            <div class="hall-item" onclick="location.href='viewhallclick.php?id=5'">
                <img src="shubhshree.jpg" alt="Grand Hall">
                <h3>SHUBHA SHREE CONVENTIONAL HALL</h3>
            </div>
            <!-- Add more halls as needed -->
        </div>
    </section>

    <!-- Contact Us Section -->
    <section id="contact">
        <h2>Contact Us</h2>
        <div class="contact-grid">
            <div class="contact-item">
                <i class="fas fa-user fa-5x"></i>
                <h3>Bhavya N</h3>
                <p>Email: bhavyajadhav45@gmail.com</p>
                <p>Phone: 8145607890</p>
            </div>
            <div class="contact-item">
                <i class="fas fa-user fa-5x"></i>
                <h3>Basava Jyothi V</h3>
                <p>Email: basavajyothi57@gmail.com</p>
                <p>Phone: 9876543210</p>
            </div>
            <div class="contact-item">
                <i class="fas fa-user fa-5x"></i>
                <h3>Indushree M</h3>
                <p>Email: indushree036@gmail.com</p>
                <p>Phone: 6363134567</p>
            </div>
        </div>
    </section>

    <?php include 'footer.php'; ?>
</body>
</html>
