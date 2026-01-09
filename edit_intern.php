<?php
include 'db.php'; // Connect to the database

// Get the intern's ID from the URL
$id = $_GET['id'];

// Fetch the intern's current data
$result = mysqli_query($conn, "SELECT * FROM interns WHERE id=$id");
$data = mysqli_fetch_assoc($result);
?>

<h2>Edit Intern</h2>
<form method="POST">
    <input type="text" name="full_name" value="<?= $data['full_name']; ?>" required><br><br>
    <input type="email" name="email" value="<?= $data['email']; ?>" required><br><br>
    <input type="text" name="phone" value="<?= $data['phone']; ?>" required><br><br>
    <input type="text" name="position" value="<?= $data['position_applied']; ?>" required><br><br>

    <label>Status:</label>
    <select name="status">
        <option value="Pending" <?= $data['status']=="Pending"?"selected":""; ?>>Pending</option>
        <option value="Approved" <?= $data['status']=="Approved"?"selected":""; ?>>Approved</option>
        <option value="Rejected" <?= $data['status']=="Rejected"?"selected":""; ?>>Rejected</option>
    </select><br><br>

    <button type="submit" name="update">Update</button>
</form>

<?php
// When form is submitted, update the intern's info
if (isset($_POST['update'])) {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $position = $_POST['position'];
    $status = $_POST['status'];

    $sql = "UPDATE interns SET
            full_name='$full_name',
            email='$email',
            phone='$phone',
            position_applied='$position',
            status='$status'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php"); // Redirect back to homepage
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
