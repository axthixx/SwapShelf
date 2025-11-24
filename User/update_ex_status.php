<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();

     
     if (!isset($_SESSION["user_id"])) {
    echo "<script>alert('Please login to continue'); window.location='../Guest/login.php';</script>";
    exit();
    }

 $user_id = $_SESSION["user_id"];
    if (isset($_POST["Accepted"])) {
        $cid = $_POST["requestid"];
        $sql = "UPDATE tbl_exchange_request SET exchange_status='Accepted' WHERE exchange_id=$cid";
        $result = $obj->executequery($sql);
         if ($result == 1) {
            echo "<script>alert('Exchange Request Accepted Successfully');window.location='status_view.php'</script>";
        } else {
            echo "<script>alert('Exchange Request Failed To Accept!');window.location='status_view.php'</script>";
        }
       

        } 
    elseif (isset($_POST["Rejected"])) {
        $cid = $_POST["requestid"];
        $sql = "UPDATE tbl_exchange_request SET exchange_status='Rejected' WHERE exchange_id=$cid";
        $result = $obj->executequery($sql);
         if ($result == 1) {
            echo "<script>alert('Exchange Request Rejected Successfully');window.location='status_view.php'</script>";
        } else {
            echo "<script>alert('Exchange Request Failed To Reject!');window.location='status_view.php'</script>";
        }
        }


?>