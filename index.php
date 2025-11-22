<?php
/* 
File:index.php
Course: CSC235 - Project: Process
Project: Restaurant Menu App - User view
Author: Bryce Beeskow (Beeskowb@csp.edu)
Date Created: 11/20/2025
 Purpose: Display menu items to public users (reads data.txt)

*/


$dataFile = __DIR__ . '/data.txt';
$menu = array();
if (file_exists($dataFile)) {
    $lines = file($dataFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $parts = str_getcsv($line);
        if (count($parts) >= 2) {
            $menu[] = array('item' => $parts[0], 'price' => $parts[1]);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Menu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<table>
  <tr><td><a href="presentation.php">Home</a></td><td><a href="edit.php">Edit Page</a></td></tr>
</table>

<h1>Restaurant Menu</h1>

<table class="menu">
  <tr><th>Item</th><th>Price</th></tr>
  <?php if (empty($menu)): ?>
    <tr><td colspan="2">No items available.</td></tr>
  <?php else: ?>
    <?php foreach ($menu as $row): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['item'], ENT_QUOTES); ?></td>
        <td>$<?php echo htmlspecialchars(number_format((float)$row['price'], 2), ENT_QUOTES); ?></td>
      </tr>
    <?php endforeach; ?>
  <?php endif; ?>
</table>

</body>
</html>