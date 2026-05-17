<?php
$conn = mysqli_connect("localhost", "root", "", "retail_insight");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>