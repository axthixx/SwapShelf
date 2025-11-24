<?php
session_start();

include_once('header.php');
  include_once("../dboperation.php");
    $obj=new dboperation();
$sql1="select* from tbl_category";
$res=$obj->executequery($sql1);

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to add your book'); window.location='../Guest/login.php';</script>";
    exit();
}

?>
<br><br><br>
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Book Registration</div>
                  </div>
                  <div class="card-body">
                <form action="bookaddaction.php" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                            <div class="row">
                      <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                          <label for="email2">Book Name</label>
                          <input
                            type="text"
                            class="form-control"
                            id="bookname"
                            name="bookname"
                            placeholder="What's the book ?" required pattern="[A-Za-z0-9\s'.,-:!?]{2,}"
                        title="Please fill out this field with letters only">
                     
                           </div>
                  <div class="form-group">
                  <label>Select a Genre</label>
                 <select class="form-control" name="category_id" id="category_id" >
            <option value="">--------Select Genre-----------</option>
            <?php
            while ($r = mysqli_fetch_array($res)) 
            { ?>
              <option value="<?php echo $r["category_id"]; ?>">
                <?php echo $r["cat_name"]; ?>
              </option>
            <?php } ?>
          </select>
        </div>
  <div class="form-group">
                          <label for="email2">Book Author</label>
                          <input
                            type="text"
                            class="form-control"
                            id="author"
                            name="author"
                            placeholder="Who is the author ?" required
                        title="Please fill out this field ">
 </div>
                            <div class="form-group">
                          <label for="email2">Book img</label>
                          <input
                            type="file"
                            class="form-control"
                            id="bookimage"
                            name="bookimage"
                            placeholder="Insert Image.." required
                        title="Please fill out this field " >
                             </div>
                            <div class="form-group">
                          <label for="email2">Book Language</label>
                          <select
    class="form-control"
    id="language"
    name="language"
    required
    title="Please select the language"
>
    <option value="">-- Select Language --</option>
    <option value="English">English</option>
    <option value="Malayalam">Malayalam</option>
    <option value="Hindi">Hindi</option>
    <option value="Tamil">Tamil</option>
    <option value="Kannada">Kannada</option>
    <option value="Telugu">Telugu</option>
    <option value="Marathi">Marathi</option>
    <option value="Other">Other</option>
</select>

                             </div>
                            <div class="form-group">
                          <label for="email2">Book price</label>
                          <input
                            type="text"
                            class="form-control"
                            id="price"
                            name="price"
                            placeholder="What's the price ?" required
                        title="Please fill out this field ">
                            <div class="form-group">
                          <label for="email2">Book Description</label>
                          <textarea class="form-control" rows="3" id="describtion" name="describtion" placeholder="Also Mention: Used/New"></textarea>
                          
                         
                            </div>

                  <div class="card-action">
                    <button class="btn btn-success" type="Submit" name="Submit">Submit</button>
                    <button class="btn btn-danger">Cancel</button>
                  </div>
                </Form>
                </div>
              </div>
            </div>
            
 <?php 
include_once('footer.php');
?>