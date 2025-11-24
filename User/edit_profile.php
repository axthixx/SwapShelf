<?php
session_start();
include('header.php');
   include_once("../dboperation.php");
   $obj=new dboperation();
$user_id=$_SESSION["user_id"];
$sql="select* from tbl_user where user_id='$user_id'";
   $res=$obj->executequery($sql);
   $display=mysqli_fetch_array($res);
?>
<div class="main-slider pattern-overlay">
						<div class="slider-item">
							<div class="banner-content">
								<center><h2>EDIT PROFILE</h2></center>
								<form action="editprofileaction.php" method="post" enctype="multipart/form-data">
								 <div class="row">
									 <label>Username</label>
                     					<input type="text" name="uname" value="<?php echo $display['username'];?>">
                                    <label>Original Name</label>
                     					<input type="text" name="name" value="<?php echo $display['originalname'];?>">
 									<label>Email</label>
                     					<input type="text" name="email" value="<?php echo $display['uemail'];?>">
									<label>Password</label>
                     					<input type="password" name="password" value="<?php echo $display['upassword'];?>">	
									<label>Address</label>
                     					<input type="text" name="address" 	value="<?php echo $display['address'];?>">
									<label>Contact Number</label>
                    					<input type="text" name="cnumber" value="<?php echo $display['ucontactno'];?>">	
									<label>Pincode</label>
                     					<input type="text" name="pin" value="<?php echo $display['pincode'];?>">		 	
                                    <label> Profile Image</label>
                                        <input type="file" name="profile_img" value="<?php echo $display['profile_img'];?>">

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