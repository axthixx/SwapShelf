 
<?php
include_once('header.php');
include_once('../dboperation.php');
$obj=new dboperation();


if(isset($_GET["category_id"]))
{
  $cid=$_GET["category_id"];
  $sql="select* from tbl_category where category_id='$cid'";
   $res=$obj->executequery($sql);
   $display=mysqli_fetch_array($res);
}
?>

<br><br><br>
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Genre Edit</div>
                  </div>
                  <div class="card-body">
                <form action="categoryeditaction.php" method="post" enctype="multipart/form-data">
                   <input type="hidden" name="category_id" value="<?php echo $display["category_id"];?>">
                    <div class="row">
                      <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                          <label for="email2">Genre</label>
                          <input
                            type="text"
                            class="form-control"
                            id="categoryname"
                            name="categoryname"
                            value="<?php echo $display["cat_name"];?>";
                            placeholder="Enter Genre.."
                          />
                          
                          <label for="email2">Genre Image</label><br>
                          <img src="../Uploads/<?php echo $display['cat_image']; ?>" style="width:100px;"/>
                          <input
                            type="file"
                            class="form-control"
                            id="categoryimage"
                            name="categoryimage"
                            placeholder="Insert Image.."
                          />

                          <!-- <small id="emailHelp2" class="form-text text-muted"
                            >We'll never share your email with anyone
                            else.</small
                          > -->
                        </div>
                
                      </div>
                    </div>
                  </div>
                  <div class="card-action">
                    <button class="btn btn-success" type="Submit" name="Submit">Submit</button>
                    <button class="btn btn-danger">Cancel</button>
                  </div>
                </Form>
                </div>
              </div>
            </div>
          </div>
        </div>
<?php 
include_once('footer.php');
?>