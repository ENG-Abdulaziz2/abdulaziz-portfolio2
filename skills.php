<?php
include 'db.php';

$result = $conn->query("SELECT * FROM skills");

echo "<h2>Skills</h2><ul>";

while($row = $result->fetch_assoc()) {
    echo "<li>".$row['skill']."</li>";
}

echo "</ul>";
?>