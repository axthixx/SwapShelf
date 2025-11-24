<?php
include('header.php');
?>
<div class="main-slider pattern-overlay">
						<div class="slider-item">
							<div class="banner-content">
								<center><h2>Customer Registration</h2></center>
								<form action="customerregaction.php" method="post"  enctype="multipart/form-data">
								 <div class="row">
									<div style="text-align:center;">
									 <label>Username</label>
                     					<input type="text" name="uname"  required style="width:400px; height:40px; font-size:16px;" >
                                    <label>Original Name</label>
                     					<input type="text" name="name"  pattern="[A-Z][a-zA-Z\s]*" 
											title="Name must start with a capital letter and contain only letters and spaces" 
											required style="width:400px; height:40px; font-size:16px;">
 									<label>Email</label>
                     					<input type="text" name="email" required style="width:400px; height:40px; font-size:16px;">
									<label>Password</label>
                     					<input type="password" name="password" required style="width:400px; height:40px; font-size:16px;">	
									<label>Address</label>
                     					<input type="text" name="address" required style="width:400px; height:40px; font-size:16px;">
									<label>Contact Number</label>
                    					<input type="text" name="cnumber" required pattern="[6-9][0-9]{9}" title="Enter a valid 10-digit mobile number starting with 6,7,8, or 9" style="width:400px; height:40px; font-size:16px;">
									<label>Pincode</label>
                     					<input type="text" name="pin" pattern="^\d{6}$" 
											title="Enter exactly 6 digits" 
											maxlength="6" 
											required style="width:400px; height:40px; font-size:16px;">		 	
									<label> Profile Image</label>
					 					<input type="file" name="profile_img">	
									</div>
								<div class="btn-wrap">
									<button type="submit" name="submit" class="btn btn-success">Register<i
											class="icon icon-ns-arrow-right"></i></button>
								</div>
								</form>
							</div><!--banner-content-->
							
						</div>
</div>
<?php
include('footer.php');
?>