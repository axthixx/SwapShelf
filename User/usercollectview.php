<?php
session_start();
include("header.php");
include_once("../dboperation.php");
$obj = new dboperation();
$customerid = $_SESSION['user_id'];
$sqlquery = "SELECT * FROM tbl_booklist where b_ownerid ='$customerid'";
$res = $obj->executequery($sqlquery);
?>

<div class="tab-content">
                <div id="all-genre" data-tab-content class="active">
                    <div class="row">
                        <?php while ($disp = mysqli_fetch_array($res)) { ?>
                            <div class="col-md-3">
                                <div class="product-item">
                                    <figure class="product-style">
                                        <?php
                                        if($disp['b_type']=='User')
                                        {
                                        ?>
                                        <img src="../Uploads/<?php echo $disp['book_img']; ?>" alt="Books" class="product-item">
                                        
                                    </figure>
                                    <figcaption>
                                        <h3><?php echo $disp["book_name"]; ?></h3>
                                        <span><?php echo $disp["author"]; ?></span>
                                        <div class="item-price">₹<?php echo $disp["book_price"]; ?></div>
                                        
                                                    <a href="deletebook.php?book_id=<?php echo $disp['book_id']; ?>" 
                                        onclick="return confirm('Are you sure you want to remove this book?');" 
                                        class="add-to-cart" 
                                        style="display:inline-block; background-color:#e74c3c; color:#fff; padding:6px 14px; border-radius:5px; text-decoration:none; font-size:14px; margin-top:5px; transition:0.3s;">
                                        Remove
                                        </a>

                                        <?php
                                        }
                                        ?>
                                    </figcaption>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <?php
            include("footer.php");
            ?>