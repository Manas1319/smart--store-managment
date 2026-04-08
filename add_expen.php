<?php
require "db.php";

if(isset($_POST["date"])){

    $Date = mysqli_real_escape_string($dbcon, $_POST["date"]);
    $store = mysqli_real_escape_string($dbcon, $_POST["name"]);
    $electric_bill = mysqli_real_escape_string($dbcon, $_POST["electricbill"]);
    $salary = mysqli_real_escape_string($dbcon, $_POST["salary"]);
    $price = mysqli_real_escape_string($dbcon, $_POST["price"]);
    

    $query = "INSERT INTO exspend(date,name,electricbill,salary,price) VALUES('$Date','$store','$electric_bill',$salary,$price)";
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
    <title>Add Expense</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
     <a href="display_spend.php" class="btn btn-primary w-100 mt-3">📄 View All Sales and edit </a>
        <h3>Add Expense</h3>

        <form action="add_expen.php" method="POST">

            <label>Date</label>
            <input type="date" name="date" class="form-control mb-3" required>

            <label class="form-label">Store Name</label>
            <select name="name" class="form-select mb-3" required>
                <option value="">Select Store</option>
                <option>Giftbasket City Center</option>
                <option>Giftbasket Newtown</option>
                <option>Giftbasket Jadavpur</option>
                <option>Giftbasket Dumdum</option>
                <option>Giftbasket Esplanade</option>
                
            </select>

            <label>Electric Bill</label>
            <input type="number" name="electricbill" class="form-control mb-3" required>

            <label>Employee Salary</label>
            <input type="number" name="salary" class="form-control mb-3" required>

            <label>Product Price</label>
            <input type="number" name="price" class="form-control mb-3" required>

            <button class="btn btn-success w-100">Save Expense</button>
        </form>

    </div>
</div>

</body>
</html>
