
<?php
include_once("../dboperation.php");
$obj = new dboperation();
session_start();
$user_id = $_SESSION['user_id'];

if (isset($_POST["submit"])) 
{
    $ad = $_POST["address"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["cnumber"];
    $pincode = $_POST["pin"];
    $username= $_POST["uname"];
    $password= $_POST["password"];
      $img = $_FILES['profile_img']['name'];
     move_uploaded_file($_FILES['profile_img']["tmp_name"], "../UserUpload/" . $img);
    $date=date('y-m-d');
    $sqlquery = "SELECT * FROM tbl_user WHERE username='$username' AND user_id <> '$user_id'";

    $result = $obj->executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if ($rows == 0) 
    {
    if($img=="")
    {
         $sql="UPDATE tbl_user SET originalname='$name',uemail='$email',ucontactno='$phone',pincode='$pincode',address='$ad',username='$username',upassword='$password',regdate='$date' WHERE user_id='$user_id'";
    $result= $obj->executequery($sql);
    }

      else
    {

         
         $sql1="UPDATE tbl_user SET originalname='$name',uemail='$email',ucontactno='$phone',pincode='$pincode',address='$ad',username='$username',upassword='$password',regdate='$date',profile_img='$img' WHERE user_id='$user_id'";
         $result= $obj->executequery($sql1);
    }
//   "  ////////////////////
//    $sqlquery = "SELECT * FROM tbl_user WHERE username='$username' AND user_id <> '$user_id'";

//     $result = $obj->executequery($sqlquery);
//     $rows=mysqli_num_rows($result);
//     if ($rows == 0) 
//     {
//       $sqlquery1 = "UPDATE  tbl_user set originalname='$name',uemail='$email',ucontactno='$phone',pincode='$pincode',address='$ad',username='$username',upassword='$password',regdate='$date',profile_img='$img' WHERE user_id='$user_id'";
//         $result1 = $obj->executequery($sqlquery1);
//         ////////////////"
        if ($result == 1) 
        
        {
             echo "<script>alert(' Updated Successfully'); window.location='profile.php' </script>";
        }
         else 
         {
             echo "<script>alert(' Updation Failed') ;window.location='profile.php' </script>";

            }

     }
   


}


?>