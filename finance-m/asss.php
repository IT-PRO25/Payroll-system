<?php session_start(); ?>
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
<?php
  include('../database/connection.php');
$idd=$_GET['id'];
$sel="select*from user where id='$idd'";
$res=mysqli_query($db,$sel);
$row=mysqli_fetch_array($res);
$username=$row['username'];
$usertype=$row['usertype'];
$id=$row['id'];
?>

   <form role="form" method="post">
   
<div style="margin-left:430px; center;font-size: 30px;font-family: cursive;">Assign department</div>
 
 <div style="margin-left:200px;margin-top: 40px; float: left;">
  <label><b>ID:</b></label>&emsp;&emsp;&emsp;&emsp;
    <input type="text" name="id" value="<?php echo $id; ?>"readonly style="width: 153px;"/><br><br>     
        <label><b>username</b>:</label>&emsp;
       <input type="text"   name="username" value="<?php echo $username; ?>" readonly style="width: 153px;"><br><br>
     </div>
      <div style="margin-right:600px;margin-top: 40px; float: right;">
        <label><b>usertype:</b></label>&emsp;&nbsp;
    <input type="text" name="usertype" value="<?php echo $usertype; ?>" readonly style="width: 153px;"/><br>  <br>   
  
        <label><b>department:</b></label>
              <select name="department"class="form-control" required style="width: 153px;">
             <option value=""Hidden>Select- Department</option>
             <option value="Technic">Technic</option>
             <option value="paint">Paint</option>
             <option value="administration">Administration</option>
              <option value="sales">Sales</option>
             <option value="production">production</option>
             <option value="Genda">Genda</option>
              <option value="Guard & Janitor">Guard & Janitor</option>
               <option value="ICT">ICT</option>
                <option value="Finance">Finance</option>
                 <option value="auditor">Auditor</option>
                  <option value="other">other</option>

  
   </select>
            
            </div> 
           
            &emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;<button name="save" class="btn btn-primary" style="border-radius: 30%;font-size: 20px;margin-top: 50px;margin-left: -160px;">Assign</button>

            <a href="assigndept.php" style="text-decoration: none;margin-left: 110px;font-size: 22px;margin-top: 50px;">Back</a>
            
      </form>

<?php

  if(isset($_POST['save'])){

$ii=$_POST['id'];
$username=$_POST['username'];
$usertype=$_POST['usertype'];
$dep=$_POST['department'];
$sel="select*from acc_dept where id='$ii'";
$res=mysqli_query($db,$sel);
if (mysqli_num_rows($res)>0) {
 $update = 'UPDATE acc_dept set department ="'.$dep.'" WHERE id ="'.$ii.'"';
 $upp=mysqli_query($db,$update);
if($upp){
 echo"<script>alert('Updated Successfully');
window.location='assigndept.php';
 </script>";

}
}
else{

$insert="insert into acc_dept(id,username,usertype,department)values('$ii','$username','$usertype','$dep')";
$result=mysqli_query($db,$insert);
if($result){
  echo"<script>alert('assigned Successfully');
window.location='assigndept.php';
 </script>";
}}
  }
  ?>


