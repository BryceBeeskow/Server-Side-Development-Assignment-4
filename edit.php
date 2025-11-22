<?php
/* 
edit.php
Course: CSC235 - Project: Process
Project: Restaurant Menu App - Edit page (manager)
Author: Bryce Beeskow (Beeskowb@csp.edu)
Date Created: 11/20/2025
 Purpose: Allow manager to add, edit and delete items. Data stored in data.txt

*/


$dataFile = __DIR__ . '/data.txt';

function load_lines($file) {
    if (!file_exists($file)) return array();
    return file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
}

function save_lines($file, $lines) {
    return file_put_contents($file, implode(PHP_EOL, $lines) . PHP_EOL, LOCK_EX) !== false;
}

// POST: add new item
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['item']) && isset($_POST['price'])) {
    $item = trim($_POST['item']);
    $price = trim($_POST['price']);
    if ($item !== '') {
        $line = $item . ',' . number_format((float)$price, 2, '.', '');
        file_put_contents($dataFile, $line . PHP_EOL, FILE_APPEND | LOCK_EX);
        $message = 'Item added.';
    } else {
        $message = 'Item name is required.';
    }
}

// GET: delete 
if (isset($_GET['delete'])) {
    $idx = intval($_GET['delete']);
    $lines = load_lines($dataFile);
    if (isset($lines[$idx])) {
        unset($lines[$idx]);
        // reindex and save
        $ok = save_lines($dataFile, array_values($lines));
        $message = $ok ? 'Item deleted.' : 'Failed to delete item.';
    } else {
        $message = 'Invalid item selected.';
    }
}

// load menu for display
$lines = load_lines($dataFile);
$menu = array();
foreach ($lines as $line) {
    $parts = str_getcsv($line);
    if (count($parts) >= 2) $menu[] = $parts;
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Edit Menu</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<table>
  <tr><td><a href="presentation.php">Home</a></td><td><a href="index.php">User View</a></td></tr>
</table>

<h1>Edit Menu</h1>

<?php if ($message): ?>
  <p><strong><?php echo htmlspecialchars($message, ENT_QUOTES); ?></strong></p>
<?php endif; ?>

<form method="post" action="edit.php">
  <table>
    <tr><td>Item:</td><td><input type="text" name="item" required></td></tr>
    <tr><td>Price:</td><td><input type="text" name="price" value="0.00" required></td></tr>
    <tr><td colspan="2"><input type="submit" value="Add Item"></td></tr>
  </table>
</form>

<h2>Current Items</h2>
<table class="menu">
  <tr><th>Number</th><th>Item</th><th>Price</th><th>Delete</th></tr>
  <?php if (empty($menu)): ?>
    <tr><td colspan="4">No items.</td></tr>
  <?php else: ?>
    <?php foreach ($menu as $i => $parts): ?>
      <tr>
        <td><?php echo $i + 1; ?></td>
        <td><?php echo htmlspecialchars($parts[0], ENT_QUOTES); ?></td>
        <td>$<?php echo htmlspecialchars(number_format((float)$parts[1], 2), ENT_QUOTES); ?></td>
        <td><a href="edit.php?delete=<?php echo $i; ?>" onclick="return confirm('Delete this item?');">X</a></td>
      </tr>
    <?php endforeach; ?>
  <?php endif; ?>
</table>

</body>
</html>