<?php
// Simple password protection (In a real app, use a proper login system)
session_start();
$conn = new mysqli("localhost", "root", "", "wifi_billing");

// 1. Calculate Today's Total Earnings
$today = date('Y-m-d');
$sales_query = $conn->query("SELECT SUM(SUBSTRING_INDEX(plan_type, ' ', 1)) as total FROM users 
                            WHERE status='active' AND DATE(expiry_date) = '$today'");
// Note: This logic assumes your plan_type column stores values like '34 ksh' 
// For more accuracy, you'd add an 'amount' column to your DB.
$sales = $sales_query->fetch_assoc();

// 2. Fetch Active Users
$active_users = $conn->query("SELECT * FROM users WHERE status='active' ORDER BY expiry_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel | Wattex Hotspot</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; }
        .stat-card h3 { color: #888; font-size: 0.8rem; text-transform: uppercase; margin: 0; }
        .stat-card p { font-size: 2rem; font-weight: bold; color: var(--primary-green); margin: 10px 0; }
        
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        th { background: var(--dark-green); color: white; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #eee; }
        tr:hover { background: #f9f9f9; }
        .badge-active { background: #e8f5e9; color: #2e7d32; padding: 5px 10px; border-radius: 15px; font-size: 0.8rem; }
    </style>
</head>
<body style="background: #f0f2f5;">

<div class="container">
    <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
        <h1>Owner Dashboard</h1>
        <a href="index.html" class="btn-pay" style="padding: 10px 20px; text-decoration: none;">View Site</a>
    </header>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Today's Earnings</h3>
            <p>Ksh <?php echo number_format($sales['total'], 2); ?></p>
        </div>
        <div class="stat-card">
            <h3>Active Users</h3>
            <p><?php echo $active_users->num_rows; ?></p>
        </div>
    </div>

    <h3>Active Sessions</h3>
    <table>
        <thead>
            <tr>
                <th>Phone Number</th>
                <th>Expiry Time</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $active_users->fetch_assoc()): ?>
            <tr>
                <td>+<?php echo $row['phone']; ?></td>
                <td><?php echo date('M d, H:i', strtotime($row['expiry_date'])); ?></td>
                <td><span class="badge-active">Active</span></td>
                <td>
                    <a href="actions.php?action=kick&id=<?php echo $row['id']; ?>" style="color: #e74c3c; font-size: 0.8rem;">Disconnect</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>