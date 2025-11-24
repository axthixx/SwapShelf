<?php
session_start();
include_once('header.php');
include_once('../dboperation.php');
$obj = new dboperation();
$customerId = $_SESSION['user_id'];

// Update cart if form submitted
if (isset($_POST['update_cart'])) {
    foreach ($_POST['qty'] as $bookId => $qty) {
        $price = $_POST['book_price'][$bookId];
        $total = $qty * $price;
        $obj->executequery("UPDATE tbl_cartdetails SET qty='$qty', totalamount='$total' WHERE book_id='$bookId' AND user_id='$customerId' AND cart_id='0'");
    }
}

// Fetch cart items
$sql = "SELECT * FROM tbl_cartdetails 
        INNER JOIN tbl_booklist ON tbl_cartdetails.book_id = tbl_booklist.book_id 
        WHERE user_id='$customerId' AND cart_id='0'";
$res = $obj->executequery($sql);
?>

<h2>My Cart</h2>
<form action="cartpayment.php"  method="POST">
    <!--<input type="hidden" name="book_id" value="<?php echo $bookId; ?>">-->


    <table border="1" width="100%" cellpadding="10">
        <tr>
            <th>Image</th>
            <th>Book Name</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
        </tr>
        <?php
        $grandTotal = 0;
        while ($row = mysqli_fetch_array($res)) {
            $bookId = $row['book_id'];
            $price = $row['book_price'];
            $qty = $row['qty'];
            $total = $price * $qty;
            $grandTotal += $total;
        ?>
        <tr>
            <td><img src="../uploads/<?php echo $row['book_img']; ?>" width="70"></td>
            <td><?php echo $row['book_name']; ?></td>
            <td>₹<?php echo $price; ?></td>
            <td>
                <input type="number" name="qty[<?php echo $bookId; ?>]" value="<?php echo $qty; ?>" max="1" min="1" style="width: 60px;">
            </td>
            <td>₹<?php echo $total; ?></td>
        </tr>
        <?php } ?>
        <tr>
            <td colspan="4" align="right"><strong>Grand Total</strong></td>
            <td><strong>₹<?php echo $grandTotal; ?></strong></td>
    <input type="hidden" name="total_amount" value="<?php echo $grandTotal; ?>">

        </tr>
    </table>
    <br>
    <center>
      
        <button type="submit" name="submit">Pay Now</button>
    </center>

</form>

<?php include('footer.php'); ?>