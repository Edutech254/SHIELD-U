<?php
$conn = new mysqli("localhost", "root", "", "shield_u");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
