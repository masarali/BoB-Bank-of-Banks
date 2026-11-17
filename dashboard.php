<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

// Mock data for realism (In a real app, this would come from a DB)
$account_number = "4556 **** **** 8890";
$transactions = [
    ["date" => "2023-10-24", "desc" => "Amazon Web Services", "amount" => "-$120.50", "status" => "Completed"],
    ["date" => "2023-10-22", "desc" => "Salary Deposit", "amount" => "+$3,500.00", "status" => "Completed"],
    ["date" => "2023-10-20", "desc" => "Starbucks Coffee", "amount" => "-$5.40", "status" => "Pending"],
    ["date" => "2023-10-19", "desc" => "Netflix Subscription", "amount" => "-$15.99", "status" => "Completed"],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank of Banks | Secure Dashboard</title>
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #0f172a;
            --secondary-color: #1e293b;
            --accent-color: #3b82f6;
            --text-light: #f8fafc;
            --text-dark: #334155;
            --bg-light: #f1f5f9;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        body { display: flex; background-color: var(--bg-light); height: 100vh; overflow: hidden; }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: var(--primary-color);
            color: var(--text-light);
            display: flex;
            flex-direction: column;
            padding: 20px;
        }
        .logo { font-size: 24px; font-weight: bold; margin-bottom: 40px; display: flex; align-items: center; gap: 10px; }
        .logo i { color: var(--accent-color); }
        
        .nav-links { list-style: none; flex: 1; }
        .nav-links li { margin-bottom: 15px; }
        .nav-links a {
            text-decoration: none;
            color: #94a3b8;
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .nav-links a:hover, .nav-links a.active { background-color: var(--secondary-color); color: var(--text-light); }
        
        .user-info { border-top: 1px solid #334155; padding-top: 20px; display: flex; align-items: center; gap: 10px; }
        .avatar { width: 40px; height: 40px; background-color: var(--accent-color); border-radius: 50%; display: flex; justify-content: center; align-items: center; font-weight: bold; }

        /* Main Content */
        .main-content { flex: 1; padding: 30px; overflow-y: auto; }
        
        header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        h2 { color: var(--text-dark); }
        .date { color: #64748b; font-size: 0.9rem; }

        /* Dashboard Cards */
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 30px; }
        
        .card { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        
        /* Credit Card Visual */
        .credit-card {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            position: relative;
            overflow: hidden;
        }
        .credit-card::before {
            content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 60%);
        }
        .card-chip { width: 40px; height: 30px; background: #fbbf24; border-radius: 5px; margin-bottom: 20px; opacity: 0.8; }
        .card-number { font-size: 1.2rem; letter-spacing: 2px; margin-bottom: 15px; font-family: monospace; }
        .card-details { display: flex; justify-content: space-between; font-size: 0.8rem; opacity: 0.9; }

        .balance-card h3 { font-size: 0.9rem; color: #64748b; margin-bottom: 10px; }
        .balance-amount { font-size: 2.5rem; font-weight: bold; color: var(--text-dark); }
        .trend { color: #10b981; font-size: 0.9rem; margin-top: 5px; display: block; }

        /* Transaction Table */
        .transactions { background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .transactions h3 { color: var(--text-dark); margin-bottom: 20px; }
        
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: #64748b; font-weight: 500; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0; }
        td { padding: 15px 0; color: var(--text-dark); border-bottom: 1px solid #f1f5f9; }
        .amount-neg { color: #ef4444; font-weight: 500; }
        .amount-pos { color: #10b981; font-weight: 500; }
        .status { padding: 5px 10px; border-radius: 20px; font-size: 0.8rem; }
        .status.Completed { background-color: #dcfce7; color: #166534; }
        .status.Pending { background-color: #fef3c7; color: #92400e; }

        .logout-btn { color: #ef4444 !important; }
        .logout-btn:hover { background-color: #fef2f2 !important; }

    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <i class="fas fa-shield-alt"></i> Bank of Banks
        </div>
        <ul class="nav-links">
            <li><a href="#" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="#"><i class="fas fa-exchange-alt"></i> Transfers</a></li>
            <li><a href="#"><i class="fas fa-file-invoice-dollar"></i> Statements</a></li>
            <li><a href="#"><i class="fas fa-credit-card"></i> Cards</a></li>
            <li><a href="#"><i class="fas fa-cog"></i> Settings</a></li>
            <li style="margin-top: auto;"><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
        <div class="user-info">
            <div class="avatar"><?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?></div>
            <div>
                <div style="font-weight: bold;"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                <div style="font-size: 0.8rem; color: #94a3b8;">Premium Member</div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <header>
            <div>
                <h2>Overview</h2>
                <span class="date"><?php echo date("l, F j, Y"); ?></span>
            </div>
            <div>
                <i class="fas fa-bell" style="font-size: 1.2rem; color: #64748b; cursor: pointer;"></i>
            </div>
        </header>

        <div class="dashboard-grid">
            <!-- Balance Card -->
            <div class="card balance-card">
                <h3>Total Balance</h3>
                <div class="balance-amount">$<?php echo number_format($_SESSION['balance'], 2); ?></div>
                <span class="trend"><i class="fas fa-arrow-up"></i> +2.4% from last month</span>
            </div>

            <!-- Visual Credit Card -->
            <div class="card credit-card">
                <div class="card-chip"></div>
                <div class="card-number"><?php echo $account_number; ?></div>
                <div class="card-details">
                    <span><?php echo strtoupper($_SESSION['username']); ?></span>
                    <span>EXP 12/28</span>
                </div>
                <div style="position: absolute; bottom: 25px; right: 25px; font-size: 1.5rem; font-style: italic; font-weight: bold;">VISA</div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="transactions">
            <h3>Recent Transactions</h3>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $t): ?>
                    <tr>
                        <td><?php echo $t['date']; ?></td>
                        <td><?php echo $t['desc']; ?></td>
                        <td><span class="status <?php echo $t['status']; ?>"><?php echo $t['status']; ?></span></td>
                        <td class="<?php echo strpos($t['amount'], '-') !== false ? 'amount-neg' : 'amount-pos'; ?>">
                            <?php echo $t['amount']; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>
