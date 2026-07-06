<?php   

include("Header.php");
include("Connection.php");

$Querry = "SELECT * From category";
$RunQuerry = mysqli_query($Conn,$Querry);
$Result = mysqli_fetch_all($RunQuerry,MYSQLI_ASSOC);

if(isset($_POST['Btn_Add'])){
    $PName = $_POST['txtproname'];
    $PDesc = $_POST['txtxprodes'];
    $PPrice = $_POST['txtproprice'];
    $PCategory = $_POST['txtprocategory'];
    $imageInfo= $_FILES['txtproimage'];
    $imageName = $imageInfo['name'];    
    $uniq = uniqid();
    $newImageName = $uniq.$imageName;
    

    move_uploaded_file($imageInfo['tmp_name'],"Uploads/".$newImageName);

    $InsertQuerry = "INSERT INTO product (P_Name,P_Des,P_Price,P_Category,P_Image)
                     VALUES ('$PName','$PDesc','$PPrice','$PCategory','$newImageName')";
                     
                     $RunInsertQuerry = mysqli_query($Conn,$InsertQuerry);
                     
}

?>

<div class="container">

        <div class="card o-hidden border border-info shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-info mb-4"><b>Add Product</b></h1>
                            </div>
                            <form class="user" method="post" enctype="multipart/form-data">
                                <div class="form-group row">
                                    <div class="col-sm-8 mb-3 mb-sm-0">
                                        <input type="text" name="txtproname" class="form-control form-control-user border border-info" id="exampleFirstName"
                                            placeholder="Product Name">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="text" name="txtxprodes" class="form-control form-control-user border border-info" id="exampleLastName"
                                            placeholder="Product Description">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="text" name="txtproprice" class="form-control form-control-user border border-info" id="exampleInputEmail"
                                        placeholder="Product Price">
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-12 mb-3 mb-sm-0">
                                        <select name="txtprocategory" id="" class="form-control">
                                            <?php
                                            foreach($Result As $Category){
                                            ?>
                                            <option value="<?php echo $Category['Track_Id'];?>"> 
                                                <?php echo $Category['Cate_Name'];?>
                                            </option>
                                            <?php 
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-12 mb-3 mt-3">
                                        <input type="file" name="txtproimage" class="form-control form-control-user border border-info">
                                    </div>
                                </div>
                                <input type="Submit" value="Add Product" name="Btn_Add" class="btn btn-info btn-user btn-block">
                                <hr>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>



<?php

include("Footer.php")

?>