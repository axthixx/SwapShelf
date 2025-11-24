<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();

// Check if user is logged in
if (!isset($_SESSION["user_id"])) {
    echo "<script>alert('Please login to continue'); window.location='../Guest/login.php';</script>";
    exit();
}

$user_id = $_SESSION["user_id"];

if (isset($_POST["action"])) {
    // BUY NOW ACTION
    $bookid = $_POST["book_id"];
    $qty = $_POST["qty"];
    $total = $_POST["total"];
    $DATE = date('Y-m-d');

    // Insert into booking with tbl_cart
    $sql_booking = "INSERT INTO tbl_cart (bookingdate, totalamount, status, user_id) 
                    VALUES ('$DATE', '$total', 'booked', '$user_id')";
    $result_booking = $obj->executequery($sql_booking);

    if ($result_booking) {
        $bookingid = mysqli_insert_id($obj->con);

        // Insert into bookingdetails in cartdetails
        $sql_details = "INSERT INTO tbl_cartdetails (cart_id, qty, amount, book_id, user_id,status) 
                        VALUES ('$cart_id', '$qty', '$total', '$bookid', '$user_id', 'booked1')";
        $result_details = $obj->executequery($sql_details);

        if ($result_details) {
            header("Location: payment.php?cart_id=$bookingid");
            exit();
        } else {
            echo "<script>alert('Failed to save booking details'); window.location='singleview.php?book_id=$bookid';</script>";
        }
    } else {
        echo "<script>alert('Booking failed'); window.location='singleview.php?book_id=$bookid';</script>";
    }

} else if (isset($_POST["action1"])) {
    // ADD TO CART ACTION
    $bookid = $_POST["book_id"];
    $qty = $_POST["qty"];
    $total = $_POST["total"];
    $s= "carted";

    // Check if product already in cart (bookingid = 0)
    $check_sql = "SELECT * FROM tbl_cart
                  WHERE user_id = '$user_id' AND cart_id = '0'";
    $existing = $obj->executequery($check_sql);

    if (mysqli_num_rows($existing) > 0) {
        // Product exists in cart — update quantity and total
        $row = mysqli_fetch_assoc($existing);
        $new_qty = $row['qty'] + $qty;
        $new_total = $row['totalamount'] + $total;

        $update_sql = "UPDATE tbl_cartdetails 
                       SET qty = '$new_qty', amount = '$new_total'
                       WHERE user_id = '$user_id' AND book_id = '$bookid' AND cartid = '0'";
        $result = $obj->executequery($update_sql);
    } else {
        // Product not in cart — insert new row
        $insert_sql = "INSERT INTO tbl_cartdetails (cart_id, qty, amount, book_id, user_id,status) 
                       VALUES ('0', '$qty', '$total', '$bookid', '$user_id','$s')";
        $result = $obj->executequery($insert_sql);
    }

    if ($result) {
        echo "<script>alert('Product added to cart'); window.location='viewcart.php';</script>";
    } else {
        echo "<script>alert('Failed to update cart'); window.location='singleview.php?book_id=$bookid';</script>";
    }
}
?>