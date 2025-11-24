<?php
include_once("../dboperation.php");
$obj = new dboperation();
if (isset($_POST["submit"])) 
{
    $ad = $_POST["address"];
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["cnumber"];
    $pincode = $_POST["pin"];
    $username= $_POST["uname"];
    $password= $_POST["password"];
      $img = $_FILES["profile_img"]['name'];
     move_uploaded_file($_FILES['profile_img']["tmp_name"], "../UserUpload/".$img);
    $date=date('y-m-d');

    
    $sqlquery = "select * from tbl_user where username='$username'";
    $result = $obj->executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if ($rows == 0) 
    {
      $sqlquery1 = "insert into  tbl_user(originalname,uemail,ucontactno,pincode,address,username,upassword,regdate,profile_img)values('$name', '$email','$phone','$pincode','$ad','$username','$password','$date','$img')";
        $result1 = $obj->executequery($sqlquery1);
        if ($result1 == 1) 
        
        {
            $bodyContent = "Dear $name, Your registering is sucessfully completed in the website. You can access the SwapShelf website now.";
            $mailtoaddress = $email;
            require('phpmailer.php');

     echo "<script>alert(' Details Inserted Successfully'); window.location='login.php' </script>";
        }
         else 
         {
             echo "<script>alert(' Details Inserted Failed') ;window.location='index.php' </script>";

            }

    }
    else
    {
         echo "<script>alert('Duplicate Exist');window.location='index.php' </script>";
    }



}


?>