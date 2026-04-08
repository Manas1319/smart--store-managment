<?php
require "db.php";

// ------------------- TOTAL SALES --------------------
$ts = mysqli_fetch_assoc(mysqli_query($dbcon,
"SELECT SUM(sale) AS total_sale FROM sale"))['total_sale'];

// ------------------- TOTAL EXPENSE ------------------
$te = mysqli_fetch_assoc(mysqli_query($dbcon,
"SELECT SUM(electricbill + salary + price) AS total_expense FROM exspend"))['total_expense'];

// ------------------- TOTAL PROFIT / LOSS ------------
$total_profit = $ts - $te;
$total_loss = ($total_profit < 0) ? abs($total_profit) : 0;

// ==================== TODAY DATA ====================
$today = date("Y-m-d");

// TODAY SALE
$today_sale = mysqli_fetch_assoc(mysqli_query($dbcon,
"SELECT SUM(sale) AS ts FROM sale WHERE date='$today'"))['ts'];

// TODAY EXPENSE
$today_expense = mysqli_fetch_assoc(mysqli_query($dbcon,
"SELECT SUM(electricbill + salary + price) AS te FROM exspend WHERE date='$today'"))['te'];

$today_profit = $today_sale - $today_expense;
$today_loss = ($today_profit < 0) ? abs($today_profit) : 0;

// ==================== WEEK DATA ======================
$week_start = date("Y-m-d", strtotime("last monday"));
$week_end   = date("Y-m-d", strtotime("next sunday"));

$week_sale = mysqli_fetch_assoc(mysqli_query($dbcon,
"SELECT SUM(sale) AS ws FROM sale
 WHERE date BETWEEN '$week_start' AND '$week_end'"))['ws'];

$week_expense = mysqli_fetch_assoc(mysqli_query($dbcon,
"SELECT SUM(electricbill + salary + price) AS we FROM exspend 
 WHERE date BETWEEN '$week_start' AND '$week_end'"))['we'];

$week_profit = $week_sale - $week_expense;
$week_loss = ($week_profit < 0) ? abs($week_profit) : 0;

// =================== MONTH DATA ======================
$month = date("Y-m");

$month_sale = mysqli_fetch_assoc(mysqli_query($dbcon,
"SELECT SUM(sale) AS ms FROM sale
 WHERE DATE_FORMAT(date,'%Y-%m')='$month'"))['ms'];

$month_expense = mysqli_fetch_assoc(mysqli_query($dbcon,
"SELECT SUM(electricbill + salary + price) AS me FROM exspend 
 WHERE DATE_FORMAT(date,'%Y-%m')='$month'"))['me'];

$month_profit = $month_sale - $month_expense;
$month_loss = ($month_profit < 0) ? abs($month_profit) : 0;

// =================== YEAR DATA =======================
$year = date("Y");

$year_sale = mysqli_fetch_assoc(mysqli_query($dbcon,
"SELECT SUM(sale) AS ys FROM sale
 WHERE YEAR(date)='$year'"))['ys'];

$year_expense = mysqli_fetch_assoc(mysqli_query($dbcon,
"SELECT SUM(electricbill + salary + price) AS ye FROM exspend 
 WHERE YEAR(date)='$year'"))['ye'];

$year_profit = $year_sale - $year_expense;
$year_loss = ($year_profit < 0) ? abs($year_profit) : 0;

?>
<!DOCTYPE html>
<html>
<head>
<title>Shopping Mall Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.card{
    border-radius:15px;
}
</style>
</head>

<body class="bg-light">

<div class="container mt-4">

<h2 class="text-center mb-4">📊  GiftBasket Dashboard</h2>

<div class="row">

<!-- TOTAL PROFIT -->
<div class="col-md-3">
<div class="card shadow p-3 text-center bg-success text-white">
<h5>Total Profit</h5>
<h3>₹<?php echo $total_profit; ?></h3>
</div></div>

<!-- TOTAL LOSS -->
<div class="col-md-3">
<div class="card shadow p-3 text-center bg-danger text-white">
<h5>Total Loss</h5>
<h3>₹<?php echo $total_loss; ?></h3>
</div></div>

<!-- TODAY PROFIT -->
<div class="col-md-3">
<div class="card shadow p-3 text-center bg-primary text-white">
<h5>Today Profit</h5>
<h3>₹<?php echo $today_profit; ?></h3>
</div></div>

<!-- TODAY LOSS -->
<div class="col-md-3">
<div class="card shadow p-3 text-center bg-warning text-dark">
<h5>Today Loss</h5>
<h3>₹<?php echo $today_loss; ?></h3>
</div></div>

</div> <!-- row -->

<br>

<div class="row">

<!-- WEEK PROFIT -->
<div class="col-md-3">
<div class="card shadow p-3 text-center bg-info text-white">
<h5>Weekly Profit</h5>
<h3>₹<?php echo $week_profit; ?></h3>
</div></div>

<!-- WEEK LOSS -->
<div class="col-md-3">
<div class="card shadow p-3 text-center bg-secondary text-white">
<h5>Weekly Loss</h5>
<h3>₹<?php echo $week_loss; ?></h3>
</div></div>

<!-- MONTH PROFIT -->
<div class="col-md-3">
<div class="card shadow p-3 text-center bg-dark text-white">
<h5>Monthly Profit</h5>
<h3>₹<?php echo $month_profit; ?></h3>
</div></div>

<!-- MONTH LOSS -->
<div class="col-md-3">
<div class="card shadow p-3 text-center bg-danger text-white">
<h5>Monthly Loss</h5>
<h3>₹<?php echo $month_loss; ?></h3>
</div></div>

</div> <!-- row -->

<br>

<div class="row">

<!-- YEAR PROFIT -->
<div class="col-md-6">
<div class="card shadow p-3 text-center bg-success text-white">
<h5>Yearly Profit</h5>
<h3>₹<?php echo $year_profit; ?></h3>
</div></div>

<!-- YEAR LOSS -->
<div class="col-md-6">
<div class="card shadow p-3 text-center bg-danger text-white">
<h5>Yearly Loss</h5>
<h3>₹<?php echo $year_loss; ?></h3>
</div></div>

</div>

<br><br>

<h4 class="text-center">🏪 Store-wise Sale, Expense, Profit, Loss</h4>

<table class="table table-bordered mt-3">
<thead class="table-dark">
<tr>
<th>Store Name</th>
<th>Total Sales</th>
<th>Total Expense</th>
<th>Profit</th>
<th>Loss</th>
</tr>
</thead>

<tbody>

<?php
$stores = mysqli_query($dbcon, "SELECT DISTINCT name FROM sale");

while($s = mysqli_fetch_assoc($stores)){
    $name = $s['name'];

    $s_sale = mysqli_fetch_assoc(mysqli_query($dbcon,
    "SELECT SUM(sale) AS t FROM sale WHERE name='$name'"))['t'];

    $s_expense = mysqli_fetch_assoc(mysqli_query($dbcon,
    "SELECT SUM(electricbill + salary + price) AS t FROM exspend WHERE name='$name'"))['t'];

    $s_profit = $s_sale - $s_expense;
    $s_loss = ($s_profit < 0) ? abs($s_profit) : 0;

    echo "
    <tr>
        <td>$name</td>
        <td>₹$s_sale</td>
        <td>₹$s_expense</td>
        <td>₹$s_profit</td>
        <td>₹$s_loss</td>
    </tr>";
}
?>

</tbody>
</table>

</div>
</body>
</html>
