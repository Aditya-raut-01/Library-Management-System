<?php
session_start();
include 'db.php';
if (!isset($_SESSION['student'])) {
    header("Location: student_login.php");
    exit();
}

$student_name = $_SESSION['student_name'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Issued Books</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<h2>Books Issued to <?php echo $student_name; ?></h2>
<table border="1">
    <tr>
        <th>ID</th><th>Book Title</th><th>Issue Date</th>
    </tr>
<?php
$sql = "SELECT issued_books.id, books.title, issued_books.issue_date
        FROM issued_books
        JOIN books ON issued_books.book_id = books.id
        WHERE issued_books.student_name = '$student_name'";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['title']}</td>
        <td>{$row['issue_date']}</td>
    </tr>";
}
?>
</table>
</body>
</html>
