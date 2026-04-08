<?php
require "db.php";

if(isset($_POST["date"])){


    $Date = mysqli_real_escape_string($dbcon, $_POST["date"]);
    $store = mysqli_real_escape_string($dbcon, $_POST["name"]);
    $sale = mysqli_real_escape_string($dbcon, $_POST["sale"]);

    $query = "INSERT INTO sale(date,name,sale) VALUES('$Date','$store','$sale')";
    $runquery = mysqli_query($dbcon, $query);

    if($runquery){
        echo "<script>alert('Sales Added Successfully');</script>";
    } else {
        echo "<script>alert('Error in inserting data');</script>";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Shopping Mall | Add Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #eef2f3, #8e9eab);
        }
        .card {
            border-radius: 15px;
        }
        .header-text {
            font-weight: 600;
            font-size: 24px;
            color: #333;
        }
        .btn-custom {
            padding: 10px 25px;
            font-size: 16px;
            border-radius: 8px;
        }
    </style>
</head>

<body>
<div class="container mt-5">
    <div class="card shadow p-4">
        <a href="sale_display.php" class="btn btn-primary w-100 mt-3">📄 View All Sales and edit </a>

        <h3 class="header-text mb-4 text-center">🛒 Add Today's Sales</h3>

        <form action="add_sale.php" method="POST">

            <!-- Date -->
            <label class="form-label">Date</label>
            <input type="date" name ="date" class="form-control mb-3" required>

            <!-- Store Name Dropdown -->
            <label class="form-label">Store Name</label>

<select name="name" class="form-select mb-2">
    <option> store name </option>
    <option>Giftbasket City Center</option>
    <option>Giftbasket Newtown</option>
    <option>Giftbasket Jadavpur</option>
    <option>Giftbasket Dumdum</option>
    <option>Giftbasket Esplanade</option>
    
            <!-- Sales Amount -->
            <label class="form-label">Total Sales Amount (₹)</label>
            <input type="number" name="sale" class="form-control mb-3" placeholder="Enter Total Sales" required>


            <!-- Submit Button -->
            <button class="btn btn-success btn-custom w-100">💾 Save Sales Data</button>

        </form>

    </div>
</div>
</body>
</html>
