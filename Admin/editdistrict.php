 
<?php
include_once('header.php');
include_once('../dboperation.php');
$obj=new dboperation();


if(isset($_GET["district_id"]))
{
  $cid=$_GET["district_id"];
  $sql="select* from tbl_district where district_id='$cid'";
   $res=$obj->executequery($sql);
   $display=mysqli_fetch_array($res);
}
?>

<br><br><br>
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">District Edit</div>
                  </div>
                  <div class="card-body">
                <form action="editdistrictaction.php" method="post" enctype="multipart/form-data">
                   <input type="hidden" name="district_id" value="<?php echo $display["district_id"];?>">
                    <div class="row">
                      <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                          <label for="email2">District</label>
                          <input
                            type="text"
                            class="form-control"
                            id="districtname"
                            name="districtname"
                            value="<?php echo $display["district_name"];?>";
                            placeholder="Enter District Name.."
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