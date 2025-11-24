<?php include("header.php"); 
include_once("../dboperation.php");  
$obj = new dboperation();
$bookid= $_POST['offbook_id'];
$bprice = $_POST['book_price'];   
?>
<div class="container">
     <div class="row m-0"> 
        <div class="col-md-7 col-12">
             <div class="row"> 
                <div class="col-12 mb-4"> 
                    <div class="row box-right">
                         <div class="col-md-8 ps-0 ">
                             <p class="ps-3 textmuted fw-bold h6 mb-0">TOTAL RECIEVED</p>
                              <p class="h1 fw-bold d-flex" style ="color: #7a7a7a"> <span class=" fas fa-dollar-sign textmuted pe-1 h6 align-text-top mt-1"></span>
                              &nbsp&nbsp<?php echo $bprice ?> </p> 
                              
                             </div>
                         <div class="col-md-4"> 
                            <p class="p-blue"> 
                                <span class="fas fa-circle pe-2">
                               
                                </div> 
                            </div>
                         </div> 
            <form action="ex_processpay.php" method="post">  
                <input type="hidden" name="offbook_id" value="<?php echo $bookid; ?>">  
                <input type="hidden" name="requestid" value="<?php echo $_POST['requestid']; ?>">
                <input type="hidden" name="bprice" value="<?php echo $bprice; ?>">
                <input type="hidden" name="qty" value="1">
                <div class="col-12 px-0">
                    <div class="box-right">
                        <div class="d-flex mb-2">
                             <p class="fw-bold">Enter Payment Details</p> 
                                <p class="ms-auto textmuted"><span class="fas fa-times"></span></p>
                        </div>
                    <div class="d-flex mb-2"> 
                        <p class="h7">#AL2545</p> 
                        <p class="ms-auto bg btn btn-primary p-blue h8"><span class="far fa-clone pe-2"></span>
                        COPY PAYMENT LINK </p>
                        </div>
                        <div class="row"> 
                        <div class="col-12 mb-2">
                                <p class="textmuted h8">Full Name</p>
                                <input class="form-control" type="text" name="fullname" placeholder="Enter your name.." required>
                                </div> 
                                <div class="col-12 mb-2">
                                <p class="textmuted h8">Address</p>
                                <textarea class="form-control" name="address" rows="3" placeholder="Enter your address.." required></textarea>
                                </div> 
                                <div class="col-6"> 
                                <p class="textmuted h8">Issused on</p> 
                                <input class="form-control" type="text" placeholder="<?php echo date('M d, Y'); ?>" readonly> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
         </div>
                            <div class="col-md-5 col-12 ps-md-5 p-0 ">
                            <div class="box-left">
                               
                                <div class="h8">
                                            </div>
                                            <div class="">
                                                <p class="h7 fw-bold mb-1">Pay this Invoice</p>
                                                <p class="textmuted h8 mb-2">Make payment for this invoice by filling in the details</p>
                                    <div class="form">
                                        <div class="row"> 
                                        <div class="col-12">
                                                <div class="card border-0">
                                                    <input class="form-control ps-5" type="text" placeholder="Card number" required pattern="[0-9]{16}" title="Enter a valid 16-digit credit card number (no spaces)">
                                                    <span class="far fa-credit-card"></span>
                                                    </div> 
                                                </div>
                                                    <div class="col-6">
                                                        <input class="form-control my-3" type="text" placeholder="MM/YY">
                                                        </div>
                                                        <div class="col-6">
                                                            <input class="form-control my-3" type="text" placeholder="cvv" pattern="[0-9]{3,4}"  title="Enter a valid 3 or 4 digit CVV" required>
                                                            </div>
                                                            <p class="p-blue h8 fw-bold mb-3">MORE PAYMENT METHODS</p>
                                                            </div> 
                                                            
                                                                <button type="submit" name="submit" class="btn btn-primary w-100">
                                                                PAY 
                                                            <span class="fas fa-dollar-sign ms-2"></span><?php echo $bprice; ?>
                                                            <span class="ms-3 fas fa-arrow-right"></span>
                                                            </button>
                                                        </form>
                                                        </div>
                                                        </div>
                                                        </div>
                                                        </div>
                                                        </div>
                                                        </div>






<style>


@import url('https://fonts.googleapis.com/css2?family=Poppins&display=swap');

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif
}

p {
    margin: 0
}

.container {
    max-width: 900px;
    margin: 30px auto;
    background-color: #e8eaf6;
    padding: 35px;
}

.box-right {
    padding: 30px 25px;
    background-color: white;
    border-radius: 15px
}

.box-left {
    padding: 20px 20px;
    background-color: white;
    border-radius: 15px
}

.textmuted {
    color: #7a7a7a
}

.bg-green {
    background-color: #d4f8f2;
    color: #06e67a;
    padding: 3px 0;
    display: inline;
    border-radius: 25px;
    font-size: 11px
}

.p-blue {
    font-size: 14px;
    color: #1976d2
}

.fas.fa-circle {
    font-size: 12px
}

.p-org {
    font-size: 14px;
    color: #fbc02d
}

.h7 {
    font-size: 15px
}

.h8 {
    font-size: 12px
}

.h9 {
    font-size: 10px
}

.bg-blue {
    background-color: #dfe9fc9c;
    border-radius: 5px
}

.form-control {
    box-shadow: none !important
}

.card input::placeholder {
    font-size: 14px
}

::placeholder {
    font-size: 14px
}

input.card {
    position: relative
}

.far.fa-credit-card {
    position: absolute;
    top: 10px;
    padding: 0 15px
}

.fas,
.far {
    cursor: pointer
}

.cursor {
    cursor: pointer
}

.btn.btn-primary {
    box-shadow: none;
    height: 40px;
    padding: 11px
}

.bg.btn.btn-primary {
    background-color: transparent;
    border: none;
    color: #1976d2
}

.bg.btn.btn-primary:hover {
    color: #539ee9
}

@media(max-width:320px) {
    .h8 {
        font-size: 11px
    }

    .h7 {
        font-size: 13px
    }

    ::placeholder {
        font-size: 10px
    }
}


    </style>



<?php
include('footer.php');
?>