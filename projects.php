<?php
include 'db.php';

$result = $conn->query("SELECT * FROM projects");

echo "<h2>Projects</h2>";

while($row = $result->fetch_assoc()) {
    echo "<div class='project-item'>";
    echo "<h3>".$row['title']."</h3>";
    echo "<p>".$row['description']."</p>";
    echo "</div>";
}
?>