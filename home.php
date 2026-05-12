<?php
include 'db.php';

$result = $conn->query("SELECT * FROM home");
$row = $result->fetch_assoc();
echo "<h2>Home</h2>";
echo "<h1>".$row['title']."</h1>";
echo "<p>".$row['description']."</p>";
?>