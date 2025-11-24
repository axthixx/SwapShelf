<?php
session_start();
include('header.php');
include_once("../dboperation.php");
$obj = new dboperation();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to view your activity history'); window.location='../Guest/login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

// 1️⃣ Fetch purchases (single books and cart)
$sql_pay = "SELECT p.*, b.book_name, b.author, b.book_img, 'Purchase' AS action_type
            FROM tbl_payment p
            LEFT JOIN tbl_booklist b ON p.book_id = b.book_id
            WHERE p.user_id = '$user_id'";
$res_pay = $obj->executequery($sql_pay);

// 2️⃣ Fetch exchanges
$sql_ex = "SELECT e.*, 
                  br.book_name AS req_book, br.book_price AS req_price,
                  bo.book_name AS off_book, bo.book_price AS off_price,
                  'Exchange' AS action_type
            FROM tbl_exchange_request e
            LEFT JOIN tbl_booklist br ON e.req_bookid = br.book_id
            LEFT JOIN tbl_booklist bo ON e.off_bookid = bo.book_id
            WHERE e.req_ownerid = '$user_id' OR e.off_ownerid = '$user_id'";
$res_ex = $obj->executequery($sql_ex);

// 3️⃣ Merge results
$history = [];
while ($row = mysqli_fetch_assoc($res_pay)) $history[] = $row;
while ($row = mysqli_fetch_assoc($res_ex)) $history[] = $row;

// 4️⃣ Sort by date descending
usort($history, function($a, $b) {
    $dateA = !empty($a['pay_date']) ? strtotime($a['pay_date']) : strtotime($a['exchange_date']);
    $dateB = !empty($b['pay_date']) ? strtotime($b['pay_date']) : strtotime($b['exchange_date']);
    return $dateB - $dateA;
});
?>

<section class="py-5 my-5">
  <div class="container">
    <h2 class="text-center mb-5">Your Activity History</h2>

    <div class="card shadow-sm">
      <div class="card-header bg-primary text-white">
        <h4 class="mb-0">All Activities</h4>
      </div>
      <div class="card-body">
        <?php if (!empty($history)) { ?>
          <div class="table-responsive">
            <table class="table table-bordered align-middle text-center">
              <thead class="table-light">
                <tr>
                  <th>SL. No.</th>
                  <th>Action</th>
                  <th>Book</th>
                  <th>Other Book / Author</th>
                  <th>Amount</th>
                  <th>Status</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                <?php $sl = 1; foreach ($history as $h) { ?>
                  <tr>
                    <td><?php echo $sl++; ?></td>
                    <td><?php echo $h['action_type']; ?></td>

                    <?php if ($h['action_type'] === 'Purchase') { 
                          $isCart = empty($h['book_id']); // Cart if book_id is empty
                    ?>
                        <td class="d-flex align-items-center">
                          <?php if (!$isCart) { ?>
                            <img src="../uploads/<?php echo $h['book_img']; ?>" alt="Book" width="50" height="70" class="me-2 rounded">
                            <?php echo htmlspecialchars($h['book_name'] ?? ''); ?>
                          <?php } else { ?>
                            Cart Purchase
                          <?php } ?>
                        </td>
                        <td>
                        <?php echo !$isCart ? htmlspecialchars($h['author'] ?? '') : '-'; ?>
                        </td>
                        <td>₹<?php echo number_format($h['p_totalamount'], 2); ?></td>
                        <td><span class="badge bg-success"><?php echo ucfirst($h['p_status']); ?></span></td>
                        <td><?php echo !empty($h['pay_date']) ? date("d M Y, h:i A", strtotime($h['pay_date'])) : '-'; ?></td>

                    <?php } else { // Exchange ?>
                    <td><?php echo htmlspecialchars($h['req_book'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($h['off_book'] ?? ''); ?></td>

                        <?php
                        $extraAmount = 0;
                        if (isset($h['req_price'], $h['off_price']) && $h['off_price'] < $h['req_price']) {
                            $extraAmount = $h['req_price'] - $h['off_price'];
                        }
                        ?>
                        <td><?php echo $extraAmount > 0 ? '₹' . number_format($extraAmount,2) : '-'; ?></td>

                        <?php 
                          $statusClass = match(strtolower($h['exchange_status'])) {
                            'accepted' => 'bg-success',
                            'rejected' => 'bg-danger',
                            'pending' => 'bg-warning',
                            'paid' => 'bg-primary',
                            default => 'bg-secondary'
                          };
                        ?>
                        <td><span class="badge <?php echo $statusClass; ?>">
                          <?php echo ucfirst($h['exchange_status']); ?>
                        </span></td>

                        <td><?php echo !empty($h['exchange_date']) ? date("d M Y, h:i A", strtotime($h['exchange_date'])) : '-'; ?></td>
                    <?php } ?>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        <?php } else { ?>
          <p class="text-center text-muted">No activity history available.</p>
        <?php } ?>
      </div>
    </div>
  </div>
</section>

<?php include('footer.php'); ?>
