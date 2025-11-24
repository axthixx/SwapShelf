<?php
    include_once("../dboperation.php");
    $obj=new dboperation();
    if(isset($_POST['Submit']))
    {
    $catname=$_POST['categoryname'];
    $photo=$_FILES['categoryimage']['name'];
    move_uploaded_file($_FILES['categoryimage']['tmp_name'],"../Uploads/".$photo);
    
    $sqlquery="SELECT * FROM tbl_category where cat_name='$catname'";
    $result=$obj->executequery($sqlquery);
    $rows=mysqli_num_rows($result);
    if($rows==1)
    {
          echo "<script>alert('Already Exist!!');window.location='category.php'</script>";
    
    }
    else
    {
       $sqlquery1="INSERT INTO tbl_category (cat_name,cat_image) VALUES('$catname','$photo')";
        $result1=$obj->executequery($sqlquery1);
        if($result1==1)
        {
          echo "<script>alert('Registered Succesfully!!');window.location='categoryview.php'</script>";
    
        }
        else
        {
        echo "<script>alert('Registration Failed!!');window.location='category.php'</script>";
}
}
}
?>