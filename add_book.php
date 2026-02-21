<?php
include "db.php";

if (isset($_POST['submit'])) {

    $title = $_POST['title'];
    $author = $_POST['author'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO books (title, author, quantity)
            VALUES ('$title', '$author', '$quantity')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Book Added Successfully');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">

    <h1>Add Book</h1>

</div>

<div class="form-container">
    <form method="POST">
        <input type="text" name="title" placeholder="Book Title" required><br>
        <input type="text" name="author" placeholder="Author Name" required><br>
        <input type="number" name="quantity" placeholder="Quantity" required><br>
        <button type="submit" name="submit">Add Book</button>
    </form>
</div>

</body>
</html>