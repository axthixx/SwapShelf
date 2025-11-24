<?php
session_start();
include_once("../dboperation.php");
include_once("header.php");

$obj = new dboperation();

// Check if user logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to continue'); window.location='../Guest/login.php';</script>";
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch completed payments (single books and cart)
$sql = "SELECT p.*, b.book_name, b.book_img, b.author
        FROM tbl_payment p
        LEFT JOIN tbl_booklist b ON p.book_id = b.book_id
        WHERE p.user_id = '$user_id' AND p.p_status = 'Paid'
        ORDER BY p.pay_date DESC";

$result = $obj->executequery($sql);
?>

<!-- ======= Payment History Section ======= -->
<section id="payment-history" class="bookshelf py-5 my-5">
    <div class="container">
        <div class="row">
            <div class="col-md-12">

                <div class="section-header align-center mb-4">
                    <div class="title">
                        <span>Your Purchases</span>
                    </div>
                    <h2 class="section-title">Payment History</h2>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle text-center shadow-sm" style="background: #fff; border-radius: 10px; overflow: hidden;">
                        <thead style="background-color: #343a40; color: white;">
                            <tr>
                                <th>Sl. No</th>
                                <th>Book</th>
                                <th>Author</th>
                                <th>Amount</th>
                                <th>Delivery Address</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) > 0) {
                                $sl = 1;
                                while ($row = mysqli_fetch_assoc($result)) {
                                    // Check if this is a cart purchase
                                    $isCart = empty($row['book_id']);
                                    $bookName = $isCart ? "Cart Purchase" : $row['book_name'];
                                    $bookImg  = $isCart ? "" : "<img src='../uploads/{$row['book_img']}' alt='{$row['book_name']}' 
                                                                style='width:60px; height:80px; object-fit:cover; border-radius:6px; margin-right:10px;'>";
                                    $author   = $isCart ? "-" : $row['author'];

                                    echo "
                                    <tr>
                                        <td>{$sl}</td>
                                        <td class='text-start d-flex align-items-center'>{$bookImg}{$bookName}</td>
                                        <td>{$author}</td>
                                        <td>₹ " . number_format($row['p_totalamount'], 2) . "</td>
                                        <td>{$row['deliveryaddress']}</td>
                                        <td><span class='badge bg-success'>{$row['p_status']}</span></td>
                                        <td>" . date("d M Y, h:i A", strtotime($row['pay_date'])) . "</td>
                                    </tr>";
                                    $sl++;
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-muted py-4'>No payment records found.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</section>
<!-- End Payment History Section -->

<?php include_once("footer.php"); ?>
