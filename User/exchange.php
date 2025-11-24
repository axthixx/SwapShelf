<?php
session_start();
include("header.php");
include_once("../dboperation.php");
$obj = new dboperation();

$customerid = $_SESSION['user_id'];   
$book_price = $_POST['book_price']; 
$book_id = $_POST['book_id']; 


$sqlOwner = "SELECT * FROM tbl_booklist WHERE book_id = $book_id";
$resOwner = $obj->executequery($sqlOwner);
$ownerData = mysqli_fetch_array($resOwner);


// Fetch books that match the price which is < or but are owned by this customer
$sqlquery = "SELECT * FROM tbl_booklist 
             WHERE book_price <= $book_price 
             AND b_ownerid = $customerid 
             AND b_status = 'Available'";
$res = $obj->executequery($sqlquery);
?>

<div class="container my-5">
    <h3 class="mb-4">Books Available for Exchange (Price: ₹<?php echo $book_price; ?>)</h3>
    <div class="row">
        
        <?php if(mysqli_num_rows($res) > 0) { ?>
            <?php while ($disp = mysqli_fetch_array($res)) { ?>
                <div class="col-md-3 mb-4">
                    <div class="card shadow-sm border-0 rounded-3 h-100">
                        <figure class="product-style mb-0">
                            <img src="../Uploads/<?php echo $disp['book_img']; ?>" 
                                 alt="Books" 
                                 class="card-img-top rounded-3" 
                                 style="height:220px; object-fit:cover;">
                        </figure>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $disp["book_name"]; ?></h5>
                            <p class="text-muted mb-1">By <?php echo $disp["author"]; ?></p>
                            <p class="fw-bold text-success">₹<?php echo $disp["book_price"]; ?></p>



                            <form action="exchangeaction.php" method="POST">

                                <input type="hidden" name="requested_owner_id" value="<?php echo $ownerData['b_ownerid']; ?>">

                            
                                <input type="hidden" name="requested_book_id" value="<?php echo $book_id; ?>">
                                <input type="hidden" name="offered_book_id" value="<?php echo $disp['book_id']; ?>">
                                <input type="hidden" name="offered_owner_id" value="<?php echo $customerid; ?>">

                                <button type="submit" name="exchange_request" class="btn btn-outline-custom rounded-pill px-4 shadow-sm">
                                    Send Exchange Request
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="col-12">
                <div class="alert alert-warning">No books available for exchange at this price.</div>
            </div>
        <?php } ?>
    </div>
</div>

<style>
    .btn-outline-custom {
        border: 2px solid #c5a992;
        color: #c5a992;
        background-color: transparent;
        transition: 0.3s;
    }
    .btn-outline-custom:hover {
        background-color: #c5a992;
        color: #fff;
    }
</style>

<?php include("footer.php"); ?>
