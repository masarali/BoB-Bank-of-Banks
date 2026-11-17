<?php
// =================================================================
// WARNING: THIS CODE IS INTENTIONALLY VULNERABLE FOR EDUCATIONAL USE
// DO NOT USE IN A PRODUCTION ENVIRONMENT
// =================================================================

// Database Configuration (Hardcoded credentials - Vulnerability: Sensitive Data Exposure)
$servername = "localhost";
$username = "root";
$password = "sunshine"; // Weak password
$dbname = "vip_bank_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    // Vulnerability: Verbose Error Messages (Information Disclosure)
    die("Connection failed: " . $conn->connect_error);
}

// Language Toggle (Simple implementation)
$lang = isset($_GET['lang']) ? $_GET['lang'] : 'en';
$strings = [
    'en' => [
        'title' => 'Bank of Banks - Admin Panel',
        'login' => 'Admin Login',
        'username' => 'Username',
        'password' => 'Password',
        'submit' => 'Login',
        'dashboard' => 'Dashboard',
        'search' => 'Search User Transaction',
        'welcome' => 'Welcome, Administrator!',
        'system_check' => 'System Status: OK'
    ],
    'ar' => [
        'title' => 'بنك البنوك - لوحة المسؤول',
        'login' => 'دخول المسؤول',
        'username' => 'اسم المستخدم',
        'password' => 'كلمة المرور',
        'submit' => 'دخول',
        'dashboard' => 'لوحة القيادة',
        'search' => 'البحث عن معاملة مستخدم',
        'welcome' => 'أهلاً بك، أيها المسؤول!',
        'system_check' => 'حالة النظام: جيد'
    ]
];
$t = $strings[$lang];

// Handle Login
$login_error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // VULNERABILITY 1: SQL Injection (Authentication Bypass)
    // No input sanitization or prepared statements.
    // Exploitable payload: admin' OR '1'='1
    $sql = "SELECT * FROM users WHERE username = '$user' AND password = '$pass' AND role = 'admin'";
    
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        // VULNERABILITY 2: Broken Access Control / Weak Session Management
        // Setting a predictable cookie instead of a secure session token
        setcookie("is_admin", "true", time() + 3600, "/");
        setcookie("admin_user", $user, time() + 3600, "/");
        header("Location: admin.php?lang=$lang");
        exit();
    } else {
        $login_error = "Invalid credentials.";
    }
}

// VULNERABILITY 3: Insecure Direct Object Reference (IDOR) / Missing Access Control
// The script checks the cookie but doesn't verify it securely. 
// A user can simply manually add the cookie 'is_admin=true' to bypass login.
$is_logged_in = isset($_COOKIE['is_admin']) && $_COOKIE['is_admin'] == 'true';

?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $lang == 'ar' ? 'rtl' : 'ltr'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['title']; ?></title>
    <!-- Tail using CDN for quick styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
    </style>
