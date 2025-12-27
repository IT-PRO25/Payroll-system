<?php
session_start();
 include('../database/connection.php');
?>
  <!DOCTYPE html>
<html>
<head>
 <title>Hr system</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" /></title>
    <link rel="stylesheet" type="text/css" href="../admin/css/bootstrap.css"/>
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
    <a href="penalityy.php">Dashboard</a>
</div>
<div class="dropdown">
    <a href="Employee.php">Employee</a>
</div>
 <div class="dropdown">
 <button class="dropbtn" style="background-color:#E5E8E8 ;">Deduction</button>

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
  <meta charset="utf-8">

  <style type="text/css">
     .header a #h{
        padding-left: 30px;
        font-size: 40px;
    }
      .header{
        background-color:#E5E8E8 ;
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

} .static{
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
<div style="float:right; margin-top:42px;margin-right: 28px;">
<form method="post"Action="viewpenalityhistorysearch.php">                                     
 
  <input type="text" name="Search" placeholder="Search Data" style="border:2px solid black">
<button name="search"style="border-radius: 50px;"><b>Search</b></button>
   </form></div>
<h3 style="font-size: 18px; color: black; text-align:center;font-family: gergorian;font-size: 28px;">Penality History </h3>
<div style="padding-left: 50px;">
<div class="col"style="width: 250px;float: left;">
      
        </div>

      </div>
<table class="table table-bordered">
     <thead class="alert-success">
            <tr class="static">
              
              <th>personnel id</th>
              <th>Fullname</th>
              <th>Department</th>
             <th>Penality Amount</th>
             <th>Penality Reason</th>
             <th>Date</th>
            
              
   
            </tr> 
          </thead>
<?php
if (isset($_POST['search'])) {
  $search=$_POST['Search'];
   $query = $db->query("SELECT * FROM penality_history WHERE (id LIKE '%$search%') || (fullname LIKE '%$search%')||(department LIKE '%$search%')");
          if (mysqli_num_rows($query)>0) {
    while($row=$query->fetch_array()){
          echo'<tr>';
            
            echo'<td>'.$row['id'].'</td>';
              echo'<td>'.$row['fullname'].'</td>';
                echo'<td>'.$row['department'].'</td>';
                  //echo'<td>'.$row['basic_salary'].'</td>'; 
                   echo'<td>'.$row['amount'].'</td>';
                echo'<td>'.$row['reason'].'</td>';
                  echo'<td>'.$row['date'].'</td>'; 
                  ?>

               
                   
                 <?php  
          echo'</tr>';

}}
       else{
  echo "data not found!";
}
}
  ?>

</table>
 


          </div></div>

  </body>
</html>
    <script src="../admin/js/jquery-3.2.1.min.js"></script>
<script src="../admin/js/bootstrap.js"></script>