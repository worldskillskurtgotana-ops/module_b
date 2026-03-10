<?php
$conn = new mysqli("localhost","root","","module_b");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>