<?php
require "db.php";

$id = $_GET['id'];

$q = "SELECT * FROM sale WHERE id='$id'";
$run = mysqli_query($dbcon, $q);
$data = mysqli_fetch_assoc($run);

if(isset($_POST['update'])){
    $date = $_POST['date'];
    $name = $_POST['name'];
    $sale = $_POST['sale'];

    $u = "UPDATE sale SET date='$date', name='$name', sale='$sale' WHERE id='$id'";
    mysqli_query($dbcon, $u);

    echo "<script>alert('Record Updated'); window.location.href='display.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">
    <div class="card shadow p-4">

        <h3>Edit Sales Record</h3>

        <form method="POST">

            <label>Date</label>
            <input type="date" name="date" class="form-control mb-3" value="<?php echo $data['date']; ?>" required>

            <label>Store Name</label>
            <input type="text" name="name" class="form-control mb-3" value="<?php echo $data['name']; ?>" required>

            <label>Sales Amount</label>
            <input type="number" name="sale" class="form-control mb-3" value="<?php echo $data['sale']; ?>" required>

            <button name="update" class="btn btn-primary w-100">Update</button>

        </form>
    </div>
</div>
</body>
</html>
