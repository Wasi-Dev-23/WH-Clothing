<?php 

include("Header.php");
include("Connection.php");

$IdFromURL=$_GET['id'];

$Querry = "DELETE From category WHERE Track_Id='$IdFromURL'";
$RunQuerry = mysqli_query($Conn,$Querry);

echo'
    <script>
        window.location.href="Show_Category.php"
    </script>
    ';


?>


<?php 

include("Footer.php");

?>