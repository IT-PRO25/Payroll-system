<?php
session_start();
include("../database/connection.php");
if(isset($_SESSION['username'])){
   $user=$_SESSION['username'];
}
 ?>
<!DOCTYPE html>
<html>
<head>
  <script type="text/javascript">
   /*
      function perventBack(){window.history.forward()};
      setTimeout("perventBack()",0);
      window.onunload=function(){null;}
      */
  </script> 
 <title>Hr system</title>
   <link rel="icon" type="images/x-icon" href="../image/logo.jfif" />
  <div class="header" style="background-color: #E5E8E8;">
    <br>
    <a href="home.php" style="font-size: 20px;">Dashboard</a>&nbsp;&nbsp;&nbsp;&nbsp;
    <a href="user.php" style="font-size: 20px;text-align: center;">User</a>
 <div class="dropdown">
  <button class="dropbtn" style="margin-left: 800px;"><?php echo"Welcome",","," ",$_SESSION['username']?></button>
 <div class="dropdown-content" style="margin-left:800px;">

  <a href="profile.php">Change Password</a>
  <a href="../index.php">logout</a>
</div>
</div>
  </div>
   <meta charset="utf-8">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <style type="text/css">
   #h{
        padding-left: 30px;
        font-size: 16px;
    }
      .header{
        height: 80px;
        width: 100%;
         margin-top: -10px;
      margin-left: -10px;
      padding-right: 20px;
      }
      .header a{
        color:black;
        text-decoration: none;
        margin-left: 40px;
      }
     body{
        
     }
  
        #login{
       margin-left: 250px;
      }
      .left{
        width: 45%;
        float: left;
      }
      .right{

        float: left;

      }
      #up{
        margin-top: 250px;
        margin-left: 40px;
      }
  select{
    width:40%;
  }
 thead{
  width: 15%;
 }
  
     .header a #h{
        padding-left: 30px;
        font-size: 40px;
    }
      .header{
        background-color:white;
        height: 65px;
        width: 100%;
         margin-top: -10px;
      margin-left: -10px;
      padding-right: 20px;
      }
      .header a{
        color:black;
        text-decoration: none;
        margin-left: 40px;
        font-size: 16px;
  
        
      }
     body{
        background-color:#F2F3F4 ;
     }
     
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
}
.dropbtn {
  
    margin-left: 20px;
  color:black;
  font-size: 18px;
  border: none;
  cursor: pointer;
 
  text-align: center;
  text-decoration: none;

    border: none;
    background: none;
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
.dropdown-content a:hover {background-color:#E5E8E8;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {
  display: block;
}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {
  background-color: #E5E8E8;;
}
  </style>
</head>
<body>

</body>
</html>
