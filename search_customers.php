<?php
// DATA FOUND IN UBUNTU BACKUP
$servername = "localhost";
$username = "bob_admin";
$password = "WinterIsComing2025!";
$dbname = "bob_transactions";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bank of Banks - Customer Search (Internal)</title>
    <style>
        body { font-family: sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { background: white; padding: 20px; border-radius: 8px; max-width: 600px; margin: auto; }
        input[type=text] { width: 80%; padding: 10px; }
        input[type=submit] { padding: 10px 20px; background: #007BFF; color: white; border: none; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #007BFF; color: white; }
    </style>
</head>
<body>

<div class="container">
    <h2>Internal Customer Lookup</h2>
    <p>Enter partial name to search database:</p>
    
    <form method="GET" action="">
        <input type="text" name="query" placeholder="e.g., Stark">
        <input type="submit" value="Search">
    </form>

    <?php
    if (isset($_GET['query'])) {
        $search = $_GET['query'];
        
  
        $sql = "SELECT account_number, full_name, balance FROM customers WHERE full_name LIKE '%$search%'";
        
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            echo "<table><tr><th>Account #</th><th>Name</th><th>Balance</th></tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr><td>" . $row["account_number"]. "</td><td>" . $row["full_name"]. "</td><td>$" . $row["balance"]. "</td></tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No results found (or query error).</p>";

            echo "Debug: " . $conn->error;
        }
    }
    $conn->close();
    ?>
</div>

</body>
</html>
