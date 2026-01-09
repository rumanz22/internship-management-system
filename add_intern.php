<?php 
include 'db.php'; // Connect to the database
?>

<h2>Add New Intern</h2>
<form method="POST">
    <input type="text" name="full_name" placeholder="Full Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="text" name="phone" placeholder="Phone" required><br><br>
    <input type="text" name="position" placeholder="Position Applied" required><br><br>
    <button type="submit" name="submit">Save</button>
</form>

<?php
// When form is submitted, insert data into the database
if (isset($_POST['submit'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $position = $_POST['position'];

    $sql = "INSERT INTO interns (full_name, email, phone, position_applied) 
            VALUES ('$full_name', '$email', '$phone', '$position')";

    if (mysqli_query($conn, $sql)) {
        // Redirect to homepage after successful insert
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
