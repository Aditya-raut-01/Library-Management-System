<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library Management</title>
    <link rel="stylesheet" href="styles.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
    <!-- 🏷️ Header -->
    <h1>Welcome to Library Management System</h1>

    <!-- 🧭 Navigation Bar -->
    <nav>
        <h3>📚</h3>
        <a href="admin_login.php"><i class="fas fa-user-shield"></i> Admin Login</a>
        <a href="student_login.php"><i class="fas fa-user-graduate"></i> Student Login</a>
        <a href="student_register.php"><i class="fas fa-user-plus"></i> Registration</a>
    </nav>

    <!-- 📊 Dashboard Section -->
    <section class="dashboard">
        <div class="card">
            <i class="fas fa-user-graduate"></i>
            <h3>Total Students</h3>
            <p><?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "library";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query
$sql = "SELECT COUNT(id) AS total FROM issued_books";
$result = $conn->query($sql);

// Fetch and display the result
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo  $row['total'];
} else {
    echo "0 results";
}

$conn->close();
?></p>
        </div>
        <div class="card">
            <i class="fas fa-book"></i>
            <h3>Total Books</h3>
            <p>2500</p>
        </div>
        <div class="card">
            <i class="fas fa-book-reader"></i>
            <h3>Books Issued</h3>
            <p>560</p>
        </div>
        <div class="card">
            <i class="fas fa-check-circle"></i>
            <h3>Books Available</h3>
            <p>1940</p>
        </div>
        <div class="card">
            <i class="fas fa-users"></i>
            <h3>Staff Members</h3>
            <p>15</p>
        </div>
        <div class="card">
            <i class="fas fa-calendar-alt"></i>
            <h3>Active Transactions</h3>
            <p>40</p>
        </div>
    </section>

    <!-- 📝 Footer -->
    <footer>
        <div class="footer-container">
            <div class="footer-section">
                <h3>Library Management</h3>
                <p>Making knowledge accessible for everyone 📚</p>
            </div>
            <div class="footer-section">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#">Admin Login</a></li>
                    <li><a href="#">Student Login</a></li>
                    <li><a href="#">Registration</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Contact</h4>
                <p><i class="fas fa-map-marker-alt"></i> Pune, India</p>
                <p><i class="fas fa-envelope"></i> support@library.com</p>
                <p><i class="fas fa-phone"></i> +91 98765 43210</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 Library Management | All Rights Reserved</p>
        </div>
    </footer>
</body>
</html>
