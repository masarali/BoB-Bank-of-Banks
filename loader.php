<?php
// 1. Title and basic page structure
echo "<h2>Bank of Banks: Documentation Portal</h2>";
echo "<p>Welcome to our internal document loader.</p>";

// 2. The Vulnerability
// We are accepting the 'page' parameter and including it directly.
if (isset($_GET['page'])) {
    $file = $_GET['page'];
    
    // VULNERABILITY: No sanitation or validation on $file
    include($file);
    
} else {
    // Default content to display when no 'page' parameter is given
    include('documentation/welcome.txt'); 
}
?>
