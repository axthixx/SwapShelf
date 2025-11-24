<?php
include_once("../dboperation.php");
$obj = new dboperation();
$search = $_POST['searchelt'];

$sql = "SELECT * FROM tbl_booklist WHERE book_name LIKE '%$search%' AND b_status='available'";
$result = $obj->executequery($sql);
?>
<div class="tab-content">
						<div id="all-genre" data-tab-content class="active">
						

							<div class="row">
                                <?php
while ($row = mysqli_fetch_array($result)) {
?>
    <div class="col-md-3">
        <div class="product-item">
            <figure class="product-style">
                <a href="singleview.php?book_id=<?php echo $row['book_id']; ?>">
                <img src="../Uploads/<?php echo $row['book_img']; ?>" alt="Books" class="product-item"></a>
                <button type="button" class="add-to-cart" data-product-tile="add-to-cart">Add to Cart</button>
            </figure>
            <figcaption>
                <h3><?php echo $row["book_name"]; ?></h3>
                <span><?php echo $row["author"]; ?></span>
                <div class="item-price">$<?php echo $row["book_price"]; ?></div>
            </figcaption>
        </div>
    </div>
<?php
}
?>
 </div>
						</div>

					</div>