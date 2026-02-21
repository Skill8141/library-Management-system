<?php
include_once __DIR__ . "/db.php";

$sql = "SELECT 
            i.id,
            s.name AS student_name,
            b.title AS book_title,
            i.issue_date,
            i.due_date,
            i.return_date,
            i.fine,
            i.status
        FROM issued_books i
        JOIN students s ON i.student_id = s.id
        JOIN books b ON i.book_id = b.id
        ORDER BY i.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Issued Books</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th {
            background: #007bff;
            color: white;
            padding: 12px;
            text-align: center;
        }

        td {
            padding: 10px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        tr:hover {
            background: #e6f0ff;
        }

        .returned {
            color: green;
            font-weight: bold;
        }

        .not-returned {
            color: red;
            font-weight: bold;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 15px;
            padding: 8px 15px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .back-btn:hover {
            background: #218838;
        }
    </style>

</head>
<body>

<div class="container">

<a href="index.php" class="back-btn">⬅ Back to Dashboard</a>

<h2>Issued Books List</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Student Name</th>
        <th>Book Title</th>
        <th>Issue Date</th>
        <th>Due Date</th>
        <th>Return Date</th>
        <th>Fine</th>
        <th>Status</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['student_name']; ?></td>
        <td><?php echo $row['book_title']; ?></td>
        <td><?php echo $row['issue_date']; ?></td>
        <td><?php echo $row['due_date']; ?></td>
        <td><?php echo $row['return_date'] ? $row['return_date'] : "-"; ?></td>
        <td>₹<?php echo $row['fine']; ?></td>
        <td class="<?php echo $row['status'] == 'Returned' ? 'returned' : 'not-returned'; ?>">
            <?php echo $row['status']; ?>
        </td>
    </tr>
    <?php } ?>

</table>

</div>

</body>
</html>