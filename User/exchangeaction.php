<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();
if (isset($_POST['exchange_request'])) 
    {
     $req_ownerid = $_POST['requested_owner_id'];
     $req_bid = $_POST['requested_book_id'];
     $off_bid = $_POST['offered_book_id'];
     $off_ownerid = $_POST['offered_owner_id'];
     $stat = 'Requested';
     $cdate = date("Y-m-d");
     
     if (!isset($_SESSION["user_id"])) {
    echo "<script>alert('Please login to continue'); window.location='../Guest/login.php';</script>";
    exit();
    }
}

    $user_id = $_SESSION["user_id"];
        $sql = "INSERT INTO tbl_exchange_request(req_ownerid,req_bookid,off_bookid,off_ownerid,exchange_status,exchange_date) 
        VALUES('$req_ownerid','$req_bid','$off_bid','$off_ownerid','$stat','$cdate')";
        $result = $obj->executequery($sql);
        if ($result == 1) {
            echo "<script>alert('Exchange Request Sent Successfully');window.location='index.php'</script>";
        } else {
            echo "<script>alert('Exchange Request Failed!');window.location='exchange.php'</script>";
        }
     
    ?>
