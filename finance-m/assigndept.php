<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
 <title>finance page</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" /></title>
   
  <div class="header">
    <br>
    <a href="ind.php">Dashboard</a>&nbsp;&nbsp;&nbsp;&nbsp;
    <a href="payroll.php">Payroll</a> &nbsp;&nbsp;&nbsp;&nbsp;
   
    <a href="assigndept.php">Assign Department</a>

    <div class="dropdown">
  <button class="dropbtn">History</button>
 <div class="dropdown-content">
  <?php
  include('../database/connection.php');
  $s="1111-12-12";
  $selec="select date from payroll_history order by date desc";
  $quer=mysqli_query($db,$selec);
  while($rss=mysqli_fetch_array($quer))
  {
      $se=strtotime($s);
  $ms=date('F',$se);
  $ys=date('Y',$se);

      $accepted=strtotime($rss['date']);
  $ma=date('F',$accepted);
  $ya=date('Y',$accepted);

  if(($ms!=$ma)||($ys!=$ya)){
    $da=$rss['date'];
      $de=strtotime($da);
  $month=date('F',$de);
  $year=date('Y',$de);


  ?>
<a href="payroll_history.php? & dat=<?php echo $rss['date'];?>"><?php echo $month.'/'.$year;
  ?></a>
<?php } $s=$da;
}
?>
</div>
</div>


 <div class="dropdown">
  <a href="#" id="h" style="padding-left: 350px;"><button class="dropbtn"><?php echo"Wellcome",","," ",$_SESSION['username']?></button></a>
 <div class="dropdown-content" style="margin-left:400px;">
   <a href="profile.php" >Change Password</a>
    <a href="../index.php" >logout</a>
     </div>
   </div>
        
  </div>


  <hr style="border-top:1px dotted #ccc;margin-top: 3px; font-weight: bold;" />
  <meta charset="utf-8">
  <link rel="stylesheet" href="css/bootstrap.min.css">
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
        font-size: 20px;
  
        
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
.dropdown-content a:hover {background-color: #E5E8E8;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {
  display: block;
}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {
  background-color: #E5E8E8;
}
.dropbtn {
  margin-left: 70px;
  background-color:#E5E8E8;
  color: black;
  font-size: 18px;
  border: none;
  cursor: pointer;
 
  text-align: center;
  text-decoration: none;
}
    </style>
  <link rel="stylesheet" type="text/css" href="../admin/css/bootstrap.css"/>
    <table border="1" width="100%" class="table table-bordered">
      <thead class="alert-success">
        <tr class="static">
          <th>id</th>
          <th width="10%">username</th>
          <th>usertype</th>
          <th>Department</th>
          <th>Action</th>     

        </tr>
      </thead>
<?php
$x=0;
//include('ind.php');
include('../database/connection.php');
$utype='accountant';
$selectt="select* from user where usertype='$utype' ";
$my=mysqli_query($db,$selectt);
while($row=mysqli_fetch_array($my)){
  $id=$row['id'];
  $x++;
$select="select*from user where id='$id' ";
$result = mysqli_query($db, $select) or die(mysqli_error($db));
while($fetch = mysqli_fetch_array($result)){
$ii=$fetch['id'];
$username=$fetch['username'];
$usertype=$fetch['usertype'];
$deprtment="select * from acc_dept where id='$ii' ";
$sel=mysqli_query($db,$deprtment);
$ffetch=mysqli_fetch_array($sel);
if (mysqli_num_rows($sel)>0) {
  $dept=$ffetch['department'];
}
else{
  $dept="";
}
?>
<?php
echo '<tr>';
              echo'<td>'.$x.'</td>';
          echo'<td>'.$fetch['username'].'</td>';
          echo'<td>'.$fetch['usertype'].'</td>';
           echo'<td>'.$dept.'</td>';     
           ?>
   <td> <a href="asss.php?id=<?php echo $fetch['id'];?>"><button type="button" class="btn btn-primary"style="color:white;"><b>Assign department</b></button></a> </td>
<?php
        
}}
?> 
<br>
 <h3 style="text-align:center;margin-top:-34px;font-family: cursive;"><span style="color:red;">*</span>Assign Department To Accountant<span style="color:red;">*</span></h3>                         
</table><br>

  
    </div>
  </div>
  </div>
<script src="../admin/js/jquery-3.2.1.min.js"></script>
<script src="../admin/js/bootstrap.js"></script>
