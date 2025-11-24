<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../Guest/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT username, uemail, ucontactno, profile_img FROM tbl_user WHERE user_id = '$user_id'";
$result = $obj->executequery($sql);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Profile</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/booksaw.css">
</head>
<body>
<?php include("header.php"); ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg rounded-3">
                <div class="card-body text-center">
                    <!-- Profile Image -->
                    <img src="../UserUpload/<?php echo $user['profile_img']; ?>" 
                         class="rounded-circle mb-3" alt="Profile" width="120" height="120">

                    <!-- User Info -->
                    <h4 class="mb-1"><?php echo htmlspecialchars($user['username']); ?></h4>
                    <p class="text-muted mb-2"><?php echo htmlspecialchars($user['uemail']); ?></p>
                    <p><?php echo htmlspecialchars($user['ucontactno']); ?></p>

                    <!-- Edit Button -->
                    <a href="edit_profile.php" class="btn btn-primary mt-3">Edit Profile</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("footer.php"); ?>
<script src="../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
