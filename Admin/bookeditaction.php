<?php
include_once("../dboperation.php");
$obj=new dboperation();

if (isset($_POST['Submit']))
{
    $id=$_POST['book_id'];
    $Category_name=$_POST['bookname'];
    $Categoryimg=$_FILES["bookimage"]["name"];
    $a=$_POST['author'];
    $p=$_POST['bprice'];
    $d=$_POST['bdesc'];
    $l=$_POST['blang'];
    

    move_uploaded_file($_FILES["bookimage"]["tmp_name"], "../Uploads/".$Categoryimg);
    if($Categoryimg=='')
    {
    $sql1="UPDATE tbl_booklist set book_name='$Category_name',author='$a',book_price='$p',book_desc='$d',language='$l' where book_id=$id";
    $result=$obj->executequery($sql1);
    }
    else{
        $sql="UPDATE tbl_booklist set book_name='$Category_name', book_img='$Categoryimg',author='$a',book_price='$p',book_desc='$d',language='$l' where book_id=$id";
    $result=$obj->executequery($sql);
    }
    if ($result == 1){
     echo "<script>alert('Saved Succesfully');window.location='booklistview.php' </script>";
    }
    else{
     echo "<script>alert('Registration failed');window.location='booklistview.php' </script>";
    }
}
?>