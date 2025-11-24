<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();
if (isset($_POST['Submit'])) {
     $n = mysqli_real_escape_string($obj->con, $_POST['bookname']);
     $l = mysqli_real_escape_string($obj->con, $_POST['language']);
     $g = mysqli_real_escape_string($obj->con, $_POST['category_id']);
     $d = mysqli_real_escape_string($obj->con, $_POST['describtion']);
     $a = mysqli_real_escape_string($obj->con, $_POST['author']);
     $p = mysqli_real_escape_string($obj->con, $_POST['price']);

     $image = $_FILES['bookimage']['name'];
     move_uploaded_file($_FILES['bookimage']["tmp_name"], "../Uploads/" . $image);
     if (!isset($_SESSION["user_id"])) {
    echo "<script>alert('Please login to continue'); window.location='../Guest/login.php';</script>";
    exit();
    }

    $user_id = $_SESSION["user_id"];


     $sql = "select * from  tbl_booklist where book_name='$n'";
     $res = $obj->executequery($sql);
     $rows = mysqli_num_rows($res);
     if ($rows > 0) {
          echo "<script>alert('Already Exists');window.location='booklist.php'</script>";
     } else {
           $sql = "INSERT INTO tbl_booklist (book_name,book_img,category_id,book_desc,author,book_price,language,b_status,b_ownerid,b_type) VALUES('$n','$image','$g','$d','$a','$p','$l','available','$user_id','User')";
          $result1 = $obj->executequery($sql);
          //echo $last_id = $obj->con->insert_id;
          //foreach ($l as $language) {
              // echo $sql1 = "INSERT INTO tbl_bookdetails(book_id,language_id,no_of_copy) VALUES('$last_id','$language','$cp''available')";
               //$result1 = $obj->executequery($sql1);
          }
          if ($result1 == 1) {
               echo "<script>alert('Registered Sucessfully');window.location='bookadd.php' </script>";
          } else {
                echo "<script>alert('Registration failed!');window.location='bookadd.php' </script";
          }

     }
?>