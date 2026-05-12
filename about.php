<?php
include 'db.php';

$result = $conn->query("SELECT * FROM about");
$row = $result->fetch_assoc();
echo "<h2>Abuot</h2>";
echo "<h3>".$row['title']."</h3>";
echo "<p>".$row['description']."</p>";
?>