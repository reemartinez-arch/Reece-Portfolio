<?php


$studentInfo = [
    "Name" => "Reece Martinez",
    "Course" => "BSIT",
    "Year Level" => "3rd Year",
    "Age" => "Not shared",
    "Address" => "Iriga City, Camarines Sur"
];

echo "<h2>Student Information:</h2>";

foreach ($studentInfo as $key => $value) {
    echo $key . ": " . $value . "<br>";
}
?>
