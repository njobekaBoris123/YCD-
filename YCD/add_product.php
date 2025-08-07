<?php
// Connect to the database
include("db.php");

// Collect form data
$name = $_POST['name'];
$price = $_POST['price'];
$contact = $_POST['contact'];

// Sanitize input (basic security)
$name = mysqli_real_escape_string($conn, $name);
$price = mysqli_real_escape_string($conn, $price);
$contact = mysqli_real_escape_string($conn, $contact);

// Insert data into the market table
$sql = "INSERT INTO market (name, price, contact) VALUES ('$name', '$price', '$contact')";

if ($conn->query($sql) === TRUE) {
    // Redirect back to the marketplace page
    header("Location: market.php");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close connection
$conn->close();
?>