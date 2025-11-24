<?php 
include_once('./header.php');
include("../dboperation.php");

$obj = new dboperation();

$sqlReceived = "SELECT tbl_exchange_request.*, 
                       b1.book_name AS offered_book, b1.book_img AS offered_img, b1.book_price AS offered_price,
                       b2.book_name AS requested_book, b2.book_img AS requested_img, b2.book_price AS requested_price,
                       u.username AS offered_owner
                FROM tbl_exchange_request
                JOIN tbl_booklist b1 ON tbl_exchange_request.off_bookid = b1.book_id
                JOIN tbl_booklist b2 ON tbl_exchange_request.req_bookid = b2.book_id
                JOIN tbl_user u ON tbl_exchange_request.off_ownerid = u.user_id
                WHERE tbl_exchange_request.req_ownerid IN (1, 101)
  AND b2.b_type = 'Admin'";


$result = $obj->executequery($sqlReceived);
?>

<br><br><br>
<div class="col-md-12">
  <div class="card card-round">
    <div class="card-header">
      <div class="card-head-row card-tools-still-right">
        <div class="card-title">Requests for Owner ID = Admin</div>
      </div>
    </div>

    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table align-items-center mb-0">
          <thead class="thead-light">
            <tr>
              <th scope="col">Their Book</th>
              <th scope="col"> Price</th>
              <th scope="col">Requested Book</th>
              <th scope="col">Requested Price</th>
              <th scope="col">You Got</th>
              <th scope="col">Offered By</th>
              <th scope="col">Status</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while($r = mysqli_fetch_array($result)) { 
             $pay_amount = abs($r['offered_price'] - $r['requested_price']);

            ?>
            <tr>
              <td>
                <img src="../uploads/<?php echo $r['offered_img']; ?>" width="50" height="50">
                <?php echo $r['offered_book']; ?>
              </td>
              <td>₹<?php echo $r['offered_price']; ?></td>
              <td>
                <img src="../uploads/<?php echo $r['requested_img']; ?>" width="50" height="50">
                <?php echo $r['requested_book']; ?>
              </td>
              <td>₹<?php echo $r['requested_price']; ?></td>
              <td>
                ₹<?php 
                  if($pay_amount > 0) {
                    echo $pay_amount;
                  } elseif($pay_amount < 0) {
                    echo $pay_amount;
                  } else {
                    echo "Both prices are equal";
                  }
                ?>
              </td>
              <td><?php echo $r['off_ownerid']; ?></td>
              <td><?php echo $r['exchange_status']; ?></td>
              <td>
                <form action ="Ad_update_ex_status.php" method="post">
                <input type="hidden" name="requestid" value="<?php echo $r['exchange_id']; ?>">
               <button type="submit" name="Accepted" value="Accepted" class="btn btn-success btn-sm">Accept</button>
               <button type="submit" name="Rejected" value="Rejected" class="btn btn-danger btn-sm">Reject</button>
                </form>
              </td>
            </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  <!-- </div>
</div>
                </div> -->
<?php include_once("footer.php") ?>
