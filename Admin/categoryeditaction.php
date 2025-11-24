<?php
include_once("../dboperation.php");
$obj=new dboperation();

if (isset($_POST['Submit']))
{
    $id=$_POST['category_id'];
    $Category_name=$_POST['categoryname'];
    $Categoryimg=$_FILES["categoryimage"]["name"];
    move_uploaded_file($_FILES["categoryimage"]["tmp_name"], "../Uploads/".$Categoryimg);
    if($Categoryimg=='')
    {
    $sql1="UPDATE tbl_category set cat_name='$Category_name' where category_id=$id";
    $result=$obj->executequery($sql1);
    }
    else{
        $sql="UPDATE tbl_category set cat_name='$Category_name', cat_image='$Categoryimg' where category_id=$id";
    $result=$obj->executequery($sql);
    }
    if ($result == 1){
     echo "<script>alert('Saved Succesfully');window.location='categoryview.php' </script>";
    }
    else{
     echo "<script>alert('Registration failed');window.location='categoryview.php' </script>";
    }
}
?>