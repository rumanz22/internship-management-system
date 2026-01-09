<?php
// Include the database connection
include 'db.php';

// Get all interns from the database, newest first
$result = mysqli_query($conn, "SELECT * FROM interns ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Internship Management</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<h2>Internship Applications</h2>
<a href="add_intern.php">Add New Intern</a>

<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Position</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['full_name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['phone']; ?></td>
    <td><?= $row['position_applied']; ?></td>
    <td><?= $row['status']; ?></td>
    <td>
        <a href="edit_intern.php?id=<?= $row['id']; ?>">Edit</a> |
        <a href="delete_intern.php?id=<?= $row['id']; ?>">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>
