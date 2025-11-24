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
    $book_id = (int)$_POST['book_id'];
    $qty = (int)$_POST['qty'];
    $pay_date = date('Y-m-d');
    $status = "Paid";

    // Fetch book price
    $sql_book = "SELECT book_price, b_status FROM tbl_booklist WHERE book_id = '$book_id'";
    $res_book = $obj->executequery($sql_book);

    if ($res_book && mysqli_num_rows($res_book) > 0) {
        $book = mysqli_fetch_assoc($res_book);
        $price = (float)$book['book_price'];

        // Prevent paying for sold books
        if (strtolower($book['status']) == 'sold') {
            echo "<script>alert('This book has already been sold.'); window.location='singleview.php?book_id=$book_id';</script>";
            exit();
        }

        $totalamount = $price * $qty;

        // INSERT
        $sql_insert = "INSERT INTO tbl_payment (book_id, cart_id, pay_date, p_status, p_totalamount, deliveryaddress, user_id)
                       VALUES ('$book_id', NULL, '$pay_date', '$status', '$totalamount', '$deliveryaddress', '$user_id')";

        $result = mysqli_query($obj->con, $sql_insert);

        if ($result) {
            // Update book status
            $sql_update = "UPDATE tbl_booklist SET b_status='Sold' WHERE book_id='$book_id'";
            mysqli_query($obj->con, $sql_update);

            echo "<script>alert('Payment successful!'); window.location='thankyou.php';</script>";
        } else {
            $error = mysqli_error($obj->con);
            echo "<script>alert('Payment failed. Error: " . addslashes($error) . "'); window.location='payment.php?book_id=$book_id';</script>";
        }

    } else {
        echo "<script>alert('Book not found.'); window.location='singleview.php?book_id=$book_id';</script>";
    }
}
?>
