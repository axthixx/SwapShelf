<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();

if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Please login first'); window.location='../Guest/login.php';</script>";
    exit();
}

$bookid = $_GET['book_id'];
$userid = $_SESSION['user_id'];

// Verify book belongs to user
$sql = "select * from tbl_booklist where book_id='$bookid' and b_ownerid='$userid'";
$res = $obj->executequery($sql);

if(mysqli_num_rows($res) > 0){
    $del = "delete from tbl_booklist where book_id='$bookid'";
    $obj->executequery($del);
    echo "<script>alert('Book removed successfully'); window.location='usercollectview.php';</script>";
} else {
    echo "<script>alert('Invalid book or permission denied'); window.location='usercollectview.php';</script>";
}
?>
