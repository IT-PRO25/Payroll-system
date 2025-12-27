<?php

  //session_start(); //session_start() :-this is not required becoase the session is already actine with in header on belowe include 
include("../database/connection.php");
include("test.php");
$id =$_GET['id'];
$select="select*from employee where id='$id'";
             $result = mysqli_query($db, $select) or die(mysqli_error($db));
              while($row = mysqli_fetch_array($result))
              {   
                $zz= $row['id'];
                $fullname= $row['fullname'];
              }
              
              $id = $_GET['id'];
 ?>

<!DOCTYPE html>
<html lang="en">
    <head>
    <!-- Bootstrap CDN -->

         <title>Hr system</title>
   <link rel="icon" type="images/x-icon" href="../logo.jfif" />
        <meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1"/>
        <link rel="stylesheet" type="text/css" href="css/bootstrap.css"/>
        <!--this pervents see back page-->
    
        <script type="text/javascript">
     /*
      function perventBack(){window.history.forward()};
      setTimeout("perventBack()",0);
      window.onunload=function(){null;}
      */

  </script>

    </head>
<body style="background-color:#F2F3F4;">

            <form action="test.php" method="POST" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-body">
                        
                            <div class="form-group">
<label>ID:<h6 style="color:red;"></h6></label>
 <input type="text" name="id" class="form-control"value="<?php echo $zz;?>">
</div>
                            <div class="form-group">
<label>Employee file<h6 style="color:red;">(Optional)</h6></label>
 <input type="file" name="file2" class="form-control">
</div>
                            <div class="form-group">
<label>Guarantee file<h6 style="color:red;">(Optional)</h6></label>
 <input type="file" name="myfile" class="form-control">
 </div>

                            <div class="form-group">
<label> Employee Photo</label>
 <input type="file" name="photo" class="form-control">
</div>
                        <button name="save" class="btn btn-primary"><span class="glyphicon glyphicon-save"></span> Submit</button>
                        <button style="margin-left: 100px;"><a href="employee.php">Back</a></button>
                         
                    </div>
                 </div>
                </div>
            </form>
        </div>
    </div>




   


 
<script src="js/jquery-3.2.1.min.js"></script>
<script src="js/bootstrap.js"></script>
