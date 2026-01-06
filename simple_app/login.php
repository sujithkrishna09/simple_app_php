<?php
include "config.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$result = mysqli_query($conn,
    "SELECT * FROM users WHERE username='$username' AND password='$password'"
);

$user = mysqli_fetch_assoc($result);

if ($user) {
    $_SESSION['user'] = $user;
    header("Location: upload.php");
} else {
    echo "Invalid login";
}
?>
