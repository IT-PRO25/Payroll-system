<!DOCTYPE html>
<html>
<head>
 <title>Penality system</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" /></title>
   <link rel="stylesheet" type="text/css" href="../../admin/css/bootstrap.css"/>
   <script type="text/javascript">
    /*
      function perventBack(){window.history.forward()};
      setTimeout("perventBack()",0);
      window.onunload=function(){null;}
      */

  </script> 
   <div class="header">
    <br>
      <div class="dropdown">
    <a href="../accountant.php">Dashbord</a>
</div>
           <div class="dropdown">
    <a href="../Payroll.php">Payroll</a>
</div>
 <div class="dropdown">
 <button class="dropbtn">Percent Penality</button>
 <div class="dropdown-content">
    <a href="../percentpenality/percentpenality.php">Add Percent(%) Penality</a>
     <a href="../percentpenality/penamonthpercent.php">Penality History</a>
     </div>
     </div>
  <div class="dropdown">
 <button class="dropbtn">Other Penality</button>
 <div class="dropdown-content">
    <a href="penamonth.php">Add Other Penality</a>
     <a href="otherpenality.php">Other PenalityHistory</a>
     </div>
     </div>
   <div class="dropdown">
  <a href="#" id="h" style="padding-left: 450px;"><button class="dropbtn"><?php echo"Welcome",","," ",$_SESSION['username']?></button></a>
 <div class="dropdown-content" style="margin-left:450px;">
   <a href="../profile.php" >Change Password</a>
    <a href="../../index.php" >logout</a>
     </div>
   </div> 
  </div>
  <meta charset="utf-8">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <style type="text/css">
     .header a #h{
        padding-left: 30px;
        font-size: 40px;
    }
      .header{
        background-color:#E5E8E8;
        height: 60px;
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
     body{
       background-color:white ;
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
  background-color: #E5E8E8
}
.dropbtn {
  margin-left: 20px;
  background-color:#E5E8E8;
  color: black;
  font-size: 18px;
  border: none;
  cursor: pointer;

  text-align: center;
  text-decoration: none;
}


  </style>