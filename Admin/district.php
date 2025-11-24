 
<?php include_once('header.php');
?>
<br><br><br>
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">District Registration</div>
                  </div>
                  <div class="card-body">
                <form action="districtaction.php" method="post">
                    <div class="row">
                      <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                          <label for="email2">District</label>
                          <input
                            type="text"
                            class="form-control"
                            id="districtname"
                            name="districtname"
                            placeholder="Enter District.."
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