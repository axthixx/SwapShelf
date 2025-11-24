<?php
session_start();
include('header.php');

$book_id = $_GET['book_id'];
include_once("../dboperation.php");
$sql = "SELECT * FROM tbl_category";
$obj = new dboperation();
$result = $obj->executequery($sql);

// Fetch book details
$book_sql = "SELECT * FROM tbl_booklist WHERE book_id = $book_id";
$book_result = $obj->executequery($book_sql);
$book = mysqli_fetch_assoc($book_result);

// Fetch reviews
$review_sql = "
    SELECT r.review_desc,r.user_id,r.review_id, r.review_date, u.username AS user_name
    FROM tbl_review r
    JOIN tbl_user u ON r.user_id = u.user_id
    WHERE r.book_id = $book_id
    ORDER BY r.review_id DESC";
$review_result = $obj->executequery($review_sql);
?>


<section id="best-selling" class="leaf-pattern-overlay">
	<div class="corner-pattern-overlay"></div>
	<div class="container my-5">
		<div class="row justify-content-center">
			<div class="col-lg-10">
				<div class="card shadow-lg border-0 rounded-4 overflow-hidden">

					<div class="row g-0">
						
						<!-- Left: Book Image -->
						<div class="col-md-5 bg-light d-flex align-items-center justify-content-center p-4">
							<div class="position-relative w-100">
								<img src="../Uploads/<?php echo $book['book_img']; ?>" 
								     alt="Books" 
								     class="img-fluid rounded-4 shadow-sm w-100">

								<!-- Hover Cart Button -->
								<button type="button" class="add-to-cart w-100" style="
									position: absolute;
									bottom: 0;
									left: 0;
									background: rgba(0,0,0,0.75);
									color: #fff;
									padding: 12px 0;
									text-align: center;
									transform: translateY(100%);
									transition: transform 0.3s ease-in-out;
									font-weight: bold;
									letter-spacing: 1px;
									cursor: pointer;
									border: none;
									border-radius: 0 0 10px 10px;
								">
									Add to Cart
								</button>
							</div>
						</div>

						<!-- Right: Book Details -->
						<div class="col-md-7">
							<div class="card-body p-5">
								
								<h3 class="mb-3 fw-bold text-dark border-bottom pb-2"><?php echo $book['book_name']; ?></h3>
								
								<div class="author-name text-muted mb-2">
									By <strong class="text-dark"><?php echo $book['author']; ?></strong>
								</div>
								
								<h4 class="item-title mb-3 fw-semibold"><?php echo $book['book_name']; ?></h4>
								
								<p class="new" style="line-height:1.6; text-color:black;">
									<?php echo $book['book_desc']; ?>
								</p>

								<div class="row mb-4">
									<div class="col-md-6">
										<label for="qty" class="form-label fw-semibold">Quantity</label>
										<input type="text" name="qty" id="qty" value="1" readonly class="form-control rounded-pill shadow-sm">
									</div>
									<div class="col-md-6">
										<label for="totalamount" class="form-label fw-semibold">Total</label>
										<input type="text" name="totalamount" id="totalamount" value="<?php echo $book['book_price']; ?>" readonly class="form-control rounded-pill shadow-sm">
									</div>
								</div>

								<div class="item-price h3 text-success mb-4 fw-bold">₹<?php echo $book['book_price']; ?></div>

								<!-- Action Buttons -->
								<div class="d-flex flex-wrap gap-3">
									<form action="payment.php" method="POST" class="m-0">
										<input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
										<input type="hidden" name="book_price" value="<?php echo $book['book_price']; ?>">
										<button type="submit" name="action" value="buynow" class="btn btn-outline-custom rounded-pill px-4 shadow-sm">
											Buy Now
										</button>
									</form>

									<form action="bookingaction.php" method="POST" class="m-0">
										<input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
										<input type="hidden" name="total" value="<?php echo $book['book_price']; ?>">
										<input type="hidden" name="qty" value="1">
										<button type="submit" name="action1" value="addtocart" class="btn btn-outline-custom rounded-pill px-4 shadow-sm">
											Add to Cart
										</button>
									</form>

                                        <form action="exchange.php" method="POST" class="m-0">
                                        <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
                                        <input type="hidden" name="book_price" value="<?php echo $book['book_price']; ?>">
                                        <button type="submit" name="action2" value="exchange" class="btn btn-outline-custom rounded-pill px-4 shadow-sm">
                                            Exchange
                                        </button>
                                    </form>
								</div>

							</div>
						</div>

					</div> <!-- /row -->
					<!-- Review Section -->
<div class="container my-5">
    <div class="card shadow-sm border-0 rounded-4 p-4">
        <h4 class="fw-bold mb-4">Reviews</h4>

        <!-- Display Reviews -->
        <?php if (mysqli_num_rows($review_result) > 0) { ?>
            <?php while ($review = mysqli_fetch_assoc($review_result)) { ?>
                <div class="border-bottom mb-3 pb-3">
                    <strong class="text-dark"><?php echo htmlspecialchars($review['user_name']); ?></strong> 
                    <small class="text-muted">(<?php echo date('d M Y', strtotime($review['review_date'])); ?>)</small>
                    <p class="mt-2 mb-0"><?php echo nl2br(htmlspecialchars($review['review_desc'])); ?></p>
                </div>
            <?php } ?>
        <?php } else { ?>
            <p class="text-muted">No reviews yet. Be the first to review this book!</p>
        <?php } ?>

        <!-- Review Form -->
        <?php if (isset($_SESSION['user_id'])) { ?>
            <form action="review_action.php" method="POST" class="mt-4">
                <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
                <div class="mb-3">
                    <label for="review" class="form-label fw-semibold">Write a Review</label>
                    <textarea name="review" id="review" rows="3" class="form-control shadow-sm" required></textarea>
                </div>
                <button type="submit" name="submit_review" class="btn btn-outline-custom rounded-pill px-4 shadow-sm">
                    Submit Review
                </button>
            </form>
        <?php } else { ?>
            <p class="mt-3 text-muted">Please <a href="../Guest/login.php">login</a> to write a review.</p>
        <?php } ?>
    </div>
</div>
				</div>
			</div>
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
</section>

<script>
	// Hover effect for image cart button
	const figure = document.querySelector('.col-md-5 .position-relative');
	const hoverBtn = figure.querySelector('.add-to-cart');
	figure.addEventListener('mouseenter', () => {
		hoverBtn.style.transform = 'translateY(0)';
	});
	figure.addEventListener('mouseleave', () => {
		hoverBtn.style.transform = 'translateY(100%)';
	});
</script>


<?php include('footer.php'); ?>