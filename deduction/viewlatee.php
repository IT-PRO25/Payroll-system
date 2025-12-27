<?php
session_start();
 include('../database/connection.php');
?>
  <!DOCTYPE html>
<html>
<head>
 <title>Late History</title>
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
    <a href="penality.php">Dashboard</a>
    <a href="viewlate.php">Late Time</a> 
 <a href="viewlatee.php">late History</a>

  

  <div class="dropdown">
  <a href="#" id="h" ><button class="dropbtn"><?php echo"Welcome",","," ",$_SESSION['username']?></button></a>
 <div class="dropdown-content" style="margin-left:700px;">
   <a href="profile.php" >Change Password</a>
    <a href="../index.php" >logout</a>
     </div>
   </div>  
        
  </div>
  <meta charset="utf-8">
  <link rel="stylesheet" href="css/bootstrap.min.css">

      <style type="text/css">
     .header a #h{
        padding-left: 30px;
        
    }
     .header{
        background-color:#F2F3F4;
        height: 70px;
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
.static{
  top:0;
   position: sticky;
   background:#ABEBC6;
   color: black;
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
  font-size: 18px;
  border: none;
  cursor: pointer;
 
  text-align: center;
  text-decoration: none;
}

.dropdown-content a:hover {
  background-color:#F2F3F4;
}
  </style>

</head>
<body>


<div style="float:right; margin-top: 23px;margin-right: 100px;">
<form method="post" action="searchlate.php" autocomplete="off">                                     
 
  <input type="text" name="search" placeholder="Search Data">
<button name="submit" style="font-weight: bold;border-radius: 50px;background: orange;">search</button>
   </form></div>
</div>

<hr style="border-top:1px dotted #ccc;" />
<div style=" margin-top: -30px;">
<h3 style="font-size: 20px;margin-left:500px;font-family: gergorian;font-size: 25px;"><span style="color: red;">*</span>Employee Late History<span style="color: red;">*</span></h3>
</div>
<hr style="border-top:1px dotted #ccc;" />
             <div id="wrap">
  <div class="container" style="width: 1355px; margin-top: -30px;">      

 <table class="table table-bordered">
      <thead class="alert-success">
       
            <tr class="static">
              
              <th>personnel id</th>
              <th>Fullname</th>
              <th>Department</th>
             <th>Payroll</th>
             <th>Salary</th>
             <th>Total</th>
              <th>Late_in(<span style="color:red;">M</span>) </th>
              <th>Late Balance(<span style="color:red;">BIRR</span>)</th>
              <th>Date</th>
   
            </tr> 
          </thead>
          <?php
        //if(isset($_POST['search'])){
          //$search = $_POST['Search'];
         // $query = $db->query("SELECT * FROM late_in WHERE (id LIKE '%$search%') || (fullname LIKE '%$search%')||(department LIKE '%$search%') ");       
    $query="select * from late_in";
    $result=mysqli_query($db,$query);
    if (mysqli_num_rows($result)>0) {
    while($row=$result->fetch_array()){
    $querysss="select * from employee where id='".$row['id']."'";
    $results=mysqli_query($db,$querysss);
    $emp=$results->fetch_array();
          echo'<tr>';
            echo'<td>'.$row['id'].'</td>';
              echo'<td>'.$emp['fullname'].'</td>';
                echo'<td>'.$row['department'].'</td>';
                  echo'<td>'.$row['basic_salary'].'</td>';
                  echo'<td>'.$row['salary2'].'</td>';
                  echo'<td>'.$row['Total'].'</td>';
                    echo'<td>'.$row['late_in'].'</td>';
                      echo'<td>'.$row['late_balance'].'</td>';
                        echo'<td>'.$row['date'].'</td>';
                   
          echo'</tr>';

}}
       else{
  echo "data not found!";
}
 

  ?>

    </table><br><br>
    <?php 
 ?>



          </div></div>
</body>
<script src="../admin/js/jquery-3.2.1.min.js"></script>
<script src="../admin/js/bootstrap.js"></script>
</html>
