<?php


$studentNames = ["Alice", "Ben", "Carla", "David", "Ella"];

echo "<h2>Student Names:</h2>";

foreach ($studentNames as $name) {
    echo $name . "<br>";
}

echo "<br>";
echo "Total Students: " . count($studentNames);
?>
