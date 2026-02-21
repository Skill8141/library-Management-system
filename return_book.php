<?php
include "db.php";

$message = "";

// Get only not returned books
$issued = mysqli_query($conn, "
    SELECT issued_books.id, students.name, books.title, due_date
    FROM issued_books
    JOIN students ON issued_books.student_id = students.id
    JOIN books ON issued_books.book_id = books.id
    WHERE status='Not Returned'
");

if (isset($_POST['return'])) {

    $issue_id = $_POST['issue_id'];
    $return_date = $_POST['return_date'];

    // Get due date
    $result = mysqli_query($conn, "SELECT due_date, book_id FROM issued_books WHERE id='$issue_id'");
    $data = mysqli_fetch_assoc($result);

    $due_date = $data['due_date'];
    $book_id = $data['book_id'];

    $fine = 0;

    if ($return_date > $due_date) {
        $days_late = (strtotime($return_date) - strtotime($due_date)) / (60 * 60 * 24);
        $fine = $days_late * 10; // ₹10 per day
    }

    // Update issued record
    mysqli_query($conn, "UPDATE issued_books SET 
        return_date='$return_date',
        fine='$fine',
        status='Returned'
        WHERE id='$issue_id'");

    // Increase book quantity
    mysqli_query($conn, "UPDATE books 
        SET quantity = quantity + 1 
        WHERE id='$book_id'");

    $message = "Book Returned Successfully. Fine: ₹" . $fine;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h1>Return Book</h1>
</div>

<div class="form-container">
    <form method="POST">

        <select name="issue_id" required>
            <option value="">Select Issued Book</option>
            <?php while($row = mysqli_fetch_assoc($issued)) { ?>
                <option value="<?php echo $row['id']; ?>">
                    <?php echo $row['name']; ?> - <?php echo $row['title']; ?>
                </option>
            <?php } ?>
        </select><br>

        <input type="date" name="return_date" required><br>

        <button type="submit" name="return">Return Book</button>
    </form>

    <p style="color:green;"><?php echo $message; ?></p>
</div>

</body>
</html>