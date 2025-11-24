<?php
session_start();
    include_once("../dboperation.php");
    $obj=new dboperation();
    if(isset($_POST['submit_review']))
    {
    $bid=$_POST['book_id'];
     $uid=$_SESSION["user_id"];
    $review_desc = mysqli_real_escape_string($obj->con, $_POST['review']); 

    $sqlquery="SELECT * FROM tbl_review where book_id='$bid'";
    $result=$obj->executequery($sqlquery);
    $rows=mysqli_num_rows($result);
   
       
        $date = date('Y-m-d');
       $sqlquery1="INSERT INTO tbl_review (book_id,review_desc,user_id,review_date) VALUES('$bid','$review_desc','$uid','$date')";
        $result1=$obj->executequery($sqlquery1);
        if($result1==1)
        {
     echo "<script>alert('Review Written Succesfully!!');window.location='singleview.php?book_id=$bid'</script>";
    
        }
        else
        {
        echo "<script>alert('Review Failed!!');window.location='singleview.php?book_id=$bid'</script>";
}

}
?>