<?php
include "config.php";
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
}
?>

<h2>Welcome, <?php echo $_SESSION['user']['username']; ?></h2>

<form action="" method="post" enctype="multipart/form-data">
    <input type="file" name="file">
    <button type="submit">Upload</button>
</form>

<?php
if (isset($_FILES['file'])) {
    move_uploaded_file($_FILES['file']['tmp_name'], "uploads/" . $_FILES['file']['name']);
    echo "File uploaded!";
}
?>

<br><br>
<a href="admin.php">Admin Panel</a> |
<a href="logout.php">Logout</a>
