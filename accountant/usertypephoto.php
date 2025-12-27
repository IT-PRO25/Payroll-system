
<?php
session_start();
$username=$_SESSION['username'];
require_once '../database/connection.php';

if(isset($_POST['UP'])){
     $phot = $_FILES['userphoto']['name'];
      $destination3 ='userphoto/photo/'. $phot;
    $extension = pathinfo($phot, PATHINFO_EXTENSION);
     $phots = $_FILES['userphoto']['tmp_name'];
         move_uploaded_file($phots,$destination3);

         $query="update user set photo='".$phot."' where username ='$username' ";
              $res2=mysqli_query($db,$query); 

              header('location:profile.php');        
          
}

?>