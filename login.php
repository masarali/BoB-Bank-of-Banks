<?php
// /var/www/html/bank/login.php
session_start();
include 'db_connect.php';

$alert_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // ======================================================
    //  VULNERABLE CODE FOR EDUCATIONAL PURPOSES
    //  Allows: ' OR '1'='1
    // ======================================================
    $sql = "SELECT * FROM users WHERE username = '$user' AND password = '$pass'";
    
    // Execute query
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Success - Simulate a dashboard redirect or show success state
        $balance_formatted = number_format($row['balance'], 3);
        $alert_message = "
        <div class='alert alert-success text-center' role='alert'>
            <h4 class='alert-heading'>تم تسجيل الدخول بنجاح!</h4>
            <p>أهلاً بك، <strong>{$row['username']}</strong></p>
            <hr>
            <p class='mb-0'>الرصيد الحالي: <strong>${$balance}</strong></p>
        </div>";
    } else {
        // Failure - Show the SQL Error to help students visualize the injection
        // In a real scenario, we would hide the SQL, but for teaching, we display it.
        $alert_message = "
        <div class='alert alert-danger' role='alert'>
            <strong>خطأ في المصادقة!</strong> بيانات الاعتماد غير صحيحة.<br>
            <small class='text-muted'>Debug Info (SQL): $sql</small>
        </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة الخدمات المصرفية | بنك البنوك</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); /* Banking Blue Gradient */
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
        }
        .card-header-custom {
            background-color: #fff;
            border-bottom: none;
            padding-top: 30px;
            text-align: center;
        }
        .bank-logo {
            font-size: 50px;
            color: #1e3c72;
            margin-bottom: 10px;
        }
        .btn-primary-custom {
            background-color: #1e3c72;
            border-color: #1e3c72;
            padding: 10px;
            font-weight: bold;
        }
        .btn-primary-custom:hover {
            background-color: #162e58;
        }
        .form-control:focus {
            border-color: #1e3c72;
            box-shadow: 0 0 0 0.25rem rgba(30, 60, 114, 0.25);
        }
        .footer-text {
            font-size: 12px;
            color: #888;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <div class="login-card p-4">
        <div class="card-header-custom">
            <i class="fas fa-university bank-logo"></i>
            <h3 class="fw-bold">بنك البنوك</h3>
            <p class="text-muted">بوابة الخدمات المصرفية الآمنة</p>
        </div>

        <?php if($alert_message) echo $alert_message; ?>

        <form method="post" action="">
            <div class="mb-3">
                <label for="username" class="form-label fw-bold">اسم المستخدم</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" id="username" name="username" placeholder="أدخل المعرف الخاص بك" required>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label fw-bold">كلمة المرور</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                </div>
            </div>

            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary btn-primary-custom btn-block">
                    تسجيل الدخول <i class="fas fa-sign-in-alt me-2"></i>
                </button>
            </div>
        </form>

        <div class="footer-text">
            <p>جميع الحقوق محفوظة &copy; 2025 بنك البنوك.<br>هذا النظام مراقب لأغراض الحماية.</p>
        </div>
    </div>

</body>
</html>
