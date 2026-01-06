<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "simple_app");

if (!$conn) {
    die("Database connection failed");
}
?>
