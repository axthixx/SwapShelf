<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();

if (!isset($_SESSION["user_id"])) {
    echo "<script>alert('Please login to continue'); window.location='../Guest/login.php';</script>";
    exit();
}

$user_id = $_SESSION["user_id"];

if (isset($_POST['submit'])) {
    $deliveryaddress = mysqli_real_escape_string($obj->con, $_POST['address']);
    $pay_date = date('Y-m-d');
    $status = "Paid";

    // Ensure all fields exist
    if (!empty($_POST['offbook_id']) && !empty($_POST['qty']) && !empty($_POST['bprice']) && !empty($_POST['requestid'])) {

        $offbook_id = intval($_POST['offbook_id']);   // Offered book
        $qty = intval($_POST['qty']);
        $price = floatval($_POST['bprice']);
        $requestid = intval($_POST['requestid']);

        // Fetch requested book id
        $sql_reqbook = "SELECT req_bookid FROM tbl_exchange_request WHERE exchange_id = '$requestid'";
        $res_reqbook = mysqli_query($obj->con, $sql_reqbook);
        $reqbook_id = 0;
        if ($res_reqbook && mysqli_num_rows($res_reqbook) > 0) {
            $req = mysqli_fetch_assoc($res_reqbook);
            $reqbook_id = $req['req_bookid'];
        }

        $totalamount = $price * $qty;

        // 🔹 Insert payment record
        $sql_insert = "INSERT INTO tbl_payment (book_id, cart_id, pay_date, p_status, p_totalamount, deliveryaddress, user_id)
                       VALUES ('$offbook_id', NULL, '$pay_date', '$status', '$totalamount', '$deliveryaddress', '$user_id')";
        $result = mysqli_query($obj->con, $sql_insert);

        if ($result) {
            // ✅ Update exchange request status
            $sql_update = "UPDATE tbl_exchange_request 
                           SET exchange_status = 'Paid' 
                           WHERE exchange_id = '$requestid'";
            mysqli_query($obj->con, $sql_update);

            // ✅ Mark both offered and requested books as 'Sold'
            $sql_sold1 = "UPDATE tbl_booklist SET b_status = 'Sold' WHERE book_id = '$offbook_id'";
            $sql_sold2 = "UPDATE tbl_booklist SET b_status = 'Sold' WHERE book_id = '$reqbook_id'";
            mysqli_query($obj->con, $sql_sold1);
            mysqli_query($obj->con, $sql_sold2);

            echo "<script>alert('Payment successful!'); window.location='thankyou.php';</script>";
        } else {
            echo "<script>alert('Payment failed: " . mysqli_error($obj->con) . "'); window.location='payment.php?book_id=$offbook_id';</script>";
        }

    } else {
        echo "<script>alert('Missing payment details.'); window.location='payment.php';</script>";
    }
}
?>
