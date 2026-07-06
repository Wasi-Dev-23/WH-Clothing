<?php 

include("Header.php");
include("Connection.php");

if(isset($_POST['Btn_Add'])){
$CName = $_POST['txtname'];
$Query = "INSERT INTO category (Cate_Name) VALUES ('$CName')";
$Result = mysqli_query($Conn,$Query);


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
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-info mb-4"><b>Add Category</b></h1>
                            </div>
                            <form class="user" method="post">
                                <div class="form-group row">

                                    <div class="col-sm-12 mb-3 mb-sm-0">
                                        <input type="text" name="txtname" class="form-control form-control-user border border-info" id="exampleFirstName"
                                            placeholder="Category Name">
                                    </div>
                                </div>
                                <input type="Submit" value="Add Category" name="Btn_Add" class="btn btn-info btn-user btn-block">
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