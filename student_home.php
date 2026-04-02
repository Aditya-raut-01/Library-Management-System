<?php
session_start();
if (!isset($_SESSION['student'])) {
    header("Location: student_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<h1>Welcome, <?php echo $_SESSION['student_name']; ?>!</h1>
<nav>
    <a href="view_books.php">&#128218; View Available Books</a>
    <a href="view_my_issued.php">&#128214; My Issued Books</a>
    <a href="student_issue_book.php">&#128214; Issue Book</a>
    <a href="logout.php">&#128282; Logout</a>
</nav>
</body>
</html>
