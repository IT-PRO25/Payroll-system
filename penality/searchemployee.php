<?php
session_start();
 include('../database/connection.php');
?>
  <!DOCTYPE html>
<html>
<head>
 <title>Penality system</title>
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
 <button class="dropbtn">Deduction</button>

 <div class="dropdown-content">
    <a href="otherpenality.php">Add Deduction</a>
     <a href="penamonth.php">Deduction Permonth</a>
      <a href="viewpenality_his.php">Deduction History</a>
     </div>
     </div>
    <div class="dropdown">
  <a href="#" id="h" style="padding-left: 700px;"><button class="dropbtn"><?php echo"Welcome",","," ",$_SESSION['username']?></button></a>
 <div class="dropdown-content" style="margin-left:700px;">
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
        background-color:#E5E8E8;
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
        font-size: 16px;
  
        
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
  font-weight: bold;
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
    font-weight: bold;
}

/* Change color of dropdown links on hover */
.dropdown-content a:hover {background-color: #70B27A;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {
  display: block;
}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {
  background-color: #3e8e41;
}
.dropbtn {
  margin-left: 20px;
  background-color:white;
  color: black;
  font-size: 15px;
  border: none;
  cursor: pointer;
  font-weight: bold;
  text-align: center;
  text-decoration: none;
}

  </style>
</head>
<body>
<div style="float:right; margin-top:33px;">
<form method="post"Action="searchemployee.php">                                     
 
  <input type="text" name="search" placeholder="Search Data" style="border:2px solid black">
<button name="submit"style="border-radius: 50px;"><b>Search</b></button>
   </form></div>
<h3 style="font-size: 20px; color: black; text-align:center;font-family: cursive;">Employee</h3>

<div style="padding-left: 50px;">
<div class="col"style="width: 250px;float: left;">
      
        </div>

      </div>

<table class="table table-bordered">
     <thead class="alert-success">
       
            <tr class="static">
              
              <th style="text-align: center;">personnel id</th>
              <th style="text-align: center;">Fullname</th>
              <th style="text-align: center;">Department</th>
             <th style="text-align: center;">Gross Salary</th>
              <th style="text-align: center;">Action</th>
   
            </tr> 
          </thead>
<?php
include('../database/connection.php');
if(isset($_POST['submit'])){

  $search=$_POST['search'];
$select="select *from employee  where id='$search'|| fullname='$search'||department='$search'";
$query=mysqli_query($db,$select);
if (mysqli_num_rows($query)>0){
    while($row=$query->fetch_array()){
  $ids=$row['id'];
  $selects="select salary from advanced_salary where id='".$ids."'";
   //$selects="select * from advanced_salary where id='".$ids."'";//option 2
 $result1 = mysqli_query($db, $selects);
 $fetch=mysqli_fetch_array($result1);
    if (mysqli_num_rows($result1)>0) {
 $salary=$fetch['salary'];
}else{
  $salary=0;
}
          echo'<tr>';
            
            echo'<td>'.$row['id'].'</td>';
              echo'<td>'.$row['fullname'].'</td>';
                echo'<td>'.$row['department'].'</td>';
                  echo'<td>'.$salary.'</td>'; 
                  ?>


               <td> <a href="addsalary.php?id=<?php echo $row['id'];?>"><button type="button" class="btn btn-primary"style="color:white;"><b>Add Salary</b></button></a> &nbsp;&nbsp; &nbsp;
                <a href="editsalary.php?id=<?php echo $row['id'];?>"><button type="button" class="btn btn-primary"style="color:white;"><b>Edit</b></button></a></td>
                   
                 <?php  
          echo'</tr>';

}
  } 
}    else{
  echo "data not found!";
}
  ?>

</table><br><br>
 


          </div></div>

  </body>
</html>
    <script src="../admin/js/jquery-3.2.1.min.js"></script>
<script src="../admin/js/bootstrap.js"></script>