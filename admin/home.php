<?php
 include('../database/connection.php');
 include('header.php');
if(isset($_SESSION['username'])){
   $user=$_SESSION['username'];
}
  ?>
  <style type="text/css">
    body{
   background-image:url(ADMIN.png);
}
 .static{
  top:0;
   position: sticky;
   background:#ABEBC6;
}
        </style>
     
     <body>
        <img src="../image/admin.png" style="height: 600px;width: 1350px;">
        <h3 style="margin-top: -550px;margin-left: 200px;color: white;font-family: gergorian;">Administrator Can Manage:</h3>
          <input type="radio" style="margin-top: 35px;margin-left: 70px;font-family: gergorian;"><label  style="color: white;font-family: gergorian;font-size: 18px;">Add New User</label>
          <input type="radio" style="margin-top: 20px;margin-left: 70px;font-family: gergorian;"><label  style="color: white;font-family: gergorian;font-size: 18px;">Edit User Access Privilage</label>
          <input type="radio" style="margin-top: 15px;margin-left: 70px;font-family: gergorian;"><label  style="color: white;font-family: gergorian;font-size: 18px;">Remove User from Access</label>
           
<div style="margin-left: 500px;">
<div class="col"style="width: 250px;">
            <div class="card">
                <div class="card-body">
                    <div class="">
                    
                         <span class=""style="width: 200px;"></span>
                        <div class="">
                            <div class="fs-5"style="width: 200px;text-align: center;"><b></b></div>
                            <div>
                            </div>
                                
                            <div class="fs-6 text-end fw-bold">
                                <?php 
                                //$count=0;
                                //$select="select id from user";
                                //$qq=mysqli_query($db,$select) or die(mysqli_error());
                              //while($row=mysqli_fetch_array($qq)){
                                //$count++;
                                
                            //}
                            //echo "$count";

                              
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
      <hr style="border-top:1px dotted #ccc;margin-top: 400px;" />
</body>