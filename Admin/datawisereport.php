<?php
// Handle Excel export FIRST - before any includes
if(isset($_POST['export'])){
    include("../dboperation.php");
    $obj = new dboperation();
    $transactions = [];
    $from = $_POST['fromdate'];
    $to = $_POST['todate'];

    // --- 1. PURCHASES (from tbl_payment) ---
    $sql_purchase = "SELECT 
                        u.user_id,
                        u.originalname,
                        u.uemail,
                        u.address,
                        p.p_totalamount AS amount,
                        p.pay_date AS trans_date,
                        'Purchase' AS trans_type
                    FROM tbl_payment p
                    INNER JOIN tbl_user u ON p.user_id = u.user_id
                    WHERE p.pay_date BETWEEN '$from' AND '$to'
                    AND p.p_status = 'Paid'";

    $res1 = $obj->executequery($sql_purchase);
    while ($row = mysqli_fetch_array($res1)) {
        $transactions[] = $row;
    }

    // --- 2. EXCHANGES (from tbl_exchange_request) ---
    $sql_exchange = "SELECT 
                        u.user_id,
                        u.originalname,
                        u.uemail,
                        u.address,
                        0 AS amount,
                        e.exchange_date AS trans_date,
                        'Exchange' AS trans_type
                    FROM tbl_exchange_request e
                    INNER JOIN tbl_user u ON e.req_ownerid = u.user_id
                    WHERE e.exchange_date BETWEEN '$from' AND '$to'";

    $res2 = $obj->executequery($sql_exchange);
    while ($row = mysqli_fetch_array($res2)) {
        $transactions[] = $row;
    }

    // Excel export headers - NO OUTPUT BEFORE THIS
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=transaction_report.xls");

    echo '<table border="1">
            <tr>
                <th>User ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Transaction Type</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>';

    foreach($transactions as $t){
        echo '<tr>';
        echo '<td>' . $t['user_id'] . '</td>';
        echo '<td>' . $t['originalname'] . '</td>';
        echo '<td>' . $t['uemail'] . '</td>';
        echo '<td>' . $t['address'] . '</td>';
        echo '<td>' . $t['trans_type'] . '</td>';
        echo '<td>' . $t['amount'] . '</td>';
        echo '<td>' . $t['trans_date'] . '</td>';
        echo '</tr>';
    }
    
    echo '</table>';
    exit;
}

// Now include the normal page
include_once("header.php");
include("../dboperation.php");
$obj = new dboperation();
$transactions = [];
$from = $to = '';

if (isset($_POST['filter'])) {
    $from = $_POST['fromdate'];
    $to = $_POST['todate'];

    // --- 1. PURCHASES (from tbl_payment) ---
    $sql_purchase = "SELECT 
                        u.user_id,
                        u.originalname,
                        u.uemail,
                        u.address,
                        p.p_totalamount AS amount,
                        p.pay_date AS trans_date,
                        'Purchase' AS trans_type
                    FROM tbl_payment p
                    INNER JOIN tbl_user u ON p.user_id = u.user_id
                    WHERE p.pay_date BETWEEN '$from' AND '$to'
                    AND p.p_status = 'Paid'";

    $res1 = $obj->executequery($sql_purchase);
    while ($row = mysqli_fetch_array($res1)) {
        $transactions[] = $row;
    }

    // --- 2. EXCHANGES (from tbl_exchange_request) ---
    $sql_exchange = "SELECT 
                        u.user_id,
                        u.originalname,
                        u.uemail,
                        u.address,
                        0 AS amount,
                        e.exchange_date AS trans_date,
                        'Exchange' AS trans_type
                    FROM tbl_exchange_request e
                    INNER JOIN tbl_user u ON e.req_ownerid = u.user_id
                    WHERE e.exchange_date BETWEEN '$from' AND '$to'";

    $res2 = $obj->executequery($sql_exchange);
    while ($row = mysqli_fetch_array($res2)) {
        $transactions[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<br><br><br>
<title>Swapshelf Datawise Report</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4 text-center">📅 Swapshelf Datawise Transaction Report</h2>

    <!-- Filter Form -->
    <form method="post" class="row g-3 mb-4">
        <div class="col-md-4">
            <label class="form-label">From Date</label>
            <input type="date" name="fromdate" value="<?php echo $from; ?>" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">To Date</label>
            <input type="date" name="todate" value="<?php echo $to; ?>" class="form-control" required>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" name="filter" class="btn btn-primary w-100">Filter</button>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" name="export" class="btn btn-success w-100">Export Excel</button>
        </div>
    </form>

    <?php if (!empty($transactions)) {
        $total = 0;
    ?>
    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>User ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Transaction Type</th>
                    <th>Amount</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $t) {
                    $total += $t['amount'];
                ?>
                <tr>
                    <td><?php echo $t['user_id']; ?></td>
                    <td><?php echo $t['originalname']; ?></td>
                    <td><?php echo $t['uemail']; ?></td>
                    <td><?php echo $t['address']; ?></td>
                    <td><?php echo $t['trans_type']; ?></td>
                    <td><?php echo $t['amount']; ?></td>
                    <td><?php echo $t['trans_date']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
            <tfoot>
                <tr class="table-secondary">
                    <td colspan="5" class="text-end"><strong>Total Amount:</strong></td>
                    <td colspan="2"><strong>₹<?php echo $total; ?></strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
    <?php } elseif (isset($_POST['filter'])) { ?>
        <p class="text-center text-danger">No transactions found in this date range.</p>
    <?php } ?>
</div>

<?php include_once("footer.php"); ?>
</body>
</html>