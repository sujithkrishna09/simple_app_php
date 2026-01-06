<?php
include "config.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
} else {
    echo "User already exists";
}
?>
