<?php
include "db.php";

// Total Books
$total_books_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM books");
$total_books = mysqli_fetch_assoc($total_books_query)['total'];

// Issued Books
$issued_query = mysqli_query($conn, "SELECT COUNT(*) as issued FROM issued_books");
$issued_books = mysqli_fetch_assoc($issued_query)['issued'];

// Pending Returns
$pending_query = mysqli_query($conn, 
    "SELECT COUNT(*) as pending FROM issued_books WHERE status='Not Returned'");
$pending_books = mysqli_fetch_assoc($pending_query)['pending'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="navbar">
    <h1>Library Management System</h1>
</div>

<div class="container">

    <a href="add_book.php" class="card">
        <h2>Add Book</h2>
        <p>Add new books</p>
    </a>
    <a href="students.php" class="card" >
    <h2>Manage Students</h2>
    <p>Add new student</p>
</a>

    <a href="view_books.php" class="card">
        <h2>View Books</h2>
        <p>See all books</p>
    </a>

    <a href="remove_book.php" class="card">
        <h2>Remove Book</h2>
        <p>Delete books from library</p>
    </a>
    
<a href="view.php" class="card">
        <h2>Issued Books</h2>
        <p> books to student</p>


    <a href="issue_book.php" class="card">
        <h2>Issue Book</h2>
        <p>Assign book to student</p>
    </a>

    <a href="return_book.php" class="card">
        <h2>Return Book</h2>
        <p>Return & calculate fine</p>
    </a>

</div>

<div class="stats">

    <div class="stat-box">
        <h3>Total Books</h3>
        <p><?php echo $total_books; ?></p>
    </div>

    <div class="stat-box">
        <h3>Issued Books</h3>
        <p><?php echo $issued_books; ?></p>
    </div>

    <div class="stat-box">
        <h3>Pending Returns</h3>
        <p><?php echo $pending_books; ?></p>
    </div>

</div>

</body>
</html>