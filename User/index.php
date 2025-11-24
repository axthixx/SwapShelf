	<?php
    include_once('header.php');
    ?>
    <section id="billboard">

		<div class="container">
			<div class="row">
				<div class="col-md-12">

					<button class="prev slick-arrow">
						<i class="icon icon-arrow-left"></i>
					</button>

					<div class="main-slider pattern-overlay">
						<div class="slider-item">
							<div class="banner-content">
								<h2 class="banner-title">Life of the Wild</h2>
								<p>Life of Wild takes you on an inspiring journey through untamed landscapes, celebrating the beauty, strength, and freedom of nature. Sanchit Howdy blends vivid storytelling with heartfelt reflections, inviting readers to reconnect with the wilderness and discover its lessons for everyday life.</p>
								<div class="btn-wrap">
									<a href="singleview.php?book_id=20" class="btn btn-outline-accent btn-accent-arrow">Read More<i
											class="icon icon-ns-arrow-right"></i></a>
								</div>
							</div><!--banner-content-->
							<img src="images/main-banner1.jpg" alt="banner" class="banner-image">
						</div><!--slider-item-->

						<div class="slider-item">
							<div class="banner-content">
								<h2 class="banner-title">Birds gonna be Happy</h2>
								<p>A lighthearted and uplifting read, Birds Gonna Be Happy celebrates finding joy in everyday moments. With witty reflections and gentle wisdom, Timbur Hood invites readers to slow down, notice life’s simple beauties, and embrace positivity no matter the season.</p>
								<div class="btn-wrap">
									<a href="singleview.php?book_id=21" class="btn btn-outline-accent btn-accent-arrow">Read More<i
											class="icon icon-ns-arrow-right"></i></a>
								</div>
							</div><!--banner-content-->
							<img src="images/main-banner2.jpg" alt="banner" class="banner-image">
						</div><!--slider-item-->

					</div><!--slider-->

					<button class="next slick-arrow">
						<i class="icon icon-arrow-right"></i>
					</button>

				</div>
			</div>
		</div>

<section id="client-holder" data-aos="fade-up">
		<div class="container">
			<div class="row">
				<div class="inner-content">
					<div class="logo-wrap">
						<div class="grid">
							<a href="#"><img src="images/client-image1.png" alt="client"></a>
							<a href="#"><img src="images/client-image2.png" alt="client"></a>
							<a href="#"><img src="images/client-image3.png" alt="client"></a>
							<a href="#"><img src="images/client-image4.png" alt="client"></a>
							<a href="#"><img src="images/client-image5.png" alt="client"></a>
						</div>
					</div><!--image-holder-->
				</div>
			</div>
		</div>
	</section>

	</section>
<?php
// session_start();
include_once("../dboperation.php");
$obj = new dboperation();

// Fetch featured or random books
$sql = "SELECT * FROM tbl_booklist WHERE b_status='available' ORDER BY RAND() LIMIT 4";
$res = $obj->executequery($sql);
?>

<section id="featured-books" class="py-5 my-5">
  <div class="container">
    <div class="row">
      <div class="col-md-12">

        <div class="section-header align-center">
          <div class="title">
            <span>Some quality items</span>
          </div>
          <h2 class="section-title">Featured Books</h2>
        </div>

        <div class="product-list" data-aos="fade-up">
          <div class="row">
            <?php
            if (mysqli_num_rows($res) > 0) {
              while ($r = mysqli_fetch_assoc($res)) {
                $imagePath = !empty($r['book_img']) ? "../Uploads/" . $r['book_img'] : "images/default-book.jpg";
                $bookName = htmlspecialchars($r['book_name']);
                $author = htmlspecialchars($r['author']);
                $price = htmlspecialchars($r['book_price']);
                $bookId = $r['book_id'];

                // If not logged in, link to login; else go to single view
                $bookLink = isset($_SESSION['user_id'])
                  ? "singleview.php?book_id=$bookId"
                  : "login.php";
            ?>
                <div class="col-md-3">
                  <div class="product-item">
                    <figure class="product-style">
                      <a href="<?php echo $bookLink; ?>">
                        <img src="<?php echo $imagePath; ?>" alt="Book Image" class="product-item">
                      </a>
                      <button type="button" class="add-to-cart" 
                        onclick="window.location.href='<?php echo $bookLink; ?>'">
                        Add to Cart
                      </button>
                    </figure>
                    <figcaption>
                      <h3>
                        <a href="<?php echo $bookLink; ?>"><?php echo $bookName; ?></a>
                      </h3>
                      <span><?php echo $author ?: 'Unknown Author'; ?></span>
                      <div class="item-price">$ <?php echo $price ?: 'N/A'; ?></div>
                    </figcaption>
                  </div>
                </div>
            <?php
              }
            } else {
              echo "<div class='col-md-12 text-center'><p>No featured books available.</p></div>";
            }
            ?>
          </div><!-- row -->
        </div><!-- product-list -->

      </div><!-- col -->
    </div><!-- row -->

    <div class="row">
      <div class="col-md-12">
        <div class="btn-wrap align-right">
          <a href="all_books.php" class="btn-accent-arrow">View all products 
            <i class="icon icon-ns-arrow-right"></i></a>
        </div>
      </div>
    </div>
  </div>
