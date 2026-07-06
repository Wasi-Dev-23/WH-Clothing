<?php   

include("Header.php");
include("Connection.php");

$IdFromUrl = $_GET['id'];
$Querry = "SELECT * From product WHERE P_Id = '$IdFromUrl'";
$RunQuerry = mysqli_query($Conn,$Querry);
$ResultRunQuerry = MYSQLI_FETCH_ASSOC($RunQuerry);

$CategoryQuery = "SELECT * FROM category";
$result = mysqli_query($Conn,$CategoryQuery);
$data = mysqli_fetch_all($result,MYSQLI_ASSOC);

if (isset($_POST['Btn_Edit'])){
    $PName = $_POST['txtproname'];
    $PDes = $_POST['txtxprodes'];
    $PPrice = $_POST['txtproprice'];
    $PCategory = $_POST['txtprocategory'];
    $PImage = $_POST['txtproimage'];

    $UpdateQuerry = "UPDATE product Set P_Name='$PName', P_Des='$PDes', P_Price='$PPrice', P_Category='$PCategory', P_Image='$PImage' WHERE P_Id='$IdFromUrl'";
    $RunUpdateQuerry = mysqli_query($Conn,$UpdateQuerry);

     echo'
    <script>
        window.location.href="Show_Product.php"
    </script>
    ';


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
                                <h1 class="h4 text-info mb-4"><b>Edit Product Data</b></h1>
                            </div>
                            <form class="user" method="post" enctype="multipart/form-data">
                                <div class="form-group row">
                                    <div class="col-sm-8 mb-3 mb-sm-0">
                                        <input type="text" name="txtproname" value="<?php echo $ResultRunQuerry['P_Name'] ?>" class="form-control form-control-user border border-info" id="exampleFirstName"
                                            placeholder="Product Name">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="text" name="txtxprodes" value="<?php echo $ResultRunQuerry['P_Des'] ?>" class="form-control form-control-user border border-info" id="exampleLastName"
                                            placeholder="Product Description">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="text" name="txtproprice" value="<?php echo $ResultRunQuerry['P_Price'] ?>" class="form-control form-control-user border border-info" id="exampleInputEmail"
                                        placeholder="Product Price">
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-12 mb-3 mb-sm-0">
                                        <select name="txtprocategory" value="<?php echo $ResultRunQuerry['P_Category'] ?>" id="" class="form-control">
                                            <?php
                                            foreach($data  As $Category){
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
                                        <input type="file" name="txtproimage" value="<?php echo $ResultRunQuerry['P_Image'] ?>" class="form-control form-control-user border border-info">
                                    </div>
                                </div>
                                <input type="Submit" value="Update Product Data" name="Btn_Edit" class="btn btn-info btn-user btn-block">
                                <hr>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

<?php

include("Footer.php");


?>



