<?php
  session_start();
include("../database/connection.php");
include('../ind.php');
  ?>
  <body>
    <?php
    $id=$_GET['id'];
$query = "select * from penality_history 
            
              WHERE
              id ='$id'";
             $result = mysqli_query($db, $query) or die(mysqli_error($db));
              while($row = mysqli_fetch_array($result))
              {   
                $zz= $row['id'];
                $fullname= $row['fullname'];
                //$gender=$row['gender'];
                //$bd=$row['birthdate'];
                $department=$row['department'];
                //$position= $row['position'];
                $date=$row['date'];
                $amount= $row['amount'];
                $bs=$row['basic_salary'];
              
             

?>
 

<table class="table table-bordered">
      <thead class="alert-success">
    <th style="text-align: center;">id</th>
    <th style="text-align: center;">fullname</th>
    <th style="text-align: center;">Department</th>
    <th style="text-align: center;">Gross salary</th>
    <th style="text-align: center;">Amount</th>
    <th style="text-align: center;">Date</th>
</thead>
<tbody>
   <?php  ?>
    <tr>
      <td style="text-align: center;"><?php echo $zz; ?></td>
       <td style="text-align: center;"><?php echo $fullname; ?></td>
         <td style="text-align: center;"><?php echo $department; ?></td>
           <td style="text-align: center;"><?php echo $bs; ?></td>
           <td style="text-align: center;"><?php echo $amount; ?></td>
           <td style="text-align: center;"><?php echo $date; ?></td>
      
    </tr>
  <?php  }
              
              $id = $_GET['id']; ?>
</tbody>
</table>
</body>
</html>