<?php
session_start();
 include('../database/connection.php');
?>
  <!DOCTYPE html>
<html>
<head>
 <title>Hr system</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" /></title>
   <script type="text/javascript">

      window.history.forward()
      
  </script> 
  <div class="header">
    <br>
    <a href="penality.php">Dashboard</a>&nbsp;&nbsp;&nbsp;&nbsp;
    <a href="viewlate.php">late Time</a> 
    <a href="viewlatee.php">late History</a>
   
 <div class="dropdown">
 <a href="" style="margin-left:700px;"><?php echo"Welcome",","," ",$_SESSION['username']?></a>
 <div class="dropdown-content" style="margin-left:700px;">
   <a href="profile.php" >Change Password</a>
    <a href="../index.php" >logout</a>
     </div>
   </div>  
        
  </div>
  <meta charset="utf-8">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <style type="text/css">
     
      .header{
        background-color:#F2F3F4;
        height: 50px;
        width: 100%;
         margin-top: -10px;
      margin-left: -10px;
      padding-right: 20px;
      }
      .header a{
        color:black;
        text-decoration: none;
        margin-left: 40px;
        font-size: 20px;
  
        
      }
         .header a:hover {
        background-color:white;
        text-decoration: none;
        
      
  
        
      }
     body{
       background-color:white ;
     }
       .form
      {
        background-color: orange;
        height: 200px;
        width: 40%;
        margin-left: 200px;
        margin-top: 80px;

      }
      .table{
        width:px;
        padding: 100px;
      }

.count{
 padding-left: 40px;
 padding-top: 30px;
}
/* The container <div> - needed to position the dropdown content */
.dropdown {

  position: relative;
  display: inline-block;
  
}

/* Dropdown Content (Hidden by Default) */
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f9f9f9;
  min-width: 240px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
  text-decoration: none;

}
/* Links inside the dropdown */
.dropdown-content a {
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
  margin-left: -12px;
    
}

/* Change color of dropdown links on hover */
.dropdown-content a:hover {background-color: #F2F3F4;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {
  display: block;
}

/* Change the background color of the dropdown button when the dropdown content is shown */

.dropbtn {
  padding-left: 700px;
  color: black;
  font-size: 15px;
  border: none;
  cursor: pointer;
  font-weight: bold;
  text-align: center;
  text-decoration: none;
}

.dropdown-content a:hover {
  background-color:#F2F3F4;
}
  </style>
</head>
<body>
  <div style="margin-top: 200px;">
 <img src="../image/late.jpg" style="width:100%;height: 591px;margin-top: -200px;"> 
</div>
<div style="padding-left: 50px;">
<div class="col"style="width: 250px;float: left;margin-top: -40px;">
            <div class="card">
                <div class="card-body">
              
                </div>
            </div>
        </div>

      </div>
    
</body>
      

</html>