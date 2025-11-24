 <?php include_once('./header.php');?>
 <?php include("../dboperation.php");
 $obj= new dboperation();
 $s="select * from tbl_booklist";
 $res=$obj->executequery($s);
 ?>
<br><br><br>
 <div class="container">
                <div class="card card-round">
                  <div class="card-header">
                    <div class="card-head-row card-tools-still-right">
                      <div class="card-title">Book view</div>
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
                            <th scope="col">Booklist</th>
                          </tr>
                          <tr>
                            <th>Sl.No</th>
                            <th>Book Name</th>
                            <th>Image</th>
                            <th>Author</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th>Language</th>
                            <th>Edit</th>
                            <th>Delete</th>
                          <?php
                          $i=0;
                          while($r=mysqli_fetch_array($res))
                          {
                            $i++;
                          ?>
                          <tr>
                           
                            <td><?php echo $i;?></td>
                            <td><?php echo $r["book_name"];?></td>
                            <td>
                            <img src="../Uploads/<?php echo $r['book_img']; ?>" style="width:100px;"/>
                            </td>
                            <td><?php echo $r["author"];?></td>
                            <td><?php echo $r["book_price"];?></td>
                            <td><?php echo $r["book_desc"];?></td>
                            <td><?php echo $r["language"];?></td>
                            <td><a href="bookedit.php?book_id=<?php echo $r["book_id"];?>">Edit</a></td>
                           <td><a href="bookdelete.php?book_id=<?php echo $r["book_id"];?>">Delete</a></td> 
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
            </div>
          </div>
        </div>
        <?php 
        include_once('footer.php');
        ?>