</head>
<body class="bg-gray-100 h-screen flex flex-col">

    <!-- Header -->
    <div class="bg-blue-900 text-white p-4 shadow-md flex justify-between items-center">
        <h1 class="text-2xl font-bold"><?php echo $t['title']; ?></h1>
        <div>
            <a href="?lang=en" class="px-2 hover:underline">English</a> | 
            <a href="?lang=ar" class="px-2 hover:underline">العربية</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow flex items-center justify-center">
        
        <?php if (!$is_logged_in): ?>
            <!-- Login Form -->
            <div class="bg-white p-8 rounded shadow-lg w-96">
                <h2 class="text-xl mb-4 font-bold text-gray-700"><?php echo $t['login']; ?></h2>
                <?php if($login_error) echo "<p class='text-red-500 text-sm mb-4'>$login_error</p>"; ?>
                
                <form method="POST" action="">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2"><?php echo $t['username']; ?></label>
                        <input type="text" name="username" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2"><?php echo $t['password']; ?></label>
                        <input type="password" name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    </div>
                    <div class="flex items-center justify-between">
                        <button type="submit" name="login" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full">
                            <?php echo $t['submit']; ?>
                        </button>
                    </div>
                </form>
                
                <!-- Debug info (Vulnerability: Information Disclosure) -->
                <!-- <div class="mt-4 text-xs text-gray-400">Debug: Connected to 192.168.1.138</div> -->
            </div>

        <?php else: ?>
            <!-- Admin Dashboard -->
            <div class="w-full max-w-4xl p-6">
                <div class="bg-white p-6 rounded shadow mb-6">
                    <h2 class="text-2xl text-green-600 font-bold mb-2"><?php echo $t['welcome']; ?></h2>
                    <p class="text-gray-600"><?php echo $t['system_check']; ?></p>
                    <p class="text-gray-500 text-sm mt-1">Logged in as: <?php echo $_COOKIE['admin_user']; // VULNERABILITY 4: Reflected XSS via Cookie ?></p>
                </div>

                <!-- Search Functionality -->
                <div class="bg-white p-6 rounded shadow">
                    <h3 class="text-xl font-bold mb-4"><?php echo $t['search']; ?></h3>
                    <form method="GET" action="" class="flex gap-2 mb-4">
                        <input type="hidden" name="lang" value="<?php echo $lang; ?>">
                        <input type="text" name="query" placeholder="User ID or Name" class="flex-grow border p-2 rounded">
                        <button type="submit" class="bg-gray-700 text-white p-2 rounded">Search</button>
                    </form>

                    <div class="bg-gray-50 border p-4 rounded">
                        <?php
                        if (isset($_GET['query'])) {
                            $search = $_GET['query'];

                            // VULNERABILITY 5: Reflected XSS
                            // The input is echoed back without htmlspecialchars()
                            echo "<p class='mb-2'>Results for: <strong>" . $search . "</strong></p>";

                            // VULNERABILITY 6: SQL Injection (Union Based)
                            // Students can use UNION SELECT to dump the users table
                            $sql_search = "SELECT * FROM transactions WHERE user_id = '$search' OR description LIKE '%$search%'";
                            
                            // Execute
                            if ($conn->multi_query($sql_search)) {
                                do {
                                    if ($result = $conn->store_result()) {
                                        if($result->num_rows > 0) {
                                            echo "<table class='w-full text-left border-collapse'>";
                                            echo "<thead><tr class='border-b'><th class='p-2'>ID</th><th class='p-2'>Amount</th><th class='p-2'>Description</th></tr></thead><tbody>";
                                            while ($row = $result->fetch_assoc()) {
                                                echo "<tr class='border-b'>";
                                                // Potential Sensitive Data Exposure if they dump the wrong table
                                                echo "<td class='p-2'>" . (isset($row['id']) ? $row['id'] : 'N/A') . "</td>";
                                                echo "<td class='p-2'>" . (isset($row['amount']) ? $row['amount'] : 'N/A') . "</td>";
                                                echo "<td class='p-2'>" . (isset($row['description']) ? $row['description'] : 'N/A') . "</td>";
                                                echo "</tr>";
                                            }
                                            echo "</tbody></table>";
                                        } else {
                                            echo "<p class='text-gray-500'>No transactions found.</p>";
                                        }
                                        $result->free();
                                    }
                                } while ($conn->more_results() && $conn->next_result());
                            } else {
                                // Error based SQL Injection vector
                                echo "<p class='text-red-500'>Database Error: " . $conn->error . "</p>";
                            }
                        }
                        ?>
                    </div>
                </div>
                
                <div class="mt-6 text-center">
                     <a href="admin.php?logout=true" class="text-red-500 hover:underline">Logout</a>
                     <?php
                     if(isset($_GET['logout'])) {
                         setcookie("is_admin", "", time() - 3600);
                         header("Location: admin.php?lang=$lang");
                     }
                     ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</body>
</html>
