<?php

include("Header.php");
include("Connection.php");

$Querry = "SELECT * FROM product";
$RunQuerry = mysqli_query($Conn,$Querry);
$Data = mysqli_fetch_all($RunQuerry,MYSQLI_ASSOC);
    
?>



<!-- Custom styles for this template -->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <!-- Custom styles for this page -->
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

<div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="text-info text-center"><b>Product Data</b></h1>

                        <div class="card-body text-info">
                            <div class="table-responsive text-info">
                                <table class="table table-bordered text-info" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Product Id</th>
                                            <th>Product Name</th>
                                            <th>Product Desc</th>
                                            <th>Product Price</th>
                                            <th>Product Category</th>
                                            <th>Product Image</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    
                                    <tbody> 
                                        <?php 
                                        foreach($Data as $record){
                                        ?>

                                        <tr>
                                            <td>
                                                <?php 
                                                echo $record['P_Id']
                                                ?>
                                            </td>

                                            <td>
                                                <?php 
                                                echo $record['P_Name']
                                                ?>
                                            </td>
                                            
                                            <td>
                                                <?php 
                                                echo $record['P_Des']
                                                ?>
                                            </td>

                                            <td>
                                                <?php 
                                                echo $record['P_Price']
                                                ?>
                                            </td>

                                            <td>
                                                <?php 
                                                echo $record['P_Category']
                                                ?>
                                            </td>

                                            <td>
                                                <img src="Uploads/<?php echo $record ['P_Image']?>" class="img-fluid" alt="">
                                            </td>

                                            <td>
                                                <a href="Edit_Product.php?id=<?php echo $record['P_Id'];?>">
                                                    <button class="btn btn-dark">
                                                        <i class="fa-regular fa-pen-to-square"></i>
                                                    </button>
                                                </a>

                                                <a href="Delete_Product.php?id=<?php echo $record['P_Id'];?> ">
                                                    <button class="btn btn-danger">
                                                        <i class="fa-solid fa-trash"></i>   
                                                    </button>
                                                </a>
                                            </td>
                                        </tr>

                                        <?php 
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>


<?php

include("Footer.php");


?>

    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/datatables-demo.js"></script>