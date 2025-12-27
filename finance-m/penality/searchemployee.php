<?php
session_start();
?>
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
    <a href="../ind.php">Dashboard</a>&nbsp;&nbsp;&nbsp;&nbsp;
    <a href="../payroll.php">View Payroll</a> 
    <a href="../assigndept.php">Assign Department</a>
     <a href="#">Penality</a>
     <select style="width:20px;"name="forma" onchange="location = this.value;">
    <option value="" hidden>select</option>
  <option value="percentpenality.php">Add Percent(%) Penality</option>
  <option value="penamonthpercent.php">PenalityHistory</option>
    <option value="addotherpenality.php">Add Other Penality</option>
  <option value="penamonthother.php">Other PenalityHistory</option>
 </select> 
    <a href="" id="h" style="padding-left: 570px;"><?php echo"Hello",","," ",$_SESSION['username']?></a> 
  <select style="float: right;width:20px;"name="forma" onchange="location = this.value;">
<option value="" hidden>select</option>
 <option value="#">profile</option>
  <option value="../index.php">logout</option>
 </select>
  </div>
  <meta charset="utf-8">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <style type="text/css">
     .header a #h{
        padding-left: 30px;
        font-size: 40px;
    }
      .header{
        background-color:white;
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


  </style>
</head>
<body>
<hr style="border-top:1px dotted #ccc;margin-top: 3px;" />
<div style="float:right; margin-top:10px;">
<form method="post">                                     
 
  <input type="text" name="Search" placeholder="Search Data">
<button name="search"style="padding: 1px 12px 1px 12px;"><b>Search</b></button>
   </form></div>
<h3 style="text-align:center;font-family: gergorian;">Percent penality</h3>
<hr style="border-top:1px dotted #ccc;" />
<div style="padding-left: 50px;">
<div class="col"style="width: 250px;float: left;">
      
        </div>

      </div>

<table class="table table-bordered">
     <thead class="alert-success">
       
            <tr>
              
              <th style="text-align: center;">personnel id</th>
              <th style="text-align: center;">Fullname</th>
              <th style="text-align: center;">Department</th>
             <th style="text-align: center;">Gross Salary</th>
              <th style="text-align: center;">Action</th>
   
            </tr> 
          </thead>
<?php
include('../../database/connection.php');
if (isset($_POST['search'])) {
  $search=$_POST['Search'];
   $query = $db->query("SELECT * FROM employee WHERE (id LIKE '%$search%') || (fullname LIKE '%$search%')||(department LIKE '%$search%')");
          if (mysqli_num_rows($query)>0) {
    while($row=$query->fetch_array()){
          echo'<tr>';
            
            echo'<td>'.$row['id'].'</td>';
              echo'<td>'.$row['fullname'].'</td>';
                echo'<td>'.$row['department'].'</td>';
                  echo'<td>'.$row['basic_salary'].'</td>'; 
                  ?>

               <td> <a href="addpena.php?id=<?php echo $row['id'];?>"><button type="button" class="btn btn-primary"style="color:orange;"><b>Add Deduction</b></button></a></td>
                   
                 <?php  
          echo'</tr>';

}}
       else{
  echo "data not found!";
}
}
  ?>

</table><br><br>
 


          </div></div>

  </body>
</html>
    <script src="../admin/js/jquery-3.2.1.min.js"></script>
<script src="../admin/js/bootstrap.js"></script>