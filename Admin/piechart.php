<?php
include("../dboperation.php"); 
$obj = new dboperation();

$from = $to = '';
$purchase_total = 0;
$exchange_total = 0;

// ---------- 1. Handle Excel Export FIRST ----------
if (isset($_POST['export'])) {
    $from = $_POST['fromdate'];
    $to = $_POST['todate'];

    // Purchases
    $sql_purchase = "SELECT SUM(p_totalamount) AS total_purchase
                     FROM tbl_payment
                     WHERE pay_date BETWEEN '$from' AND '$to' 
                     AND p_status = 'Paid'";
    $res1 = $obj->executequery($sql_purchase);
    $row1 = mysqli_fetch_assoc($res1);
    $purchase_total = $row1['total_purchase'] ?? 0;

    // Exchanges
    $sql_exchange = "SELECT COUNT(*) AS total_exchange
                     FROM tbl_exchange_request
                     WHERE exchange_date BETWEEN '$from' AND '$to'";
    $res2 = $obj->executequery($sql_exchange);
    $row2 = mysqli_fetch_assoc($res2);
    $exchange_total = $row2['total_exchange'] ?? 0;

    // Excel headers
    header("Content-Type: application/vnd.ms-excel");

    header("Content-Disposition: attachment; filename=Swapshelf_Transactions_Report.xls");

    echo "Swapshelf Transactions Report\n";
    echo "From Date:\t$from\n";
    echo "To Date:\t$to\n\n";
    echo "Category\tValue\n";
    echo "Total Purchase Amount (₹)\t$purchase_total\n";
    echo "Total Exchanges (Count)\t$exchange_total\n";
    exit;
}

// ---------- 2. THEN include header and show UI ----------
include_once("header.php");

// (Your normal chart + form + filter code below)


// Normal filter operation
if (isset($_POST['filter'])) {
    $from = $_POST['fromdate'];
    $to = $_POST['todate'];

    // Purchases
    $sql_purchase = "SELECT SUM(p_totalamount) AS total_purchase
                     FROM tbl_payment
                     WHERE pay_date BETWEEN '$from' AND '$to' 
                     AND p_status = 'Paid'";
    $res1 = $obj->executequery($sql_purchase);
    $row1 = mysqli_fetch_assoc($res1);
    $purchase_total = $row1['total_purchase'] ?? 0;

    // Exchanges
    $sql_exchange = "SELECT COUNT(*) AS total_exchange
                     FROM tbl_exchange_request
                     WHERE exchange_date BETWEEN '$from' AND '$to'";
    $res2 = $obj->executequery($sql_exchange);
    $row2 = mysqli_fetch_assoc($res2);
    $exchange_total = $row2['total_exchange'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Swapshelf Transactions Report</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">
<div class="container py-5">
    <br><br><br>
    <h2 class="mb-4 text-center">Swapshelf Transactions Report</h2>

    <form method="post" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label">From Date</label>
            <input type="date" name="fromdate" class="form-control" value="<?= $from ?>" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">To Date</label>
            <input type="date" name="todate" class="form-control" value="<?= $to ?>" required>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" name="filter" class="btn btn-primary w-100">Filter</button>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" name="export" class="btn btn-success w-100">Download Excel</button>
        </div>
    </form>

    <?php if (isset($_POST['filter'])) { ?>
    <div class="card p-4 shadow text-center">
        <h5 class="mb-4">Report from <?= $from ?> to <?= $to ?></h5>
        <div style="max-width:500px; margin:0 auto;">
            <canvas id="transactionChart"></canvas>
        </div>
        <br>
        <p><strong>Total Purchase Amount:</strong> ₹<?= $purchase_total ?></p>
        <p><strong>Total Exchanges:</strong> <?= $exchange_total ?></p>
    </div>

    <script>
    const ctx = document.getElementById('transactionChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Purchases (₹)', 'Exchanges (Count)'],
            datasets: [{
                data: [<?= $purchase_total ?>, <?= $exchange_total ?>],
                backgroundColor: ['#4e73df', '#1cc88a'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' },
                title: { display: true, text: 'Swapshelf Purchase vs Exchange Summary' }
            }
        }
    });
    </script>
    <?php } ?>
</div>
<?php include_once("footer.php"); ?>
</body>
</html>