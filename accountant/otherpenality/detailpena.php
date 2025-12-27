<?php
session_start();
include('../../database/connection.php');
include('header.php');
?>
  <body>
    <br>
    <h4 style="text-align:center;">Detail Other Employee Penality</h4>
    <table class="table table-bordered">
      <thead class="alert-success">
        <tr class="static">
    <th style="text-align: center;">id</th>
    <th style="text-align: center;">fullname</th>
    <th style="text-align: center;">Department</th>
    <th style="text-align: center;">Basic salary</th>
    <th style="text-align: center;">Amount</th>
    <th style="text-align: center;">Date</th>
  </tr>
</thead>
    <?php
    include('../../database/connection.php');
    $id=$_GET['id'];
$query = "select * from penality_history 
            
              WHERE
              id ='$id'";
             $result = mysqli_query($db, $query) or die(mysqli_error($db));
              while($row = mysqli_fetch_array($result))
              {   
                
    echo'<tr>';
      echo '<td>'.$row['id'].'</td>';
       echo '<td>'.$row['fullname'].'</td>';
        echo '<td>'.$row['department'].'</td>';
         echo '<td>'.$row['basic_salary'].'</td>';
          echo '<td>'.$row['amount'].'</td>';
              echo '<td>'.$row['date'].'</td>';
      
    echo'</tr>';
   }
              
              $id = $_GET['id']; ?>
</tbody>
</table>
</body>
</html>