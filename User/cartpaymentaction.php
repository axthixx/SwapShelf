<?php
session_start();
include_once("../dboperation.php");
$obj = new dboperation();

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to continue'); window.location='../Guest/login.php';</script>";
    exit();
}

if (isset($_POST["submit"])) {
    $gt = floatval($_POST["gt"]); // Grand total
    $user_id = $_SESSION['user_id'];
    $cdate = date("Y-m-d");
    $status = "Paid";
    $deliveryaddress = mysqli_real_escape_string($obj->con, $_POST['address']);

    // ✅ Step 1: Insert into tbl_cart
    $cartSql = "INSERT INTO tbl_cart(totalamount, bookingdate, status)
                VALUES ('$gt', '$cdate', '$status')";
    $cartResult = mysqli_query($obj->con, $cartSql);

    if ($cartResult) {
        // ✅ Get the last inserted cart ID
        $cartId = mysqli_insert_id($obj->con);

        // ✅ Step 2: Insert into tbl_payment
        $paymentSql = "INSERT INTO tbl_payment (cart_id, p_totalamount, p_status, user_id, pay_date, deliveryaddress)
                       VALUES ('$cartId', '$gt', '$status', '$user_id', '$cdate', '$deliveryaddress')";
        $paymentResult = mysqli_query($obj->con, $paymentSql);

        // ✅ Step 3: Update cart details (mark items as Paid)
        $updateCartSql = "UPDATE tbl_cartdetails 
                          SET cart_id = '$cartId', status = 'Paid' 
                          WHERE cart_id = 0 AND user_id = '$user_id'";
        mysqli_query($obj->con, $updateCartSql);

        // ✅ Step 4: Mark all purchased books as Sold
        $bookSql = "SELECT book_id FROM tbl_cartdetails 
                    WHERE cart_id = '$cartId' AND user_id = '$user_id'";
        $bookRes = mysqli_query($obj->con, $bookSql);

        if ($bookRes && mysqli_num_rows($bookRes) > 0) {
            while ($b = mysqli_fetch_assoc($bookRes)) {
                $book_id = $b['book_id'];
                mysqli_query($obj->con, "UPDATE tbl_booklist SET b_status = 'Sold' WHERE book_id = '$book_id'");
            }
        }

        if ($paymentResult) {
            echo "<script>alert('Payment successful!'); window.location='thankyou.php';</script>";
        } else {
            echo "<script>alert('Payment failed: " . mysqli_error($obj->con) . "'); window.location='cart.php';</script>";
        }

    } else {
        echo "<script>alert('Cart creation failed: " . mysqli_error($obj->con) . "'); window.location='cart.php';</script>";
    }
}
?>
