<?php 

include("Header.php");
include("Connection.php");

$IdFromURL = $_GET['id'];
$Querry = "SELECT * FROM category WHERE Track_Id = '$IdFromURL' ";
$RunQuerry = mysqli_query($Conn,$Querry);
$Result = mysqli_fetch_assoc($RunQuerry);

if (isset($_POST['Btn_Edit'])){
    $CName = $_POST['txtname'];
    $Size = $_POST['txtsize'];
    $Order = $_POST['txtorder'];
    $Price = $_POST['txtprice'];
    $Location = $_POST ['txtlocation'];

    $UpdateQuerry ="UPDATE category SET Cate_Name='$CName', Size='$Size', Orders='$Order', Price='$Price', Location='$Location' Where Track_Id = '$IdFromURL'";
    $RunUpdateQuerry = mysqli_query($Conn,$UpdateQuerry);
    
     echo'
    <script>
        window.location.href="Show_Category.php"
    </script>
    ';

    }

?>

<div class="container">

        <div class="card o-hidden border border-info shadow-lg my-5">
            <div class="card-body p-0">
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-info mb-4"><b>Edit Category Data</b></h1>
                            </div>
                            <form class="user" method="post">
                                <div class="form-group row">
                                    <div class="col-sm-8 mb-3 mb-sm-0">
                                        <input type="text" name="txtname" value="<?php echo $Result['Cate_Name'] ?> " class="form-control form-control-user border border-info" id="exampleFirstName"
                                            placeholder="Category Name">
                                    </div>
                                    <div class="col-sm-4">
                                        <input type="text" name="txtsize" value="<?php echo $Result['Size'] ?>" class="form-control form-control-user border border-info" id="exampleLastName"
                                            placeholder="Size">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="text" name="txtorder" value="<?php echo $Result['Orders'] ?>" class="form-control form-control-user border border-info" id="exampleInputEmail"
                                        placeholder="Orders">
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="text" name="txtprice" value="<?php echo $Result['Price'] ?>" class="form-control form-control-user border border-info" placeholder="$ Price">
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="text" name="txtlocation" value="<?php echo $Result['Location'] ?>" class="form-control form-control-user border border-info" placeholder="Location">
                                    </div>
                                </div>
                                <input type="Submit" value="Update Category Data" name="Btn_Edit" class="btn btn-info btn-user btn-block">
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