</section>

	<?php
// session_start();
include_once("../dboperation.php");
$obj = new dboperation();

// Fetch a single best-selling book (you can customize this query)
$sql = "SELECT b.book_id, b.book_name, b.author, b.book_price, b.book_img, c.cat_name 
        FROM tbl_booklist b 
        JOIN tbl_category c ON b.category_id = c.category_id WHERE b_status='available'
        ORDER BY RAND() LIMIT 1"; // picks one random book
$result = $obj->executequery($sql);
$book = mysqli_fetch_assoc($result);
?>

<section id="best-selling" class="leaf-pattern-overlay">
  <div class="corner-pattern-overlay"></div>
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="row">
          <div class="col-md-6">
            <figure class="products-thumb">
              <img 
                src="<?php echo !empty($book['book_img']) ? '../Uploads/' . $book['book_img'] : 'images/default-book.jpg'; ?>" 
                alt="<?php echo htmlspecialchars($book['book_name']); ?>" 
                class="single-image">
            </figure>
          </div>

          <div class="col-md-6">
            <div class="product-entry">
              <h2 class="section-title divider">Best Selling Book</h2>

              <div class="products-content">
                <div class="author-name">By <?php echo htmlspecialchars($book['author'] ?? 'Unknown Author'); ?></div>
                <h3 class="item-title"><?php echo htmlspecialchars($book['book_name']); ?></h3>
                <p>
                  <?php 
                    // Short placeholder description (you can replace this with a real DB field if available)
                    echo "A captivating book loved by readers. Experience the world created by " . htmlspecialchars($book['author']) . " and discover why it’s one of the best-selling titles in the collection."; 
                  ?>
                </p>
                <div class="item-price">Rs.<?php echo htmlspecialchars($book['book_price']); ?></div>
                <div class="btn-wrap">
                  <a href="singleview.php?book_id=<?php echo $book['book_id']; ?>" 
                     class="btn-accent-arrow"
                    >
                    Shop it now <i class="icon icon-ns-arrow-right"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>

        </div>
        <!-- / row -->
      </div>
    </div>
  </div>
</section>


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


<section id="1" class="bookshelf py-5 my-5">
		<div class="container">
			<div class="row">
				<div class="col-md-12">

					<div class="section-header align-center">
						<div class="title">
							<span>Find what you’re looking for quickly and easily</span>
						</div>
						<h2 class="section-title">Discover What You Need</h2>
					</div>
                <div class="search-bar">
										<i class="icon icon-search"></i>
									</a>
									<form role="search" method="post" class="search-box">
										<input class="search-field text search-input" style="width: 1270px;" placeholder="Search"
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


<!--  -->

<?php

include_once("../dboperation.php");
$obj = new dboperation();

// Fetch categories
$cat_sql = "SELECT * FROM tbl_category";
$cat_res = $obj->executequery($cat_sql);

// Fetch all books with category names
$book_sql = "SELECT b.book_id, b.book_name, b.author, b.book_price, b.book_img, c.cat_name
             FROM tbl_booklist b
             JOIN tbl_category c ON b.category_id = c.category_id WHERE b_status='available'";
$book_res = $obj->executequery($book_sql);

