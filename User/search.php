	<script src="../jquery-3.6.0.min.js"></script>
	<script>
		$(document).ready(function() {
            //alert("a")
			$("#category_id").change(function() {
               // alert("a")
				var category_id = $(this).val();

                // alert(district_id)

                
				$.ajax({
					url: "getsearch.php",
					method: "POST",
					data: { category_id: category_id },
					success: function(response) 
                    {
						$("#book_id").html(response);
					},
					error: function() 
                    {
						$("#book_id").html("Error occurred while getting book!");
					}
				});
			});
		
		$("#searchelt").on("keyup", function(){
        var searchelt = $(this).val();
        $.ajax({
            type: "POST",
            url : "getsearchname.php",
            data: { searchelt: searchelt },
            success: function(data){
                $("#book_id").html(data);
            }
        });
    });
});
	</script>


        <?php
        include_once("../dboperation.php");
        $sql="select * from tbl_category";
        $obj=new dboperation();
        $result=$obj->executequery($sql);
        ?>


<?php
include('header.php');
?>
<?php
if (isset($_GET['q'])) {
    $search = $_GET['q'];
    // run your search logic here
}
?>

<section id="popular-books" class="bookshelf py-5 my-5">
		<div class="container">
			<div class="row">
				<div class="col-md-12">

					<div class="section-header align-center">
						<div class="title">
							<span>Some quality items</span>
						</div>
						<h2 class="section-title">Popular Books</h2>
					</div>
                <div class="search-bar">
										<i class="icon icon-search"></i>
									</a>
									<form role="search" method="post" class="search-box">
										<input class="search-field text search-input" style="width: 1270px;" value="<?php echo $search ?? ''; ?>"  placeholder="Search"
											type="search" name="searchelt" id="searchelt">

                        			  <label for="smallSelect">Genre</label>
                          <select
                            class="form-select form-control-sm"
                            id="category_id" name="category_id"
                          >
                            <option>Choose Your Genre</option>
                            
                    <?php
                      while($display=mysqli_fetch_array($result))
                      {
                      ?>
                      <option value="<?php echo $display["category_id"];?>"><?php echo $display["cat_name"];?></option>
                      <?php
                      }
                      ?> 
                          </select>
            
           
				
									</form>
								</div>
					<div id="book_id">
	</div>

				</div><!--inner-tabs-->

			</div>
		</div>
	</section>
<?php
include('footer.php');
?>
