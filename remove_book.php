<?php
include "db.php";

if (isset($_POST['delete'])) {

    $id = $_POST['id'];

    $sql = "DELETE FROM books WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Book Deleted Successfully');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Remove Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h1>Remove Book</h1>
</div>

<div class="form-container">
    <form method="POST">
        <input type="number" name="id" placeholder="Enter Book ID to Delete" required><br>
        <button type="submit" name="delete">Delete Book</button>
    </form>
</div>

</body>
</html>