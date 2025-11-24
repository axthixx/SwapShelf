 
<?php
include_once('header.php');
include_once('../dboperation.php');
$obj=new dboperation();


if(isset($_GET["book_id"]))
{
  $cid=$_GET["book_id"];
  $sql="select* from tbl_booklist where book_id='$cid'";
   $res=$obj->executequery($sql);
   $display=mysqli_fetch_array($res);
}
?>

<br><br><br>
              <div class="col-md-12">
                <div class="card">
                  <div class="card-header">
                    <div class="card-title">Book Edit</div>
                  </div>
                  <div class="card-body">
                <form action="bookeditaction.php" method="post" enctype="multipart/form-data">
                   <input type="hidden" name="book_id" value="<?php echo $display["book_id"];?>">
                    <div class="row">
                      <div class="col-md-6 col-lg-4">
                        <div class="form-group">
                          <label for="email2">Book</label>
                          <input
                            type="text"
                            class="form-control"
                            id="bookname"
                            name="bookname"
                            value="<?php echo $display["book_name"];?>";
                            placeholder="Enter book name.."
                          />
                          
                          <label for="email2">Book Image</label><br>
                          <img src="../Uploads/<?php echo $display['book_img']; ?>" style="width:100px;"/>
                          <input
                            type="file"
                            class="form-control"
                            id="bookimage"
                            name="bookimage"
                            placeholder="Insert Image.."
                          />

                          <label for="email2">Author</label>
                          <input
                            type="text"
                            class="form-control"
                            id="author"
                            name="author"
                            value="<?php echo $display["author"];?>";
                            placeholder="Enter Author Name.."
                          />
                          <label for="email2">Price</label>
                          <input
                            type="text"
                            class="form-control"
                            id="bprice"
                            name="bprice"
                            value="<?php echo $display["book_price"];?>";
                            placeholder="Enter book Price.."
                          />
                          <label for="email2">Describtion</label>
                          <input
                            type="text"
                            class="form-control"
                            id="bdesc"
                            name="bdesc"
                            value="<?php echo $display["book_desc"];?>";
                            placeholder="Enter book describtion.."
                          />
                          <label for="email2">Language</label>
                          <input
                            type="text"
                            class="form-control"
                            id="blang"
                            name="blang"
                            value="<?php echo $display["language"];?>";
                            placeholder="Enter language.."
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
