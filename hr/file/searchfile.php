  <?php
  include('../../database/connection.php');
include('header.php');?>
  <link rel="stylesheet" type="text/css" href="../css/bootstrap.css"/>
       <form method="Post" action='searchfile.php'outocomplete="off">
     <div style="padding-left:360px;float:right;margin-top:62px;margin-right:-100px;">
        <input type="text" placeholder="Search data" name="search"style="border:1px solid black ;">
        <button name="submit"style="font-weight: bold;border-radius: 50px;background: orange;font-size: 16px;"><b>search</b></button>
</div>
      </form>
   <h3 style="font-family: gergorian;padding-left: 400px;font-size: 23px;">Employee And Gurantie File</h3>
      <button type="button" class="btn btn-danger pull-left" data-target="#modal_confirm" data-toggle="modal"><span class="glyphicon glyphicon-trash"></span> Delete All</button>
  <table class="table table-bordered">
      <thead class="alert-success">
        <tr class="static">
          <th>#</th>
          <th>Emp ID</th>
          <th>fullname</th>
          <th>department</th>
          <th>position</th>
          <th>Empfile</th>
          <th>gurantie</th>
        </tr>
      </thead>
<?php
if(isset($_POST['search'])){
$search=$_POST['search'];
$cc=1;
// connect to the databa
  $query = $db->query("SELECT * FROM employee WHERE (id LIKE'%$search%') || (fullname LIKE '%$search%') || (gender LIKE '%$search%') || (department LIKE '%$search%')ORDER BY id asc");
   while($file = mysqli_fetch_array($query))
   {
    $id=$file['id'];
    $sql1 = "select * from empfile where id='$id' ";
    $result1 = mysqli_query($db, $sql1);
    $file1= mysqli_fetch_array($result1);
    //if($file1['emp'] && $file1['gu']>0){
    if (mysqli_num_rows($result1)>0) {    
      $f1=$file1['emp'];
      $g1=$file1['gu'];
    }
    else{
      $f1="";
      $g1="";
    }
     
echo'<tbody>';
 echo'<tr>';
       echo'<td>'.$cc.'</td>';
      echo'<td>'.$file['id'].'</td>';
       echo'<td>'.$file['fullname'].'</td>';
         echo'<td>'.$file['department'].'</td>';
           echo'<td>'.$file['position'].'</td>';
            echo'<td style="text-align: center;"><a href="uploads/'.$f1.'"style="text-decoration: none;">'.$f1.'</a></td>';
     echo'<td style="text-align: center;"><a href="guarntie/'.$g1.'"style="text-decoration: none;">'.$g1.'</a></td>';
      
    echo'</tr>';

echo'</tbody>';
$cc++;
}}
?>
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
<script src="../hr/js/jquery-3.2.1.min.js"></script>
<script src="../hr/js/bootstrap.js"></script>




