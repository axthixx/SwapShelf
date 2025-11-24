<?php
// Start session at the VERY TOP
session_start();

// Handle Excel export BEFORE any HTML output
if(isset($_POST['export'])){
    include_once("../dboperation.php");
    $obj = new dboperation();
    
    $admin_id_1 = 1;
    $admin_id_2 = 101;

    $sql = "SELECT p.*, b.book_name 
            FROM tbl_payment p
            INNER JOIN tbl_booklist b ON p.book_id = b.book_id
            WHERE b.b_type = 'Admin' 
            AND (b.b_ownerid = '$admin_id_1' OR b.b_ownerid = '$admin_id_2')
            ORDER BY p.pay_date DESC";

    $res = $obj->executequery($sql);

    // Set headers for Excel download
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=payment_history_" . date('Y-m-d') . ".xls");

    // Output HTML table that Excel will understand
    echo '<html>
    <head>
        <meta charset="UTF-8">
        <style>
            table { border-collapse: collapse; width: 100%; }
            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
            th { background-color: #f2f2f2; }
        </style>
    </head>
    <body>
        <h2>Payment History</h2>
        <table>
            <tr>
                <th>Sl.No</th>
                <th>Book Name</th>
                <th>Amount</th>
                <th>Payment Status</th>
                <th>Date</th>
            </tr>';

    $sl = 1;
    while($r = mysqli_fetch_array($res)){
        $book_name = $r['book_name'];
        $pamount = $r['p_totalamount'];
        $pstatus = ucfirst($r['p_status']);
        $pay_date = date("d-m-Y", strtotime($r['pay_date']));
        
        echo '<tr>';
        echo '<td>' . $sl . '</td>';
        echo '<td>' . $book_name . '</td>';
        echo '<td>' . $pamount . '</td>';
        echo '<td>' . $pstatus . '</td>';
        echo '<td>' . $pay_date . '</td>';
        echo '</tr>';
        
        $sl++;
    }
    
    echo '</table>
    </body>
    </html>';
    exit;
}

// Now include header and show normal page
include_once("header.php");
include_once("../dboperation.php");
$obj = new dboperation();
$admin_id_1 = 1;
$admin_id_2 = 101;
?>

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
      <div>
        <h3 class="fw-bold mb-3">My Book Payment History</h3>
        <h6 class="op-7 mb-2">Shows payments for books you have listed</h6>
      </div>
      <div class="ms-md-auto py-2 py-md-0">
        <a href="index.php" class="btn btn-label-info btn-round me-2">Back to Dashboard</a>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12">
        <div class="card card-round">
          <div class="card-header">
            <div class="card-head-row card-tools-still-right">
              <div class="card-title">Payment Details</div>
            </div>
          </div>

          <div class="card-body p-0">

            <!-- Download Excel Button -->
            <div class="text-end p-3">
              <form method="post">
                <input type="hidden" name="export" value="true">
                <button type="submit" class="btn btn-success btn-sm">
                  <i class="fa fa-download me-1"></i> Download Excel Report
                </button>
              </form>
            </div>

            <div class="table-responsive">
              <table class="table align-items-center mb-0">
                <thead class="thead-light">
                  <tr>
                    <th>Sl.No</th>
                    <th>Book Name</th>
                    <th class="text-end">Amount</th>
                    <th class="text-end">Payment Status</th>
                    <th>Date</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $sql = "SELECT p.*, b.book_name 
                          FROM tbl_payment p
                          INNER JOIN tbl_booklist b ON p.book_id = b.book_id
                          WHERE b.b_type = 'Admin' AND (b.b_ownerid = '$admin_id_1' OR b.b_ownerid = '$admin_id_2')
                          ORDER BY p.pay_date DESC";

                  $res = $obj->executequery($sql);
                  $sl = 1;

                  if (mysqli_num_rows($res) > 0) {
                      while ($r = mysqli_fetch_array($res)) {
                          $book_name = $r['book_name'];
                          $pamount = $r['p_totalamount'];
                          $pstatus = ucfirst($r['p_status']);
                          $pay_date = date("d-m-Y", strtotime($r['pay_date']));

                          if ($pamount > 0) {
                              $ptext = "₹" . number_format($pamount, 2) . " Received";
                              $pcolor = "text-success fw-bold";
                          } elseif ($pamount < 0) {
                              $ptext = "₹" . number_format(abs($pamount), 2) . " Paid";
                              $pcolor = "text-danger fw-bold";
                          } else {
                              $ptext = "—";
                              $pcolor = "text-muted";
                          }
                          ?>
                          <tr>
                            <td><?php echo $sl++; ?></td>
                            <td><?php echo $book_name; ?></td>
                            <td class="text-end <?php echo $pcolor; ?>"><?php echo $ptext; ?></td>
                            <td class="text-end"><?php echo $pstatus; ?></td>
                            <td><?php echo $pay_date; ?></td>
                          </tr>
                          <?php
                      }
                  } else {
                      echo "<tr><td colspan='5' class='text-center text-muted py-3'>No payments found.</td></tr>";
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>

          <div class="card-footer text-end">
            <button onclick="window.print()" class="btn btn-label-info btn-round">
              <i class="fa fa-print me-1"></i> Print
            </button>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once("footer.php"); ?>