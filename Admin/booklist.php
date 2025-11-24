<?php 
include_once('header.php');
include_once("../dboperation.php");
$obj = new dboperation();
$sql1 = "select * from tbl_category";
$res = $obj->executequery($sql1);
?>
<br><br><br>
<div class="col-md-12">
  <div class="card">
    <div class="card-header">
      <div class="card-title">Book Registration</div>
    </div>
    <div class="card-body">
      <form action="booklistaction.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
          <div class="row">
            <div class="col-md-6 col-lg-4">

              <div class="form-group">
                <label for="bookname">Book Name</label>
                <input
                  type="text"
                  class="form-control"
                  id="bookname"
                  name="bookname"
                  placeholder="What's the book ?"
                  
                  pattern="[[A-Za-z0-9\s'.,-:!?]{2,}"
                  title="Please fill out this field with letters, spaces, or apostrophes only"required>
              </div>

              <div class="form-group">
                <label>Select a Genre</label>
                <select class="form-control" name="category_id" id="category_id" required>
                  <option value="">--------Select Genre-----------</option>
                  <?php
                  while ($r = mysqli_fetch_array($res)) { ?>
                    <option value="<?php echo $r["category_id"]; ?>">
                      <?php echo $r["cat_name"]; ?>
                    </option>
                  <?php } ?>
                </select>
              </div>

              <div class="form-group">
                <label for="author">Book Author</label>
                <input
                  type="text"
                  class="form-control"
                  id="author"
                  name="author"
                  placeholder="Who is the author ?"
                  title="Please fill out this field "required>
              </div>

              <div class="form-group">
                <label for="bookimage">Book Image</label>
                <input
                  type="file"
                  class="form-control"
                  id="bookimage"
                  name="bookimage"
                  accept="image/*"
                  required
                  title="Please upload a book image">
              </div>

              <div class="form-group">
                <label for="language">Book Language</label>
                <select
                  class="form-control"
                  id="language"
                  name="language"
                  required
                  title="Please select a language">
                  <option value="">-- Select Language --</option>
                  <option value="English">English</option>
                  <option value="Hindi">Hindi</option>
                  <option value="Malayalam">Malayalam</option>
                  <option value="Tamil">Tamil</option>
                  <option value="Telugu">Telugu</option>
                  <option value="Kannada">Kannada</option>
                  <option value="Marathi">Marathi</option>
                  <option value="Gujarati">Gujarati</option>
                  <option value="Other">Other</option>
                </select>
              </div>

              <div class="form-group">
                <label for="price">Book Price</label>
                <input
                  type="number"
                  class="form-control"
                  id="price"
                  name="price"
                  placeholder="What's the price ?"
                  min="1"
                  required
                  title="Please enter a valid positive number">
              </div>

              <div class="form-group">
                <label for="describtion">Book Description</label>
                <textarea
                  class="form-control"
                  rows="3"
                  id="describtion"
                  name="describtion"
                  placeholder="Also mention: Used / New"
                  title="Please describe the book briefly"></textarea>
              </div>

              <div class="card-action">
                <button class="btn btn-success" type="Submit" name="Submit">Submit</button>
                <button class="btn btn-danger" type="reset">Cancel</button>
              </div>

            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<br><br><br><br><br><br>
</div>
<?php 
include_once('footer.php');
?> 
