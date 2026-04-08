<?php
require "db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Expense List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">

        <h3 class="text-center mb-4">📊 Expense Records</h3>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Store</th>
                    <th>Electric Bill</th>
                    <th>Salary</th>
                    <th>Product Price</th>
                    <th>Edit</th>
                </tr>
            </thead>

            <tbody>
            <?php
            $query = "SELECT * FROM exspend ORDER BY id DESC";
            $run = mysqli_query($dbcon, $query);

            while($row = mysqli_fetch_assoc($run)){
                echo "
                <tr>
                    <td>".$row['id']."</td>
                    <td>".$row['date']."</td>
                    <td>".$row['name']."</td>
                    <td>".$row['electricbill']."</td>
                    <td>".$row['salary']."</td>
                    <td>".$row['price']."</td>
                    
                    <td>
                        <a href='edit_spend.php?id=".$row['id']."' class='btn btn-warning btn-sm'>Edit</a>
                    </td>
                </tr>
                ";
            }
            ?>
            </tbody>
        </table>

        <a href="add_expen.php" class="btn btn-success w-100 mt-3">➕ Add New Expense</a>

    </div>
</div>

</body>
</html>
