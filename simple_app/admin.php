<?php
include "config.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['is_admin'] != 1) {
    die("Access denied");
}
?>

<h2>Admin SQL Panel</h2>

<form method="post">
    <textarea name="query" rows="5" cols="60"></textarea><br>
    <button type="submit">Execute</button>
</form>

<?php
if (isset($_POST['query'])) {
    $query = $_POST['query'];

    $result = mysqli_query($conn, $query);

    if ($result === TRUE) {
        echo "Query executed successfully";
    } elseif ($result) {
        echo "<table border='1'>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            foreach ($row as $value) {
                echo "<td>$value</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<br>
<a href="upload.php">Back</a>
