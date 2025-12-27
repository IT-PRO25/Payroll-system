<?php
//session_start() :-this is not required becoase the session is already actine with in header on belowe include 
include('../database/connection.php');
include('header.php');
//include('edits.php');
/*this is opitional inorder to get id 
$query = 'SELECT * FROM employee
              WHERE
              id ='.$_GET['id'];*/
              $id =$_GET['id'];
            $select2="select*from employee where id='$id'";
             $result = mysqli_query($db, $select2) or die(mysqli_error($db));
              while($fetch = mysqli_fetch_array($result))
              {   
                $zz= $fetch['id'];
                $fullname= $fetch['fullname'];
                $department=$fetch['department'];
                 $position= $fetch['position'];
}

              {  
                $select="select*from empfile where id='$id'";
                $result = mysqli_query($db, $select) or die(mysqli_error($db));
                $row = mysqli_fetch_array($result);
              if(mysqli_num_rows($result)>0) {
                $zz= $row['id'];
                $gu=$row['gu'];
                $emp= $row['emp'];
              }else{
                $gu="";
                $emp="";
              }
            }
             //$select="select*from gat where id='$id'";
?>
  <br><hr>
  <br>
  <table class="table table-bordered">
      <thead class="alert-success">
    <th>id</th>
    <th>fullname</th>
    <th>Department</th>
    <th>position</th>
    <th>Emp_file</th>
    <th>Guar_file</th>
</thead>
<tbody>
   <?php  ?>
    <tr>
      <td style=""><?php echo $zz; ?></td>
       <td ><?php echo $fullname; ?></td>
         <td ><?php echo $department; ?></td>
           <td ><?php echo $position; ?></td>
            <td style="text-align: center;"><a href="../file/uploads/<?php echo $emp ; ?>"style="text-decoration: none;"><?php echo $emp; ?></a></td>
     <td style="text-align: center;"><a href="../file/guarntie/<?php echo $gu; ?>"style="text-decoration: none;"><?php echo $gu; ?></a></td>
      
    </tr>
  <?php  
              
              $id = $_GET['id']; ?>
</tbody>
</table>
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css"/>