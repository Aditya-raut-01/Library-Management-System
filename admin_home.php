<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<h1>Welcome, Admin!</h1>
<nav>
    <a href="add_book.php">&#10133; Add Book</a>
    <a href="view_books.php">&#128214; View Books</a>
    <a href="view_students.php">&#61461; View Students</a>
    <a href="logout.php">&#128282; Logout</a>
</nav>
</body>
</html>

