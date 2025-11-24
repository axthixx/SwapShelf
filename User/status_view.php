<?php
session_start();
include("header.php");
include_once("../dboperation.php");
$obj = new dboperation();

$customerid = $_SESSION['user_id'];

// Sent Requests
$sqlSent = "SELECT tbl_exchange_request.*, 
                   b1.book_name AS offered_book, b1.book_img AS offered_img, b1.book_price AS offered_price,
                   b2.book_name AS requested_book, b2.book_img AS requested_img, b2.book_price AS requested_price,
                   u.username AS requested_owner
            FROM tbl_exchange_request
            JOIN tbl_booklist b1 ON tbl_exchange_request.off_bookid = b1.book_id
            JOIN tbl_booklist b2 ON tbl_exchange_request.req_bookid = b2.book_id
            JOIN tbl_user u ON tbl_exchange_request.req_ownerid = u.user_id
            WHERE tbl_exchange_request.off_ownerid = '$customerid'";
$resSent = $obj->executequery($sqlSent);

// Received Requests
$sqlReceived = "SELECT tbl_exchange_request.*, 
                       b1.book_name AS offered_book, b1.book_img AS offered_img, b1.book_price AS offered_price,
                       b2.book_name AS requested_book, b2.book_img AS requested_img, b2.book_price AS requested_price,
                       u.username AS offered_owner
                FROM tbl_exchange_request
                JOIN tbl_booklist b1 ON tbl_exchange_request.off_bookid = b1.book_id
                JOIN tbl_booklist b2 ON tbl_exchange_request.req_bookid = b2.book_id
                JOIN tbl_user u ON tbl_exchange_request.off_ownerid = u.user_id
                WHERE tbl_exchange_request.req_ownerid = '$customerid'";
$resReceived = $obj->executequery($sqlReceived);
?>

<div class="container my-5">
    <h3><?php echo $customerid ; ?></h3>
    <h3 class="mb-4"> My Exchange Requests</h3>

    <!-- Sent Requests -->
    <h5 class="mt-4">Sent Requests</h5>
    <div class="row">
        <?php if(mysqli_num_rows($resSent) > 0) { ?>
            <?php while ($row = mysqli_fetch_array($resSent)) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0 rounded-3 h-100">
                        <!-- Book Images -->
                        <div class="d-flex justify-content-around p-2">
                            <div class="text-center">
                                <img src="../Uploads/<?php echo $row['offered_img']; ?>" 
                                     class="img-fluid rounded" style="max-height:120px;">
                                <p class="small mt-2"><strong>Offered</strong></p>
                            </div>
                            <div class="text-center">
                                <img src="../Uploads/<?php echo $row['requested_img']; ?>" 
                                     class="img-fluid rounded" style="max-height:120px;">
                                <p class="small mt-2"><strong>Requested</strong></p>
                            </div>
                        </div>
                        <div class="card-body">
                            <h6><strong>Offered:</strong> <?php echo $row['offered_book']; ?> (You)</h6>
                            <h6><strong>Requested:</strong> <?php echo $row['requested_book']; ?> (<?php echo $row['requested_owner']; ?>)</h6>
                            <p class="mb-1"><strong>Date:</strong> <?php echo $row['exchange_date']; ?></p>
                            <p class="mb-1">
                                <strong>Status:</strong> 
                                <span class="<?php 
                                    if($row['exchange_status']=='Pending') echo 'text-warning';
                                    elseif($row['exchange_status']=='Accepted') echo 'text-success';
                                    else echo 'text-danger';
                                ?>">
                                    <?php echo $row['exchange_status']; ?>
                                </span>
                            </p>

                            <!-- Pay Now Button if Accepted -->
                            <?php if($row['exchange_status'] == 'Accepted') { 
                               


                                $pay_amount = $row['requested_price'] - $row['offered_price']; 
                                if($pay_amount > 0) { ?>
                                    <form action="exchange_payment.php" method="POST">
                                        <input type="hidden" name="requestid" value="<?php echo $row['exchange_id']; ?>">
                                        <input type="hidden" name="offbook_id" value="<?php echo $row['off_bookid']; ?>">
                                        <input type="hidden" name="book_price" value="<?php echo $pay_amount; ?>">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            Pay Now ₹<?php echo $pay_amount; ?>
                                        </button>
                                    </form>
                                <?php } ?>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="col-12"><div class="alert alert-info">No sent requests yet.</div></div>
        <?php } ?>
    </div>

    <!-- Received Requests -->
    <h5 class="mt-5">Received Requests</h5>
    <div class="row">
        <?php if(mysqli_num_rows($resReceived) > 0) { ?>
            <?php while ($row = mysqli_fetch_assoc($resReceived)) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-0 rounded-3 h-100">
                        <!-- Book Images -->
                        <div class="d-flex justify-content-around p-2">
                            <div class="text-center">
                                <img src="../uploads/<?php echo $row['offered_img']; ?>" 
                                     class="img-fluid rounded" style="max-height:120px;">
                                <p class="small mt-2"><strong>They Offered</strong></p>
                            </div>
                            <div class="text-center">
                                <img src="../uploads/<?php echo $row['requested_img']; ?>" 
                                     class="img-fluid rounded" style="max-height:120px;">
                                <p class="small mt-2"><strong>You Own</strong></p>
                            </div>
                        </div>
                        <div class="card-body">
                            <h6><strong>They Offered:</strong> <?php echo $row['offered_book']; ?> (<?php echo $row['offered_owner']; ?>)</h6>
                            <h6><strong>They Want:</strong> <?php echo $row['requested_book']; ?> (You)</h6>
                            <p class="mb-1"><strong>Date:</strong> <?php echo $row['exchange_date']; ?></p>
                            <p class="mb-1">
                                <strong>Status:</strong> 
                                <span class="<?php 
                                    if($row['exchange_status']=='Pending') echo 'text-warning';
                                    elseif($row['exchange_status']=='Accepted'){ echo 'text-success';
                                    
                                        $a=1;
                                if($a==1){
                                     $sql = "UPDATE tbl_booklist SEt b_status='Exchanged' WHERE book_id IN ('".$row['req_bookid']."', '".$row['off_bookid']."')";
                                $a=$obj->executequery($sql);
                                    echo "<script>alert('Book Exchanged Successfully'); window.location='status_view.php';</script>";
                                }}
                                    else echo 'text-danger';
                                ?>">
                                    <?php echo $row['exchange_status']; ?>
                                </span>
                            </p>

                            <!-- Accept/Reject Buttons if Pending -->
                            <?php if($row['exchange_status']=='Requested') { ?>
                                <form action="update_ex_status.php" method="POST" class="d-inline">
                                    <input type="hidden" name="requestid" value="<?php echo $row['exchange_id']; ?>">
                                    <button type="submit" name="Accepted" value="Accepted" class="btn btn-success btn-sm">Accept</button>
                                    <button type="submit" name="Rejected" value="Rejected" class="btn btn-danger btn-sm">Reject</button>
                                </form>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="col-12"><div class="alert alert-info">No received requests yet.</div></div>
        <?php } ?>
    </div>
</div>

<?php include("footer.php"); ?>
