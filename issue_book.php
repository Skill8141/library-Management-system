<?php
include "db.php";

$message = "";

// Fetch students
$students = mysqli_query($conn, "SELECT * FROM students");

// Fetch books with quantity > 0
$books = mysqli_query($conn, "SELECT * FROM books WHERE quantity > 0");

if (isset($_POST['issue'])) {

    $student_id = $_POST['student_id'];
    $book_id = $_POST['book_id'];
    $issue_date = $_POST['issue_date'];
    $due_date = $_POST['due_date'];

    // Insert issue record
    mysqli_query($conn, "INSERT INTO issued_books 
        (student_id, book_id, issue_date, due_date) 
        VALUES ('$student_id', '$book_id', '$issue_date', '$due_date')");

    // Reduce book quantity
    mysqli_query($conn, "UPDATE books 
        SET quantity = quantity - 1 
        WHERE id = '$book_id'");

    $message = "Book Issued Successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Issue Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h1>Issue Book</h1>
</div>

<div class="form-container">
    <form method="POST">

        <select name="student_id" required>
            <option value="">Select Student</option>
            <?php while($row = mysqli_fetch_assoc($students)) { ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php echo $row['name']; ?>
                </option>
            <?php } ?>
        </select><br>

        <select name="book_id" required>
            <option value="">Select Book</option>
            <?php while($row = mysqli_fetch_assoc($books)) { ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php echo $row['title']; ?>
                </option>
            <?php } ?>
        </select><br>

        <input type="date" name="issue_date" required><br>
        <input type="date" name="due_date" required><br>

        <button type="submit" name="issue">Issue Book</button>
    </form>

    <p style="color:green;"><?php echo $message; ?></p>
</div>

</body>
</html>