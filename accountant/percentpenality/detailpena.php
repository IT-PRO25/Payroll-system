 <?php
 session_start();
 include('../../database/connection.php');
 include('header.php');
 ?>
 
<body>
  <h3  style="text-align: center;">Detail Employee Percent penality</h3>
<table class="table table-bordered">
<thead class="alert-success">
        <tr class="static">
    <td >id</td>
    <td >fullname</td>
    <td >Department</td>
    <td >Basic salary</td>
    <td >Amount</td>
    <td>Date</td>
  </tr>
</thead>
<?php  
include('../../database/connection.php');
    $id=$_GET['id'];
$query = "select * from percent_history 
              WHERE
              id ='$id'";
             $result = mysqli_query($db, $query) or die(mysqli_error($db));
              while($row = mysqli_fetch_array($result))
              {          
    echo '<tr>';
      echo '<td>'.$row['id'].'</td>';
       echo '<td>'.$row['fullname'].'</td>';
        echo '<td>'.$row['department'].'</td>';
         echo '<td>'.$row['basic_salary'].'</td>';
          echo '<td>'.$row['amount'].'</td>';
              echo '<td>'.$row['date'].'</td>';

      
    echo'</tr>';
 
         }     
          ?>
</table>
</body>
</html>