// Store books grouped by category
$books_by_category = [];
while ($book = mysqli_fetch_assoc($book_res)) {
    $books_by_category['All'][] = $book;
    $books_by_category[$book['cat_name']][] = $book;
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

                <!-- Tabs -->
                <ul class="tabs">
                    <li data-tab-target="#all-genre" class="active tab">All Genre</li>
                    <?php 
                    mysqli_data_seek($cat_res, 0);
                    while ($cat = mysqli_fetch_assoc($cat_res)) { ?>
                        <li data-tab-target="#<?php echo strtolower($cat['cat_name']); ?>" class="tab">
                            <?php echo ucfirst($cat['cat_name']); ?>
                        </li>
                    <?php } ?>
                </ul>

                <div class="tab-content">

                    <!-- All Genre -->
                    <div id="all-genre" data-tab-content class="active">
                        <div class="row">
                            <?php 
                            if (!empty($books_by_category['All'])) {
                                foreach ($books_by_category['All'] as $book) { ?>
                                    <div class="col-md-3">
                                        <div class="product-item">
                                            <figure class="product-style">
                                                <a href="singleview.php?book_id=<?php echo $book['book_id']; ?>">
                                                    <img src="../uploads/<?php echo $book['book_img']; ?>" alt="Book" class="product-item">
                                                </a>
                                                <button type="button" class="add-to-cart">Add to Cart</button>
                                            </figure>
                                            <figcaption>
                                                <h3>
                                                    <a href="singleview.php?id=<?php echo $book['book_id']; ?>">
                                                        <?php echo htmlspecialchars($book['book_name']); ?>
                                                    </a>
                                                </h3>
                                                <span><?php echo htmlspecialchars($book['author']); ?></span>
                                                <div class="item-price">₹ <?php echo number_format($book['book_price'], 2); ?></div>
                                            </figcaption>
                                        </div>
                                    </div>
                                <?php }
                            } else {
                                echo "<p>No books available.</p>";
                            } ?>
                        </div>
                    </div>

                    <!-- Category-wise Tabs -->
                    <?php 
                    mysqli_data_seek($cat_res, 0);
                    while ($cat = mysqli_fetch_assoc($cat_res)) { 
                        $cat_name = $cat['cat_name'];
                        $cat_id = strtolower($cat_name);
                    ?>
                    <div id="<?php echo $cat_id; ?>" data-tab-content>
                        <div class="row">
                            <?php 
                            if (!empty($books_by_category[$cat_name])) {
                                foreach ($books_by_category[$cat_name] as $book) { ?>
                                    <div class="col-md-3">
                                        <div class="product-item">
                                            <figure class="product-style">
                                                <a href="singleview.php?book_id=<?php echo $book['book_id']; ?>">
                                                    <img src="../Uploads/<?php echo $book['book_img']; ?>" alt="Book" class="product-item">
                                                </a>
                                                <button type="button" class="add-to-cart">Add to Cart</button>
                                            </figure>
                                            <figcaption>
                                                <h3>
                                                    <a href="singleview.php?id=<?php echo $book['book_id']; ?>">
                                                        <?php echo htmlspecialchars($book['book_name']); ?>
                                                    </a>
                                                </h3>
                                                <span><?php echo htmlspecialchars($book['author']); ?></span>
                                                <div class="item-price">₹ <?php echo number_format($book['book_price'], 2); ?></div>
                                            </figcaption>
                                        </div>
                                    </div>
                            <?php } 
                            } else {
                                echo "<p>No books found in this category.</p>";
                            } ?>
                        </div>
                    </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Simple tab switch logic
const tabs = document.querySelectorAll('[data-tab-target]');
const tabContents = document.querySelectorAll('[data-tab-content]');

tabs.forEach(tab => {
    tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        const target = document.querySelector(tab.dataset.tabTarget);
        tabContents.forEach(content => content.classList.remove('active'));
        target.classList.add('active');
    });
});
</script>

<script>
// Simple tab switch logic
const tabs = document.querySelectorAll('[data-tab-target]');
const tabContents = document.querySelectorAll('[data-tab-content]');

tabs.forEach(tab => {
    tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        tab.classList.add('active');
        const target = document.querySelector(tab.dataset.tabTarget);
        tabContents.forEach(content => content.classList.remove('active'));
        target.classList.add('active');
    });
});
</script>



	<!--  -->
	<section id="quotation" class="align-center pb-5 mb-5">
		<div class="inner-content">
			<h2 class="section-title divider">Quote of the day</h2>
			<blockquote data-aos="fade-up">
				<q>“The more that you read, the more things you will know. The more that you learn, the more places
					you’ll go.”</q>
				<div class="author-name">Dr. Seuss</div>
			</blockquote>
		</div>
	</section>

	<?php

include_once("../dboperation.php");
$obj = new dboperation();

// Fetch a few random books for the offer section
$sql = "SELECT book_id, book_name, author, book_price, book_img FROM tbl_booklist ORDER BY RAND() LIMIT 5";
$result = $obj->executequery($sql);
?>



