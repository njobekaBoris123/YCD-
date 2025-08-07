<?php include("db.php"); ?>
<!DOCTYPE html>
<html>
<head>
  <title>Farm Marketplace</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Farm Products for Sale</h2>
  <form action="add_product.php" method="POST">
    <input type="text" name="name" placeholder="Product Name" required>
    <input type="text" name="price" placeholder="Price (FCFA)" required>
    <input type="text" name="contact" placeholder="Contact Number" required>
    <button type="submit">Add Product</button>
  </form>

  <ul>
    <?php
      $sql = "SELECT * FROM market ORDER BY id DESC";
      $result = $conn->query($sql);
      while ($row = $result->fetch_assoc()) {
        echo "<li><strong>{$row['name']}</strong> - {$row['price']} FCFA | Contact: {$row['contact']}</li>";
      }
    ?>
  </ul>
  <a href="index.html">← Back</a>
</body>
</html>