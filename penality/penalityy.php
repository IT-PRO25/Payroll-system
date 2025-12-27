<?php
session_start();
 include('../database/connection.php');
?>

  <!DOCTYPE html>
<html>
<head>
 <title>Auditor system</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" /></title>
   <script type="text/javascript">
    window.history.forward();
  </script> 
  <div class="header">
    <br>
     <div class="dropdown">
    <a href="penalityy.php">Dashboard</a>
</div>
<div class="dropdown">
    <a href="Employee.php">Employee</a>
</div>
 <div class="dropdown">
 <button class="dropbtn" style="background-color: #E5E8E8;">Deduction</button>

 <div class="dropdown-content">
    <a href="otherpenality.php">Add Deduction</a>
     <a href="penamonth.php">Deduction Permonth</a>
      <a href="viewpenality_his.php">Deduction History</a>
     </div>
     </div>
    <div class="dropdown">
  <a href="#" id="h" style="padding-left: 650px;"><button class="dropbtn" style="background-color:#E5E8E8 ;"><?php echo"Welcome",","," ",$_SESSION['username']?></button></a>
 <div class="dropdown-content" style="margin-left:650px;">
   <a href="profile.php" >Change Password</a>
    <a href="../index.php" >logout</a>
     </div>
   </div>
        
  </div>
  <hr>
  <meta charset="utf-8">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <style type="text/css">
  
  
      .header{
        background-color:#E5E8E8;
        height: 60px;
        width: 100%;
         margin-top: 2px;
      margin-left: -10px;
      padding-right: 20px;
      }
      .header a{
        color:black;
        text-decoration: none;
        margin-left: 40px;
        font-size: 20px;
  
        
      }
     body{
       background-color:#F2F3F4 ;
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
 .static{
  top:0;
   position: sticky;
   background:#ABEBC6;
   color: black;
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
.dropdown-content a:hover {background-color: #E5E8E8;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {
  display: block;
}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {
  background-color: #E5E8E8;
}
.dropbtn {
  margin-left: 20px;
  background-color:white;
  color: black;
  font-size: 18px;
  border: none;
  cursor: pointer;
 
  text-align: center;
  text-decoration: none;
}
  </style>
</head>

<body>
  <img src="../image/late.jpg" style="width:100%;height: 580px;">
  <div style="margin-top: -550px;">
  <img src="../image/penality.jpg" style="width:30%;margin-left: 50px;height: 119px;"> 
  </div>    
</body>
</html>
                     