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
    <title>Issue Book</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<h2>Issue Book</h2>
<form method="POST">
    <input type="text" name="student_name" placeholder="Student Name" required>
    <select name="book_id" required>
        <option value="">Select Book</option>
        <?php
        $books = $conn->query("SELECT * FROM books WHERE quantity > 0");
        while($b = $books->fetch_assoc()){
            echo "<option value='{$b['id']}'>{$b['title']} ({$b['quantity']} left)</option>";
        }
        ?>
    </select>
    <button type="submit" name="issue">Issue Book</button>
</form>
<?php
if(isset($_POST['issue'])){
    $student = $_POST['student_name'];
    $book_id = $_POST['book_id'];
    $date = date("Y-m-d");

    $conn->query("INSERT INTO issued_books (book_id, student_name, issue_date) 
                  VALUES ('$book_id', '$student', '$date')");
    $conn->query("UPDATE books SET quantity = quantity - 1 WHERE id='$book_id'");

    echo "<p>Book Issued Successfully!</p>";
}
?>
</body>
</html>
