<?php
include 'db.php'; // Connect to the database

// Get the intern ID from the URL
$id = $_GET['id'];

// Delete the intern from the database
$sql = "DELETE FROM interns WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    // Redirect back to homepage after deletion
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
