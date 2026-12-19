<?php
require_once "config.php";
require_once "functions.php";
if (!isset($pageTitle)) {
    $pageTitle = SITE_NAME;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">Foodies <span>Restaurant</span></div>
        <ul class="nav-links">
            <li><a href="project.php">Home</a></li>
            <li><a href="menu.php">Menu</a></li>
            <li><a href="book.php">Book a Table</a></li>
            <li><a href="contactus.php">Contact Us</a></li>
            <li><a href="aboutus.php">About Us</a></li>
        </ul>
    </nav>
