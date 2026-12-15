
<?php
$conn = mysqli_connect("localhost", "root", "", "guest_house");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
