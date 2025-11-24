 <?php include_once('./header.php');?>
 <?php include("../dboperation.php");
 $obj= new dboperation();
 $s="select * from tbl_category";
 $res=$obj->executequery($s);
 ?>
<br><br><br>
 <div class="container">
                <div class="card card-round">
                  <div class="card-header">
                    <div class="card-head-row card-tools-still-right">
                      <div class="card-title">Category view</div>
                      <div class="card-tools">
                        <div class="dropdown">
                          <button
                            class="btn btn-icon btn-clean me-0"
                            type="button"
                            id="dropdownMenuButton"
                            data-bs-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                          >
                            <i class="fas fa-ellipsis-h"></i>
                          </button>
                          <div
                            class="dropdown-menu"
                            aria-labelledby="dropdownMenuButton"
                          >
                            <a class="dropdown-item" href="#">Action</a>
                            <a class="dropdown-item" href="#">Another action</a>
                            <a class="dropdown-item" href="#"
                              >Something else here</a>
                            >
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
            
                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <!-- Projects table -->
                      <table class="table align-items-center mb-0">
                        <thead class="thead-light">
                          <tr>
                            <th scope="col">Category</th>
                          </tr>
                          <?php
                          while($r=mysqli_fetch_array($res))
                          {
                          ?>
                          <tr>
                            <td><?php echo $r["cat_name"];?></td>
                            <td>
                            <img src="../Uploads/<?php echo $r['cat_image']; ?>" style="width:100px;"/>
                            </td>
                            <td><a href="categoryedit.php?category_id=<?php echo $r["category_id"];?>">Edit</a></td>
                           <td><a href="categorydelete.php?category_id=<?php echo $r["category_id"];?>">Delete</a></td> 
                          </tr>
                          <?php } ?>
                        </thead>
                        <tbody>
                         
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
      
<?php include_once("footer.php")?>