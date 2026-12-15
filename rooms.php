
<?php
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Our Rooms - Guest House</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h2>Guest House</h2>
    <nav>
        <a href="index.php">Home</a>
        <a href="rooms.php">Rooms</a>
        <a href="booking.php">Book Now</a>
        <a href="contact.php">Contact</a>
        <a href="admin.php">Admin</a>
    </nav>
</header>

<section class="rooms">
    <h1>Our Rooms</h1>
    <p>Choose the perfect room for your comfortable stay.</p>

    <div class="room-container">

        <div class="room-card">
            <img src="images/single.jpg" alt="Single Room">
            <h2>Single Room</h2>
            <p>Comfortable room for one person.</p>
            <h3>₹800 / Night</h3>
            <a href="booking.php?room=Single Room" class="btn">Book Now</a>
        </div>

        <div class="room-card">
            <img src="images/double.jpg" alt="Double Room">
            <h2>Double Room</h2>
            <p>Spacious room for two people.</p>
            <h3>₹1500 / Night</h3>
            <a href="booking.php?room=Double Room" class="btn">Book Now</a>
        </div>

        <div class="room-card">
            <img src="images/family.jpg" alt="Family Room">
            <h2>Family Room</h2>
            <p>Comfortable room for families.</p>
            <h3>₹2200 / Night</h3>
            <a href="booking.php?room=Family Room" class="btn">Book Now</a>
        </div>

    </div>
</section>

<footer>
    <p>© 2026 Online Guest House Booking</p>
</footer>

</body>
</html>