<style>
.product-item img {
  transition: transform 0.3s;
}
.product-item img:hover {
  transform: scale(1.05);
}
.item-price {
  font-weight: bold;
  color: #28a745;
}
</style>



	

	<section id="latest-blog" class="py-5 my-5">
		<div class="container">
			<div class="row">
				<div class="col-md-12">

					<div class="section-header align-center">
						<div class="title">
							<span>Read our articles</span>
						</div>
						<h2 class="section-title">Latest Articles</h2>
					</div>

					<div class="row">

						<div class="col-md-4">

							<article class="column" data-aos="fade-up">

								<figure>
									<a href="#" class="image-hvr-effect">
										<img src="images/post-img1.jpg" alt="post" class="post-image">
									</a>
								</figure>

								<div class="post-item">
									<div class="meta-date">Mar 30, 2021</div>
									<h3><a href="#">Reading books always makes the moments happy</a></h3>

									<div class="links-element">
										<div class="categories">inspiration</div>
										<div class="social-links">
											<ul>
												<li>
													<a href="#"><i class="icon icon-facebook"></i></a>
												</li>
												<li>
													<a href="#"><i class="icon icon-twitter"></i></a>
												</li>
												<li>
													<a href="#"><i class="icon icon-behance-square"></i></a>
												</li>
											</ul>
										</div>
									</div><!--links-element-->

								</div>
							</article>

						</div>
						<div class="col-md-4">

							<article class="column" data-aos="fade-up" data-aos-delay="200">
								<figure>
									<a href="#" class="image-hvr-effect">
										<img src="images/post-img2.jpg" alt="post" class="post-image">
									</a>
								</figure>
								<div class="post-item">
									<div class="meta-date">Mar 29, 2021</div>
									<h3><a href="#">Reading books always makes the moments happy</a></h3>

									<div class="links-element">
										<div class="categories">inspiration</div>
										<div class="social-links">
											<ul>
												<li>
													<a href="#"><i class="icon icon-facebook"></i></a>
												</li>
												<li>
													<a href="#"><i class="icon icon-twitter"></i></a>
												</li>
												<li>
													<a href="#"><i class="icon icon-behance-square"></i></a>
												</li>
											</ul>
										</div>
									</div><!--links-element-->

								</div>
							</article>

						</div>
						<div class="col-md-4">

							<article class="column" data-aos="fade-up" data-aos-delay="400">
								<figure>
									<a href="#" class="image-hvr-effect">
										<img src="images/post-img3.jpg" alt="post" class="post-image">
									</a>
								</figure>
								<div class="post-item">
									<div class="meta-date">Feb 27, 2021</div>
									<h3><a href="#">Reading books always makes the moments happy</a></h3>

									<div class="links-element">
										<div class="categories">inspiration</div>
										<div class="social-links">
											<ul>
												<li>
													<a href="#"><i class="icon icon-facebook"></i></a>
												</li>
												<li>
													<a href="#"><i class="icon icon-twitter"></i></a>
												</li>
												<li>
													<a href="#"><i class="icon icon-behance-square"></i></a>
												</li>
											</ul>
										</div>
									</div><!--links-element-->

								</div>
							</article>

						</div>

					</div>

					<div class="row">

						<div class="btn-wrap align-center">
							<a href="#" class="btn btn-outline-accent btn-accent-arrow" tabindex="0">Read All Articles<i
									class="icon icon-ns-arrow-right"></i></a>
						</div>
					</div>

				</div>
			</div>
		</div>
	</section>

	<section id="download-app" class="leaf-pattern-overlay">
		<div class="corner-pattern-overlay"></div>
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-8">
					<div class="row">

						<div class="col-md-5">
							<figure>
								<img src="images/device1.png" alt="phone" class="single-image">
							</figure>
						</div>

						<div class="col-md-7">
							<div class="app-info">
								<h2 class="section-title divider">Download our app now !</h2>
								<p>SwapShelf is your one-stop platform for buying and exchanging new or pre-loved books with ease. Designed especially for students and passionate readers, it helps you discover affordable titles or give your old books a second life. With intuitive search tools, smart filters, and categories curated by our admins, you can quickly find books by genre, condition, or location — whether you want to trade, purchase, or simply explore. By using SwapShelf, you’re not only saving money but also supporting sustainability and joining a vibrant community of book lovers. Download the app today on Android or iOS and start swapping smarter!</p>
								<div class="google-app">
									<img src="images/google-play.jpg" alt="google play">
									<img src="images/app-store.jpg" alt="app store">
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>
	</section>
<?php
    include_once('footer.php');
    ?>