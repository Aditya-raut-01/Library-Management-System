<?php
session_start();
include 'db.php';

if (!isset($_SESSION['student'])) {
    header("Location: student_login.php");
    exit();
}

$student_name = $_SESSION['student_name'];

if (isset($_POST['issue'])) {
    $book_id = $_POST['book_id'];

    // Check if book exists and available
    $check = $conn->query("SELECT * FROM books WHERE id=$book_id AND quantity > 0");
    if ($check->num_rows > 0) {
        // Issue book
        $conn->query("INSERT INTO issued_books (book_id, student_name, issue_date) 
                      VALUES ($book_id, '$student_name', NOW())");
        // Reduce quantity
        $conn->query("UPDATE books SET quantity = quantity - 1 WHERE id=$book_id");
        $msg = "✅ Book issued successfully!";
    } else {
        $msg = "❌ Book not available!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Issue Book</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<h2>Issue a Book</h2>
<nav>
    <a href="student_home.php">&#127968; Student Home</a> |
    <a href="view_books.php">&#128218; View Books</a> |
    <a href="view_my_issued.php">&#128214; My Issued Books</a> |
    <a href="student_issue_book.php">&#128214; Issue Book</a> |
    <a href="logout.php">&#128282; Logout</a>
</nav>
<hr>

<form method="POST">
    <label for="book_id">Select Book:</label>
    <select name="book_id" required>
        <?php
        $books = $conn->query("SELECT * FROM books WHERE quantity > 0");
        while ($row = $books->fetch_assoc()) {
            echo "<option value='{$row['id']}'>{$row['title']} by {$row['author']} (Available: {$row['quantity']})</option>";
        }
        ?>
    </select>
    <button type="submit" name="issue">Issue Book</button>
</form>

<?php if (isset($msg)) echo "<p>$msg</p>"; ?>
</body>
</html>
