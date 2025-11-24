<?php
include_once ('header.php');
include_once("../dboperation.php");
$obj=new dboperation();
$sqlquery="select * from tbl_district";
$result=$obj->executequery($sqlquery);

?>
                         
<?php include_once('header.php');
?>
<br><br><br>
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Location Registration</div>
                  </div>
                  <div class="card-body">
                <form action="locationaction.php" method="post">
                    <div class="row">
                      <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                          <div class="form-group">
                          <label for="smallSelect">District</label>
                          <select
                            class="form-select form-control-sm"
                            id="dis_id" name="dis_id"
                          >
                            <option>Choose Your District</option>
                            
                    <?php
                      while($display=mysqli_fetch_array($result))
                      {
                      ?>
                      <option value="<?php echo $display["district_id"];?>"><?php echo $display["district_name"];?></option>
                      <?php
                      }
                      ?> 
                          </select>
                        </div>
                        <input
                            type="text"
                            class="form-control"
                            id="loc_name"
                            name="loc_name"
                            placeholder="Enter Location.."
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