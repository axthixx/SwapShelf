<?php

//action page for data wise report generation

include("../dboperation.php"); 
$obj = new dboperation();
$transactions = [];
$from = $to = '';
if (isset($_POST['filter'])) {
    $from = $_POST['fromdate'];
    $to = $_POST['todate'];

    // 1. Purchases
    $sql_purchase = "SELECT 
                        u.user_id,
                        u.orginalname,
                        u.uemail,
                        u.address,
                        c.totalamount AS amount,
                        c.bookingdate AS trans_date,
                        'Purchase' AS trans_type
                    FROM tbl_cart c
                    INNER JOIN tbl_cartdetails cd ON c.cart_id = cd.cart_id
                    INNER JOIN tbl_user u ON cd.user_id = u.user_id
                    WHERE c.bookingdate BETWEEN '$from' AND '$to'";

    $res1 = $obj->executequery($sql_purchase);
    while ($row = mysqli_fetch_array($res1)) {
        $transactions[] = $row;
    }

    // 2. Exchanges
    $sql_exchange = "SELECT 
                        u.user_id,
                        u.orginalname,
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
<title>User Transactions Report</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
<h2 class="mb-4 text-center">User Transactions Report</h2>

<form method="post" class="row g-3 mb-4">
    <div class="col-md-4">
        <label class="form-label">From Date</label>
        <input type="date" name="fromdate" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">To Date</label>
        <input type="date" name="todate" class="form-control" required>
    </div>
    <div class="col-md-4 d-flex align-items-end">
        <button type="submit" name="filter" class="btn btn-primary w-100">Filter</button>
    </div>
</form>

<?php if (!empty($transactions)) { ?>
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
        <?php foreach ($transactions as $t) { ?>
            <tr>
                <td><?php echo $t['user_id']; ?></td>
                <td><?php echo $t['orginalname']; ?></td>
                <td><?php echo $t['uemail']; ?></td>
                <td><?php echo $t['address']; ?></td>
                <td><?php echo $t['trans_type']; ?></td>
                <td><?php echo $t['amount']; ?></td>
                <td><?php echo $t['trans_date']; ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
<?php } elseif (isset($_POST['filter'])) { ?>
<p class="text-center text-danger">No transactions found in this date range.</p>
<?php } ?>
</div>
</body>
</html>