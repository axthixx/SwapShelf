<?php
session_start();
include("header.php");
include_once("../dboperation.php");
$obj = new dboperation();

$customerid = $_SESSION['user_id'];

// Get all accepted exchanges where user is involved
$sql = "
    SELECT e.*, 
           b1.book_name AS offered_book, b1.book_img AS offered_img,
           b2.book_name AS requested_book, b2.book_img AS requested_img,
           u1.username AS offered_owner, u1.address AS offered_address, u1.ucontactno AS offered_phone, u1.uemail AS offered_email,
           u2.username AS requested_owner, u2.address AS requested_address, u2.ucontactno AS requested_phone, u2.uemail AS requested_email
    FROM tbl_exchange_request e
    JOIN tbl_booklist b1 ON e.off_bookid = b1.book_id
    JOIN tbl_booklist b2 ON e.req_bookid = b2.book_id
    JOIN tbl_user u1 ON e.off_ownerid = u1.user_id
    JOIN tbl_user u2 ON e.req_ownerid = u2.user_id
    WHERE e.exchange_status = 'Accepted' 
      AND (e.off_ownerid = '$customerid' OR e.req_ownerid = '$customerid')
";
$result = $obj->executequery($sql);
?>

<div class="container my-5">
  <h3 class="mb-4 text-center">📦 Delivery Details (Accepted Exchanges)</h3>

  <?php if(mysqli_num_rows($result) > 0) { ?>
    <div class="row justify-content-center">
      <?php while($row = mysqli_fetch_array($result)) { ?>
        <div class="col-md-5 mb-4">
          <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-light fw-bold text-center py-2">
              Exchange ID: #<?php echo $row['exchange_id']; ?>
            </div>

            <div class="card-body p-3">
              <!-- Books Involved -->
              <div class="d-flex justify-content-around align-items-center mb-3">
                <div class="text-center">
                  <img src="../uploads/<?php echo $row['offered_img']; ?>" 
                       class="img-fluid rounded" 
                       style="max-height:80px;">
                  <p class="small mt-1 mb-0"><strong><?php echo $row['offered_book']; ?></strong></p>
                </div>
                <div class="text-center">
                  <img src="../uploads/<?php echo $row['requested_img']; ?>" 
                       class="img-fluid rounded" 
                       style="max-height:80px;">
                  <p class="small mt-1 mb-0"><strong><?php echo $row['requested_book']; ?></strong></p>
                </div>
              </div>

              <hr class="my-2">

              <!-- Owner Addresses -->
              <div class="row">
                <div class="col-6">
                  <h6 class="text-primary fw-bold mb-1">Offered By:</h6>
                  <p class="mb-1 small"><strong><?php echo $row['offered_owner']; ?></strong></p>
                  <p class="mb-1 small"><i class="fa fa-home"></i> <?php echo $row['offered_address']; ?></p>
                  <p class="mb-1 small"><i class="fa fa-phone"></i> <?php echo $row['offered_phone']; ?></p>
                  <p class="mb-0 small"><i class="fa fa-envelope"></i> <?php echo $row['offered_email']; ?></p>
                </div>

                <div class="col-6">
                  <h6 class="text-success fw-bold mb-1">Requested By:</h6>
                  <p class="mb-1 small"><strong><?php echo $row['requested_owner']; ?></strong></p>
                  <p class="mb-1 small"><i class="fa fa-home"></i> <?php echo $row['requested_address']; ?></p>
                  <p class="mb-1 small"><i class="fa fa-phone"></i> <?php echo $row['requested_phone']; ?></p>
                  <p class="mb-0 small"><i class="fa fa-envelope"></i> <?php echo $row['requested_email']; ?></p>
                </div>
              </div>

              <hr class="my-2">
              <p class="text-muted text-center small mb-0">
                <strong>Date:</strong> <?php echo $row['exchange_date']; ?>
              </p>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  <?php } else { ?>
    <div class="alert alert-info text-center">No accepted exchanges found yet.</div>
  <?php } ?>
</div>

<?php include("footer.php"); ?>
