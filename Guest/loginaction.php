<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();
$username = $_POST["username"];
$password = $_POST["password"];
if (isset($_POST["submit"])) {
    $sqlquery = "SELECT * FROM tbl_adminlogin where username='$username' and password='$password'";
    $result = $obj->executequery($sqlquery);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        $_SESSION["username"] = $username;
        $_SESSION["login_id"] = $row["login_id"];

        header("location:../Admin/index.php");
     } 
        else {
      echo  $query2 = "SELECT * FROM tbl_user where username='$username' and upassword='$password'";
        $result2 = $obj->executequery($query2);

        if (mysqli_num_rows($result2) == 1) {
            $row = mysqli_fetch_array($result2);
            $_SESSION["username"] = $username;
            $_SESSION["user_id"] = $row["user_id"];
            header("location:../User/index.php");
            exit(); // Exit after redirection
        } 
    
            else {
                echo "<script>alert('Invalid Username/Password!!');window.location='login.php'</script>";
                exit(); // Exit after redirection
            }
        }
    
}
?>