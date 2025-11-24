<?php
include('header.php');


if (!isset($_SESSION['user_id'])) {
    echo "<script>
        alert('Please login first');
        window.location.href = '../Guest/login.php';
    </script>";
    exit();
}

include_once("../dboperation.php");
$obj = new dboperation();
$user_id = $_SESSION['user_id'];

// Fetch all reviews by the logged-in user
$sql = "
    SELECT r.review_desc, r.review_date, b.book_name, b.book_img 
    FROM tbl_review r
    JOIN tbl_booklist b ON r.book_id = b.book_id
    WHERE r.user_id = $user_id
    ORDER BY r.review_id DESC";
$result = $obj->executequery($sql);
?>

<section id="my-reviews" class="leaf-pattern-overlay">
    <div class="corner-pattern-overlay"></div>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-4 p-4">
                    <h3 class="fw-bold mb-4 text-dark border-bottom pb-3">My Reviews</h3>

                    <?php if (mysqli_num_rows($result) > 0) { ?>
                        <?php while ($review = mysqli_fetch_assoc($result)) { ?>
                            <div class="d-flex align-items-start border-bottom pb-3 mb-3">
                                
                                <!-- Book Image -->
                                <div class="me-3">
                                    <img src="../Uploads/<?php echo $review['book_img']; ?>" 
                                         alt="Book" 
                                         class="rounded-3 shadow-sm" 
                                         style="width: 80px; height: 110px; object-fit: cover;">
                                </div>
                                
                                <!-- Review Content -->
                                <div>
                                    <h5 class="mb-1 fw-semibold text-dark">
                                        <?php echo htmlspecialchars($review['book_name']); ?>
                                    </h5>
                                    <small class="text-muted">
                                        <?php echo date('d M Y', strtotime($review['review_date'])); ?>
                                    </small>
                                    <p class="mt-2 mb-0">
                                        <?php echo nl2br(htmlspecialchars($review['review_desc'])); ?>
                                    </p>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <p class="text-muted">You haven't written any reviews yet.</p>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <style>
        #my-reviews .card {
            background: #fffdf9;
        }
    </style>
</section>

<?php include('footer.php'); ?>
