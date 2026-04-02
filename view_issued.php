<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Issued Books</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<h2>Issued Books</h2>
<table border="1">
    <tr>
        <th>ID</th><th>Book</th><th>Student</th><th>Date</th>
    </tr>
<?php
$sql = "SELECT issued_books.id, books.title, issued_books.student_name, issued_books.issue_date 
        FROM issued_books 
        JOIN books ON issued_books.book_id = books.id";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['title']}</td>
        <td>{$row['student_name']}</td>
        <td>{$row['issue_date']}</td>
    </tr>";
}
?>
</table>
</body>
</html>
