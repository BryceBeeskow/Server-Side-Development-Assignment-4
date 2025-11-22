<?php
/* 
proofOfConcept.php
 Course: CSC235 - Project: Process
 Project: Restaurant Menu App - Proof of Concept
Author: Bryce Beeskow (Beeskowb@csp.edu)
Date Created: 11/20/2025
 Purpose: demonstrate reading and writing the data.txt file (CSV) and simple parsing

*/


error_reporting(E_ALL);
ini_set('display_errors', '1');

function load_data($file) {
    $rows = array();
    if (!file_exists($file)) return $rows;
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') continue;
        $parts = str_getcsv($line);
        if (count($parts) >= 2) {
            $rows[] = array('item' => $parts[0], 'price' => $parts[1]);
        }
    }
    return $rows;
}

function append_item($file, $item, $price) {
    $line = $item . ',' . $price . PHP_EOL;
    return file_put_contents($file, $line, FILE_APPEND | LOCK_EX) !== false;
}

$dataFile = __DIR__ . '/data.txt';

?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Proof of Concept</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Proof of Concept</h1>

<h2>Current data.txt contents</h2>
<pre><?php
$data = file($dataFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
foreach ($data as $line) {
    echo htmlspecialchars($line, ENT_SUBSTITUTE) . PHP_EOL;
}
?></pre>

<?php
// Demonstrate append
if (!empty($_GET['addDemo'])) {
    $ok = append_item($dataFile, 'Demo Item', '9.99');
    if ($ok) {
        echo "<p>Demo item appended to data.txt.</p>";
    } else {
        echo "<p style='color:red;'>Failed to append (check file permissions).</p>";
    }
}
?>

<p>To append a demo item (for testing), click: <a href="proofOfConcept.php?addDemo=1">Add demo item</a></p>

<p><a href="presentation.php">Back to Presentation</a></p>
</body>
</html>