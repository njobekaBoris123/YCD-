<?php
include("db.php");

$name = $_POST['name'];
$price = $_POST['price'];
$contact = $_POST['contact'];

$sql = "INSERT INTO market (name, price, contact) VALUES ('$name', '$price', '$contact')";
$conn->query($sql);

header("Location: market.php");
?>