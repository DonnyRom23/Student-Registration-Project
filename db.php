<?php
$server = "sql104.infinityfree.com";  
$user = "if0_39487853"; 
$password = "VB4u0CNUCNHFAYR"; 
$dbname = "if0_39487853_Student_Database";

$conn = new mysqli_connect($server, $user, $password, $dbname); 


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
