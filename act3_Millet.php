<?php
 
 $cabrera_number = 90;

 if ($cabrera_number >= 90) {
    $letterGrade = "A";
 } elseif ($cabrera_number >= 80) {
    $letterGrade = "B";
 } elseif ($cabrera_number >= 70) {
    $letterGrade = "C";
 } elseif ($cabrera_number >= 60) {
    $letterGrade = "D";
 } else {
    $letterGrade = "F";
 }
    
 $remarks = ($cabrera_number >= 74.5) ? "Passed" : "Failed";

 echo "Average Grade: " . $cabrera_number . "<br>";
 echo "Letter Grade: " . $letterGrade . "<br>";
 echo "Remarks: " . $remarks . "<br>";
?>
 