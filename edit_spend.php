<?php
require "db.php";

$id = $_GET['id'];

$q = "SELECT * FROM exspend WHERE id='$id'";
$run = mysqli_query($dbcon, $q);
$data = mysqli_fetch_assoc($run);

if(isset($_POST['update'])){
    $date = $_POST['date'];
    $name = $_POST['name'];
    $electricbill = $_POST['electricbill'];
    $salary = $_POST['salary'];
    $price = $_POST['price'];

    $update = "
    UPDATE exspend 
    SET date='$date', name='$name', electricbill='$electricbill', salary='$salary', price='$price' 
    WHERE id='$id'";

    mysqli_query($dbcon, $update);

    echo "<script>
            alert('Expense Updated');
            window.location='display_expense.php';
          </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Expense</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">

        <h3 class="text-center mb-4">✏ Edit Expense</h3>

        <form method="POST">

            <label>Date</label>
            <input type="date" name="date" class="form-control mb-3" value="<?php echo $data['date']; ?>" required>

            <label>Store Name</label>
            <select name="name" class="form-select mb-3">
                <option <?php if($data['name']=="Giftbasket City Center") echo "selected"; ?>>Reliance Trends</option>
                <option <?php if($data['name']=="Giftbasket Newtown") echo "selected"; ?>>Pantaloons</option>
                <option <?php if($data['name']=="Giftbasket Jadavpur") echo "selected"; ?>>Max Fashion</option>
                <option <?php if($data['name']=="Giftbasket Dumdum") echo "selected"; ?>>Brand Factory</option>
                <option <?php if($data['name']=="Giftbasket Esplanade") echo "selected"; ?>>Local Shop 1</option>
                
            </select>

            <label>Electric Bill</label>
            <input type="number" name="electricbill" class="form-control mb-3" value="<?php echo $data['electricbill']; ?>" required>

            <label>Employee Salary</label>
            <input type="number" name="salary" class="form-control mb-3" value="<?php echo $data['salary']; ?>" required>

            <label>Product Price</label>
            <input type="number" name="price" class="form-control mb-3" value="<?php echo $data['price']; ?>" required>

            <button name="update" class="btn btn-primary w-100">Update</button>

        </form>

    </div>
</div>

</body>
</html>
