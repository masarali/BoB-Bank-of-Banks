<?php
// IMPORTANT: This file is intentionally vulnerable for educational penetration testing!

// 1. Database Configuration - REPLACE THESE WITH YOUR LAB'S ACTUAL CREDENTIALS
$servername = "localhost";
$username = "your_user";
$password = "your_password";
$dbname = "your_db";

// 2. Establish a connection to the database
// The 'mysqli_connect' function is a standard way to connect in PHP.
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    // In a real application, you should never show the user the connection error!
    die("Connection failed: " . mysqli_connect_error());
}

// 3. Get input from the user (VULNERABLE AREA)
// The input is used directly in the SQL query without proper sanitization/prepared statements.
$user = $_POST['username'];
$pass = $_POST['password'];

// 4. Vulnerable SQL Query Construction
// This is the main point of vulnerability: a user can inject malicious SQL commands 
// via the $user variable, allowing them to bypass authentication.
$sql = "SELECT * FROM users WHERE username = '$user' AND password = '$pass'";

// 5. Execute the query
$result = mysqli_query($conn, $sql);

// 6. Check the result
if (mysqli_num_rows($result) > 0) {
    // Authentication successful!
    // Students have successfully logged in (or bypassed login).
    header("Location: dashboard.php"); // Redirect to a success page
} else {
    // Authentication failed.
    header("Location: login.html?status=failed"); // Redirect back to login with a failure status
}

// Close the database connection
mysqli_close($conn);

?>
