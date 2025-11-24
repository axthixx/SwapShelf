<?php
include('header.php');
include_once("../dboperation.php");
$obj = new dboperation();

$sql = "SELECT b.book_id, b.book_name, b.author, b.book_price, b.book_img, c.cat_name 
        FROM tbl_booklist b 
        JOIN tbl_category c ON b.category_id = c.category_id and b.b_status='available'";
$result = $obj->executequery($sql);
?>

<section id="all-books" class="py-5 my-5">
    <div class="container">
        <h1 class="mb-4 text-center">All Books</h1><br>
        <div class="row g-4">
            <?php if(mysqli_num_rows($result) > 0) { 
                while($book = mysqli_fetch_assoc($result)) { ?>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="book-item text-center">
                            <a href="singleview.php?book_id=<?php echo $book['book_id']; ?>">
                                <img src="../uploads/<?php echo $book['book_img']; ?>" 
                                     alt="<?php echo $book['book_name']; ?>" 
                                     class="img-fluid rounded mb-2" 
                                     style="height:250px; object-fit:cover; transition: transform 0.3s;">
                            </a>
                            <h5 class="book-title">
                                <a href="singleview.php?book_id=<?php echo $book['book_id']; ?>" 
                                   class="text-dark text-decoration-none">
                                   <?php echo $book['book_name']; ?>
                                </a>
                            </h5>
                            <p class="mb-1 text-muted"><?php echo $book['author']; ?></p>
                            <p class="mb-1"><small class="text-primary"><?php echo $book['cat_name']; ?></small></p>
                            <p class="text-success fw-bold">₹<?php echo $book['book_price']; ?></p>
                        </div>
                    </div>
            <?php } } else { ?>
                <p class="text-center">No books found.</p>
            <?php } ?>
        </div>
    </div>
</section>

<style>
.book-item img:hover {
    transform: scale(1.05);
}
.book-title a:hover {
    text-decoration: underline;
}
</style>

<?php include('footer.php'); ?>
