<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Management Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        
        /* Navbar Brand */
.navbar-brand {
    font-size: 28px;
    font-weight: bold;
    color: #ffffff !important;
    letter-spacing: 1px;
}

/* Gradient Header Box */
.brand-box {
    background: linear-gradient(45deg, #4facfe, #00f2fe);
    color: white;
    padding: 40px 20px;
    border-radius: 15px;
    text-align: center;
    margin-bottom: 30px;
}

/* Cards */
.dashboard-card {
    border-radius: 20px;
    padding: 25px;
    background: #ffffff;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
}

/* Hover Effect */
.dashboard-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}

/* Icons */
.dashboard-card i {
    font-size: 40px;
    color: #4facfe;
}

/* Footer */
footer {
    margin-top: 40px;
    padding: 15px;
    text-align: center;
    background: #f1f5f9;
    border-top: 1px solid #ddd;
}

/* Page Background */
body {
    background: #eef2f7;
}
    </style>
</head>
<body>

    <!-- Top Navbar -->
    <nav class="navbar navbar-success bg-info p-3 ">
        <div class="container-fluid">
            <span class="navbar-brand"> GiftBasket Hub</span>
            <a href="logout.php" class="btn btn-light btn-sm">Logout</a>
        </div>
    </nav>

    <div class="container mt-4">

        <!-- Company Branding -->
        <div class="brand-box">
            <h1>Store Management</h1>
            <p>Admin Control Panel</p>
        </div>

        <!-- Dashboard Menu -->
        <div class="row g-4">

            <!-- Sales -->
            <div class="col-md-4">
                <a href="index.php" style="text-decoration:none; color:black;">
                    <div class="dashboard-card text-center">
                        <i class="bi bi-cart-fill"></i>
                        <h4 class="mt-3">Sales Management</h4>
                        <p>Daily, Weekly, Monthly sale records</p>
                    </div>
                </a>
            </div>

            <!-- Expense -->
            <div class="col-md-4">
                <a href="index.php" style="text-decoration:none; color:black;">
                    <div class="dashboard-card text-center">
                        <i class="bi bi-wallet2"></i>
                        <h4 class="mt-3">Expense Management</h4>
                        <p>Electric Bill, Salary, Other cost</p>
                    </div>
                </a>
            </div>

            <!-- Reports -->
            <div class="col-md-4">
                <a href="reports.php" style="text-decoration:none; color:black;">
                    <div class="dashboard-card text-center">
                        <i class="bi bi-bar-chart-fill"></i>
                        <h4 class="mt-3">Reports</h4>
                        <p>PDF / Excel Download</p>
                    </div>
                </a>
            </div>

            <!-- User Management -->
            <div class="col-md-4">
                <a href="users/user_list.php" style="text-decoration:none; color:black;">
                    <div class="dashboard-card text-center">
                        <i class="bi bi-people-fill"></i>
                        <h4 class="mt-3">customer support</h4>
                        <p></p>
                    </div>
                </a>
            </div>

            <!-- Store Settings -->
            <div class="col-md-4">
                <a href="settings.php" style="text-decoration:none; color:black;">
                    <div class="dashboard-card text-center">
                        <i class="bi bi-gear-fill"></i>
                        <h4 class="mt-3">Store Settings</h4>
                        <p>Update store details</p>
                    </div>
                </a>
            </div>

            <!-- Dashboard -->
            <div class="col-md-4">
                <a href="index.php" style="text-decoration:none; color:black;">
                    <div class="dashboard-card text-center">
                        <i class="bi bi-speedometer2"></i>
                        <h4 class="mt-3">Dashboard</h4>
                        <p>Total Sale, Expense, Profit</p>
                    </div>
                </a>
            </div>

        </div>
    </div>

    <footer>
        © 2026 SmartStore • Developed by code fusion
    </footer>

</body>
</html>