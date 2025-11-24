<?php
include("../dboperation.php");
$obj = new dboperation();

// Check if export triggered
$export = isset($_POST['export']);

// Fetch summary stats once
$sql_cust = "SELECT COUNT(*) AS total_customers FROM tbl_user";
$res1 = $obj->executequery($sql_cust);
$row1 = mysqli_fetch_assoc($res1);
$total_customers = $row1['total_customers'] ?? 0;

$sql_pay = "SELECT COUNT(*) AS total_purchases, SUM(p_totalamount) AS total_payments FROM tbl_payment WHERE p_status='Paid'";
$res2 = $obj->executequery($sql_pay);
$row2 = mysqli_fetch_assoc($res2);
$total_purchases = $row2['total_purchases'] ?? 0;
$total_payments  = $row2['total_payments'] ?? 0;

$sql_ex = "SELECT COUNT(*) AS total_exchanges FROM tbl_exchange_request";
$res3 = $obj->executequery($sql_ex);
$row3 = mysqli_fetch_assoc($res3);
$total_exchanges = $row3['total_exchanges'] ?? 0;

$sql_book = "SELECT COUNT(*) AS total_bookings FROM tbl_cartdetails";
$res4 = $obj->executequery($sql_book);
$row4 = mysqli_fetch_assoc($res4);
$total_bookings = $row4['total_bookings'] ?? 0;

// Export Excel when requested
if($export){
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=swapshelf_overall_report.xls");

    echo "Metric\tValue
";
    echo "Total Customers\t$total_customers
";
    echo "Total Purchases\t$total_purchases
";
    echo "Total Payments\t$total_payments
";
    echo "Total Exchanges\t$total_exchanges
";
    echo "Total Bookings\t$total_bookings
";
    exit;
}
?>

<?php include_once("header.php"); ?>

<style>
  .download-button-fixed {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 1000;
  }
</style>

<div class="container py-5">
    <h2 class="text-center mb-5">SwapShelf Overall Report</h2>

    <!-- Summary Cards -->
    <div class="row text-center mb-5">
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm p-3">
                <h4><?php echo $total_customers; ?></h4>
                <p class="text-muted">Customers</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm p-3">
                <h4><?php echo $total_purchases; ?></h4>
                <p class="text-muted">Purchases</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm p-3">
                <h4>₹<?php echo $total_payments ?: 0; ?></h4>
                <p class="text-muted">Payments</p>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card shadow-sm p-3">
                <h4><?php echo $total_exchanges; ?></h4>
                <p class="text-muted">Exchanges</p>
            </div>
        </div>
    </div>
<!-- Excel Download Button -->
    <div class="text-center mb-4">
    <form method="post">
        <input type="hidden" name="export" value="true">
        <button type="submit" class="btn btn-success">Download Excel Report</button>
    </form>
</div>

    <!-- Chart -->
    <div class="card p-4 shadow">
        <h5 class="text-center mb-4">Transactions Overview</h5>
        <div style="max-width:600px; margin:0 auto;">
            <canvas id="overviewChart"></canvas>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('overviewChart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Purchases', 'Exchanges', 'Bookings'],
        datasets: [{
            data: [<?php echo $total_purchases; ?>, <?php echo $total_exchanges; ?>, <?php echo $total_bookings; ?>],
            backgroundColor: ['#4e73df', '#1cc88a', '#f6c23e'],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});
</script>

<?php include_once("footer.php"); ?>