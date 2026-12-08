<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Include the database connection script (db_connect.php)
include 'db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect user input directly (intentionally vulnerable)
    $username = $_POST['username'];
    $password = $_POST['password'];

    // VULNERABLE SQL QUERY: Using string concatenation
    // This is the line that allows for SQL Injection (which is what we want for the lab)
    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

    if (mysqli_query($conn, $sql)) {
        // Success message
        $message = "
        <div class='alert success'>
            <i class='fas fa-check-circle'></i>
            <span>Account created! <a href='login.php'>Login here</a>.</span>
        </div>";
    } else {
        // Failure message (displays the database error for Error-Based SQLi demonstration)
        $message = "
        <div class='alert error'>
            <i class='fas fa-exclamation-circle'></i>
            <span>Error: " . mysqli_error($conn) . "</span>
        </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank of Banks | Open Account</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #0f172a;
            --accent-color: #3b82f6;
            --text-dark: #334155;
            --bg-light: #f1f5f9;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        body {
            background-color: var(--bg-light);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-container {
            background: white;
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .logo {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .logo i { color: var(--accent-color); }

        h2 { color: var(--text-dark); margin-bottom: 30px; font-weight: 600; font-size: 1.2rem; }

        .form-group { margin-bottom: 20px; text-align: left; }
        
        label { display: block; color: #64748b; font-size: 0.9rem; margin-bottom: 8px; }
        
        .input-wrapper { position: relative; }
        
        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
            font-size: 1rem;
        }

        input:focus { border-color: var(--accent-color); box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }

        button {
            width: 100%;
            padding: 12px;
            background-color: var(--accent-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        button:hover { background-color: #2563eb; }

        .login-link { margin-top: 20px; font-size: 0.9rem; color: #64748b; }
        .login-link a { color: var(--accent-color); text-decoration: none; font-weight: 600; }
        .login-link a:hover { text-decoration: underline; }

        /* Alerts */
        .alert {
            padding: 12px;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-align: left;
        }
        .success { background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .error { background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .success a { color: #166534; font-weight: bold; }

    </style>
</head>
<body>

    <div class="register-container">
        <div class="logo">
            <i class="fas fa-shield-alt"></i> Bank of Banks
        </div>
        <h2>Open a New Account</h2>
        
        <?php echo $message; ?>

        <form method="post" action="">
            <div class="form-group">
                <label>Choose Username</label>
                <div class="input-wrapper">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" required placeholder="e.g. masar_user">
                </div>
            </div>

            <div class="form-group">
                <label>Set Password</label>
                <div class="input-wrapper">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
            </div>

            <button type="submit">Create an account</button>
        </form>

        <div class="login-link">
            Already have an account? <a href="login.php">Sign In</a>
        </div>
    </div>

</body>
</html>
