  <?php
include('header.php');
?>

  <link rel="stylesheet" type="text/css" href="../css/bootstrap.css"/>
     <form method="Post" action='searchfile.php'outocomplete="off">
        <div style="padding-left:360px;float:right;margin-top:62px;margin-right:-100px;">
        <input type="text" placeholder="Search data" name="search"style="border:1px solid black ;" required>
        <button name="submit"style="font-weight: bold;border-radius: 50px;background: orange;font-size: 16px;"><b>search</b></button>
</div>
      </form>

   <h3 style="font-family: cursive;padding-left: 280px;font-size: 23px;"><span style="color:red;">*</span>Employee And Gurantee File<span style="color:red;">*</span></h3>
      <button type="button" class="btn btn-danger pull-left" data-target="#modal_confirm" data-toggle="modal"><span class="glyphicon glyphicon-trash"></span> Delete All</button>
    
  <table class="table table-bordered">
      <thead class="alert-success">
        <tr class="static">
          <th>#</th>
          <th style="text-align: center;">Employee ID</th>
          <th>fullname</th>
          <th>department</th>
          <th>position</th>
          <th>Employee file</th>
           <th>Gurantie File</th>
          <th style="text-align: center;">Employee photo</th>
        </tr>
      </thead>

<?php
// connect to the databa
include('../../database/connection.php');
    // fetch file to download from database
 $cc=1;
 $count=0;
    $sql = "select * from empfile ORDER BY id ASC";
    $result = mysqli_query($db, $sql);
     
   while($file1 = mysqli_fetch_array($result))
   {
    $id=$file1['id'];
     $f1=$file1['emp'];
      $g1=$file1['gu'];
      $photo=$file1['photo'];
      $count++;
     

    $sql1 = "select * from employee where id='$id'";
    $result1 = mysqli_query($db, $sql1);
    $file= mysqli_fetch_array($result1);
    //if($file1['emp'] && $file1['gu']>0){
    if (mysqli_num_rows($result1)>0) {    
echo'<tbody>';
 echo'<tr>';
    echo'<td>'.$cc.'</td>';
      echo'<td>'.$file1['id'].'</td>';
       echo'<td>'.$file['fullname'].'</td>';
         echo'<td>'.$file['department'].'</td>';
           echo'<td>'.$file['position'].'</td>';
            echo'<td style="text-align: center;"><a href="uploads/'.$f1.'"style="text-decoration: none;">'.$f1.'</a></td>';
    echo'<td><a  type ="button" href="detail.php? action=edit & id='.$id.'"style="text-decoration: none;">See More </a></td>';



?>
            <td><img src="<?php echo 'uploads/'.$photo.'';?>" style="margin-left:0px;height: 45px; width:100px;border-radius: 70%;
    border:0px solid black;  padding: 0px 12px;"/></td>
   <?php
     //echo'<td style="text-align: center;"><a href="guarntie/'.$g1.'"style="text-decoration: none;">'.$g1.'</a></td>';
       
      
    echo'</tr>';

echo'</tbody>';
}
$cc++;
}?>
 <div style="border:1px solid black;border-radius:50%;height: 50px;width: 50px;margin: auto;margin-top: -40px;margin-left: 200px;">
  <div style="margin-top: 15px;text-align: center;font-weight: bold;">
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




