  <?php
include('header.php');
?>
  <link rel="stylesheet" type="text/css" href="../css/bootstrap.css"/>
     <form method="Post" action='searchfile.php'outocomplete="off">
        <div style="padding-left:360px;float:right;margin-top:62px;margin-right:-100px;">
        <input type="text" placeholder="Search data" name="search"style="border:1px solid black ;">
        <button name="submit"style="font-weight: bold;border-radius: 50px;background: orange;font-size: 16px;"><b>search</b></button>
</div>
      </form>

   <h3 style="font-family: cursive;padding-left: 280px;font-size: 23px;"><span style="color:red;">*</span>Employee And Gurantee File<span style="color:red;">*</span></h3>
      <button type="button" class="btn btn-danger pull-left" data-target="#modal_confirm" data-toggle="modal"><span class="glyphicon glyphicon-trash"></span> Delete All</button>
    
  <table class="table table-bordered">
      <thead class="alert-success">
        <tr class="static">
          <th>#</th>
          <th>Employee ID</th>
          <th>fullname</th>
          <th>department</th>
          <th>position</th>
          <th>Employee file</th>
           <th>Employee photo</th>
          <th>Gurantie File</th>
        </tr>
      </thead>
<?php
// connect to the databa
include('../../database/connection.php');
    // fetch file to download from database
 
    $cc=1;
    $count=0;
     $sql = "select * from employee";
    $result = mysqli_query($db, $sql);
    while($file2 = mysqli_fetch_array($result)){
$idd=$file2['id'];
  $sql1 = "select * from empfile where id='$idd'";
    $result1 = mysqli_query($db, $sql1);
    if (mysqli_num_rows($result1)>0) {
      continue;
    }
    else{
    $g1="";
    $f1="";
    $photo="";
       $count++;
    //$id=$file1['id'];   
echo'<tbody>';
 echo'<tr>';
      echo'<td>'.$cc.'</td>';
       echo '<td> <a  type="button"  href="../employeedetail.php?action=downloads & id='.$file2['id'] . '"style="color:#6495ED;">'.$file2['id'].'</a> </td>';
       echo'<td>'.$file2['fullname'].'</td>';
         echo'<td>'.$file2['department'].'</td>';
           echo'<td>'.$file2['position'].'</td>';
            echo'<td style="text-align: center;"><a href="uploads/'.$f1.'"style="text-decoration: none;">'.$f1.'</a></td>';
             echo'<td style="text-align: center;"><a href="uploads/'.$photo.'"style="text-decoration: none;">'.$photo.'</a></td>';
     echo'<td style="text-align: center;"><a href="guarntie/'.$g1.'"style="text-decoration: none;">'.$g1.'</a></td>';
      
    echo'</tr>';

echo'</tbody>';
    }
    $cc++;
    }


?>
<div style="border:1px solid black;border-radius:50%;height: 50px;width: 50px;margin: auto;margin-top: -40px;margin-left: 200px;">
  <div style="margin-top: 12px;text-align: center;font-weight: bold;">
<?php
 echo $count;
?>
</div>
</div> 
</table>  
<!--delete all confirmation div class-->
    <div class="modal fade" id="modal_confirm" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
        </div>
        <div class="modal-body">
          <center><h4>Are you sure you want to delete all data?</h4></center>
        </div>
        <div class="modal-footer">
           <a type="button" class="btn btn-success" href="deleteallempfile.php">Yes</a>
          <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
         
        </div>
      </div>
    </div>
  </div>
<!--End of Delete confirmation-->
<script src="../js/jquery-3.2.1.min.js"></script>
<script src="../js/bootstrap.js"></script>




