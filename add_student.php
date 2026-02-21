<?php
include_once __DIR__ . "/db.php";

if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $class = $_POST['class'];
    $phone = $_POST['phone'];

    mysqli_query($conn, 
        "INSERT INTO students (name, class, phone) 
         VALUES ('$name', '$class', '$phone')");

    header("Location: students.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 40px;
        }

        form {
            background: white;
            padding: 20px;
            width: 400px;
            margin: auto;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            border-radius: 8px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #218838;
        }
    </style>
</head>
<body>

<form method="POST">
    <h3>Add Student</h3>

    <input type="text" name="name" placeholder="Student Name" required>
    <input type="text" name="class" placeholder="Class" required>
    <input type="text" name="phone" placeholder="Phone" required>

    <button type="submit" name="submit">Add Student</button>
</form>

</body>
</html>