<?php
echo "<h1>Checking Database Connection...</h1>";

// This includes your database connection details
include('includes/db.php');

// The $con variable comes from db.php
if ($con) {
    echo "<p style='color:green;'>Success! The application is connected to the database.</p>";
} else {
    echo "<p style='color:red;'>Error! Failed to connect to the database. Please check your credentials in includes/db.php</p>";
}
?>