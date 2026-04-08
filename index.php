<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center justify-content-center" style="height:100vh;">
    <div class="card shadow p-4" style="width: 350px;">
        <h3 class="text-center mb-3">Login</h3>

        <form action="login.php" method="post">
            Name:<br>
            <select name="name" class="form-select" required>
                <option value="">Select Store</option>
    <option value="giftbasket_city_center">Giftbasket City Center</option>
    <option value="giftbasket_newtown">Giftbasket Newtown</option>
    <option value="giftbasket_jadavpur">Giftbasket Jadavpur</option>
    <option value="giftbasket_dumdum">Giftbasket Dumdum</option>
    <option value="giftbasket_esplanade">Giftbasket Esplanade</option>
    <option value="admin">Giftbasket Esplanade</option>
    <option value="admin">admin</option>
</select>
            Password:<br>
            <input type="password" name="pass" class="form-control mb-3" placeholder="Enter your Password">
            Role:<br>
            <select name="role" class="form-control mb-3">
                <option>Add sales data</option>
                <option>Add Expense data</option>
                <option>View Dashboard</option>
                </select>
             
            <button class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</body>
</html>