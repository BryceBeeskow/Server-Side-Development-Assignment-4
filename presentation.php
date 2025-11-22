<?php
/* 
presentation.php
Course: CSC235 - Project: Process
Project: Restaurant Menu App - Presentation
Author: Bryce Beeskow (Beeskowb@csp.edu)
Date Created: 11/20/2025
 Purpose: Needs assessment, problem analysis, sample data and links to pages
*/
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Project Presentation</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Restaurant Menu App</h1>
<h3>By Bryce Beeskow — <?php echo date("m/d/Y"); ?></h3>

<h2>Menu</h2>
<table>
  <tr>
    <td><a href="presentation.php">Home</a></td>
    <td><a href="index.php">User View</a></td>
    <td><a href="edit.php">Edit Page</a></td>
  </tr>
</table>

<h2>Needs Assessment</h2>
<table>
  <tr><th>Question</th><th>Answer</th></tr>
  <tr><td><b>Who</b></td><td>The restaurant manager will manage the menu.</td></tr>
  <tr><td><b>What</b></td><td>A simple editable menu system.</td></tr>
  <tr><td><b>When</b></td><td>Updates needed whenever menu changes.</td></tr>
  <tr><td><b>Where</b></td><td>Web-based on desktop and mobile.</td></tr>
  <tr><td><b>Why</b></td><td>To make menu updates fast and easy.</td></tr>
</table>

<h2>Sample Data</h2>
<table class="menu">
  <tr><th>Item</th><th>Price</th></tr>
  <tr><td>Cheese Bacon Burger</td><td>$8.99</td></tr>
  <tr><td>Cheese Fries</td><td>$2.99</td></tr>
  <tr><td>10PC Chicken Nuggets</td><td>$7.49</td></tr>
  <tr><td>Pop</td><td>$1.99</td></tr>
</table>

<h2>Problem Analysis</h2>
<p><b>Approach 1:</b> Use a text file (data.txt) to hold menu data. Easy to maintain and no database needed.</p>
<p><b>Approach 2:</b> Use a MySQL database with a menu table. Allows long-term scaling.</p>
<p><b>Chosen Option:</b> I recommend the <b>text file</b> because the app is small, easier to run on localhost, and requires no server configuration.</p>

<h2>Wireframe</h2>


<table>
  <tr>
    <td>
      <a href="graphic/UserView.png" target="_blank">
        <img src="graphic/UserView.png" alt="User View" style="max-width:100%; height:auto;">
      </a>
    </td>
  </tr>
  <tr>
    <td>
      <a href="graphic/EditPage.png" target="_blank">
        <img src="graphic/EditPage.png" alt="Edit Page" style="max-width:100%; height:auto;">
      </a>
    </td>
  </tr>
</table>

</body>
</html>