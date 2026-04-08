<?php
require "db.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Mall | Display Sales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f1f2f6;
        }
        .card {
            border-radius: 15px;
        }
        .header-text {
            font-weight: 600;
            font-size: 24px;
        }
        table th {
            background: #2ed573 !important;
            color: white;
        }
        .btn-edit {
            background: #1e90ff;
            color: white;
        }
        .btn-delete {
            background: #ff4757;
            color: white;
        }
    </style>
</head>

<body>

<div class="container mt-5">
    <div class="card shadow p-4">

        <h3 class="header-text text-center mb-4">📊 All Sales Records</h3>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Store</th>
                    <th>Sale Amount (₹)</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $query = "SELECT * FROM sale ORDER BY date DESC";
                $run = mysqli_query($dbcon, $query);

                while($row = mysqli_fetch_assoc($run)){
                    echo "
                    <tr>
                        <td>".$row['date']."</td>
                        <td>".$row['name']."</td>
                        <td>".$row['sale']."</td>

                        <td>
                            <a href='sale_edit.php?id=".$row['id']."' class='btn btn-edit btn-sm'>Edit</a>
                            <a href='delete.php?id=".$row['id']."' class='btn btn-delete btn-sm'
                               onclick='return confirm(\"Are you sure?\");'>Delete</a>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>

        <a href="add_sale.php" class="btn btn-success w-100">➕ Add New Sales</a>

    </div>
</div>

</body>
</html>
