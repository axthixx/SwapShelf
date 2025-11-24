<?php
	if(isset($_POST["category_id"])) 
	{
		$se = $_POST["category_id"];

		// You can replace this code with a database query to retrieve the states for the selected country
		include_once("../dboperation.php");
        $sql="select * from tbl_booklist b inner join  tbl_category c on c.category_id=b.category_id where b.category_id ='$se' and b.b_status='available'";
        $obj=new dboperation();
        $result=$obj->executequery($sql);
        $s=1;
?>



<div class="tab-content">
						<div id="all-genre" data-tab-content class="active">
						

							<div class="row">
									 <?php
								 while ($r = mysqli_fetch_array($result)) 
            { ?>
								<div class="col-md-3">
									
									<div class="product-item">
										<figure class="product-style">
											<a href="singleview.php?book_id=<?php echo $r['book_id']; ?>">
											<img src="../Uploads/<?php echo $r['book_img']; ?>" alt="Books" class="product-item"></a>
											<button type="button" class="add-to-cart" data-product-tile="add-to-cart">Add to
												Cart</button>
										</figure>
										<figcaption>
											<h3><?php echo $r['book_name'];?></h3>
											<span><?php echo $r['author'];?></span>
											<div class="item-price"><?php echo $r['book_price'];?></div>
										</figcaption>
									</div>
								</div>
							
							 <?php } ?>
							 </div>
						</div>

					</div>
      
      
      
      <?php
}
?>

		
	

