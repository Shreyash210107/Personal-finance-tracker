<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$conn = mysqli_connect("localhost","root","","contactdb21");
$result = mysqli_query($conn,"SELECT * FROM transactions") or die("MySQL Error: " . mysqli_error($conn));

$total_income = 0;
$total_expense = 0;

?>
<!DOCTYPE html>
<html>
<head>
    <title>Transaction History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: #f8f9fc; padding-top: 20px;">

<div class="container">
    <h2 style='text-align:center;color:#4e73df; margin-bottom: 30px;'>Transaction History for <?php echo $_SESSION['username']; ?></h2>
    
    <table class='table table-bordered text-center shadow-sm' style='width:100%;margin:auto;background:white;'>
        <tr style='background:#4e73df;color:white;'>
            <th>ID</th>
            <th>Title</th>
            <th>Amount</th>
            <th>Type</th>
            <th>Date</th>
        </tr>
        <?php
        while($row = mysqli_fetch_assoc($result)) {
            // Calculate totals as we loop through the rows
            if ($row['type'] == 'Income') {
                $total_income += $row['amount'];
            } elseif ($row['type'] == 'Expense') {
                $total_expense += $row['amount'];
            }

            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".$row['title']."</td>";
            echo "<td>₹".$row['amount']."</td>"; // Added ₹ symbol, change if needed
            
            // Optional: Color code the type for better UI
            $color = ($row['type'] == 'Income') ? 'text-success fw-bold' : 'text-danger fw-bold';
            echo "<td class='$color'>".$row['type']."</td>";
            
            echo "<td>".$row['date']."</td>";
            echo "</tr>";
        }
        ?>
    </table>

    <div class="row mt-4 mb-4 text-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-left-success py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Income</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">₹<?php echo $total_income; ?></div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-left-danger py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Total Expenses</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">₹<?php echo $total_expense; ?></div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center">
        <a href="index.php" class="btn btn-primary px-5" style="border-radius:10px;">Back to Form</a>
    </div>
</div>

</body>
</html>