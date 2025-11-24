 
<?php
include_once('header.php');
include_once('../dboperation.php');
$obj=new dboperation();


if(isset($_GET["locationid"]))
{
  $cid=$_GET["locationid"];
  $sql="select* from tbl_location where location_id='$cid'";
   $res=$obj->executequery($sql);
   $display=mysqli_fetch_array($res);
}
?>

<br><br><br>
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Location Edit</div>
                  </div>
                  <div class="card-body">
                <form action="locationeditaction.php" method="post" enctype="multipart/form-data">
                   <input type="hidden" name="location_id" id="location_id" value="<?php echo $display["location_id"];?>">
                    <div class="row">
                      <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                          <label for="email2">Location</label>
                          <input
                            type="text"
                            class="form-control"
                            id="locationname"
                            name="locationname"
                            value="<?php echo $display['location_name'];?>">
                            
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