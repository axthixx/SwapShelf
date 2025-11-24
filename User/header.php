<!DOCTYPE html>
<html lang="en">
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    echo "<script>
        alert('Please login first');
        window.location.href = '../Guest/login.php';
    </script>";
    exit();
}
?>
<?php

  include_once("../dboperation.php");
    $obj=new dboperation();
$sql1="select* from tbl_user where user_id='".$_SESSION["user_id"]."'";
$res=$obj->executequery($sql1);
while($r=mysqli_fetch_array($res))
{
	
?>

<head>
	<title>SwapShelf</title>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="format-detection" content="telephone=no">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="author" content="">
	<meta name="keywords" content="">
	<meta name="description" content="">

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet"
		integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">

	<link rel="stylesheet" type="text/css" href="css/normalize.css">
	<link rel="stylesheet" type="text/css" href="icomoon/icomoon.css">
	<link rel="stylesheet" type="text/css" href="css/vendor.css">
	<link rel="stylesheet" type="text/css" href="style.css">
	

</head>

<body data-bs-spy="scroll" data-bs-target="#header" tabindex="0">

	<div id="header-wrap">

		<div class="top-content">
			<div class="container-fluid">
				<div class="row">
					<div class="col-md-6">
						<div class="social-links">
							<ul>
								<li>
									<a href="#"><i class="icon icon-facebook"></i></a>
								</li>
								<li>
									<a href="#"><i class="icon icon-twitter"></i></a>
								</li>
								<li>
									<a href="#"><i class="icon icon-youtube-play"></i></a>
								</li>
								<li>
									<a href="#"><i class="icon icon-behance-square"></i></a>
								</li>
								
							</ul>
						</div><!--social-links-->
					</div>
					
					
					
					<div class="col-md-6">
						<div class="right-element">
							<div class="dropdown">




									 <!-- // -->
	<!-- // -->
<ul class ="navbar-nav ms-auto" style="padding-left:565px;">
<li class="nav-item dropdown">
  <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
    <!-- Avatar -->
    <img src="../UserUpload/<?php echo !empty($r['profile_img']) ? $r['profile_img'] : 'default.png'; ?>" 
         alt="Profile" 
         class="rounded-circle me-2" 
         style="width:35px; height:35px; object-fit:cover;">
    <!-- Greeting -->
    <span class="d-none d-md-inline">
      Hi, <strong><?php echo $_SESSION['username']; ?></strong>
    </span>
  </a>

  <!-- Dropdown Menu -->
  <ul class="dropdown-menu dropdown-menu-end shadow rounded-3 border-0" aria-labelledby="accountDropdown" style="min-width: 250px; right: 0; left: auto;">
    
    <!-- User Header -->
    <li class="p-3 border-bottom text-center">
      <img src="../UserUpload/<?php echo $r['profile_img'] ?? 'default.png'; ?>" 
           alt="Profile" 
           class="rounded-circle mb-2 shadow-sm" 
           style="width:60px; height:60px; object-fit:cover;">
      <h6 class="fw-bold mb-0"><?php echo $_SESSION['username']; ?></h6>
      <small class="text-muted"><?php echo $r['uemail']; ?></small>
    </li>

    <!-- Links -->
    <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person me-2"></i> My Profile</a></li>
    <li><a class="dropdown-item" href="myreviews.php"><i class="bi bi-chat-left-text me-2"></i> My Reviews</a></li>

    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item" href="settings.php"><i class="bi bi-gear me-2"></i> Account Settings</a></li>
	<li class="nav-item">
<a class="nav-link" href="logout.php">Logout</a>
	</li>
  </ul>
</li>
</ul>
<?php		
}
?>

<!-- /// -->

							
							<a href="viewcart.php" class="cart for-buy"><i class="icon icon-clipboard"></i><span>Cart</span></a>

							<div class="action-menu">

								<div class="search-bar">
									<a  class="search-button search-toggle" data-selector="#header-wrap" onclick="window.location='search.php'">
										<i class="icon icon-search"></i>
									</a>
									
								</div>
							</div>
							
						</div><!--top-right-->
					</div>

				</div>
			</div>
		</div><!--top-content-->

		<header id="header">
			<div class="container-fluid">
				<div class="row">

					<div class="col-md-2">
						<div class="main-logo">
							<a href="index.php"><img src="/SwapShelf/logofinal.png" alt="logo">
							</a>
						</div>

					</div>

					<div class="col-md-10">

						<nav id="navbar">
							<div class="main-menu stellarnav">
								<ul class="menu-list">
									<li class="menu-item active"><a href="index.php">Home</a></li>
									
									<li class="menu-item"><a href="../Guest/login.php" class="nav-link">Login</a></li>
									<li class="menu-item"><a href="about.php" class="nav-link">About</a></li>
									<li class="menu-item"><a href="all_books.php" class="nav-link">All Books</a></li>
									<li class="menu-item has-sub">
										<a href="#pages" class="nav-link">Exchanges</a>

										<ul>
											<li><a href="status_view.php">Exchange Status</a></li>
											<li><a href="delivery_details.php">Delivery Details</a></li>
											
										</ul>

									</li>
									<li class="menu-item has-sub">
										<a href="#pages" class="nav-link">Collection</a>

										<ul>
											<li><a href="bookadd.php">User Collection Add Book</a></li>
											<li><a href="usercollectview.php">User collection View</a></li>
											
										</ul>

									</li>
									<li class="menu-item has-sub">
										<a href="#pages" class="nav-link">My History</a>

										<ul>
											<li><a href="orderhistory.php">Order History</a></li>
											<li><a href="paymenthistory.php">Payment History</a></li>
											
										</ul>

									</li>
								</ul>

								<div class="hamburger">
									<span class="bar"></span>
									<span class="bar"></span>
									<span class="bar"></span>
								</div>

							</div>
						</nav>

					</div>

				</div>
			</div>
		</header>
      </div><!--header-wrap-->