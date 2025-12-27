<?php
session_start();
include('../../database/connection.php');
?>

  <!DOCTYPE html>
<html>
<head>
 <title>finance page</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" /></title>
   <script type="text/javascript">
      function perventBack(){window.history.forward()};
      setTimeout("perventBack()",0);
      window.onunload=function(){null;}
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
  <link rel="stylesheet" href="../../admin/css/bootstrap.min.css">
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
<?php 
//session_start() :-this is not required becoase the session is already actine with in header on belowe include 
include('../../database/connection.php');
//include('header.php');
//include('../ind.php');
$id=$_GET['id'];
$query = "select * from employee
              WHERE
              id ='$id'";
             $result = mysqli_query($db, $query) or die(mysqli_error($db));
              while($row = mysqli_fetch_array($result))
              {   
                $zz= $row['id'];
                $fullname= $row['fullname'];
                $department=$row['department'];
                $bs=$row['basic_salary'];
                
              }
              
              $id = $_GET['id'];
 ?>
 <?php
 include('../../database/connection.php');
 if(isset($_POST['add'])){
  $amount=$_POST['amount'];
  $reason=$_POST['reason'];
  $person=$_POST['person'];
  $penality_by=$_POST['penality'];
  $id=$_GET['id']; 
$query = "select *from employee
              WHERE
              id ='$id'";
             $result = mysqli_query($db, $query) or die(mysqli_error($db));
            $row = mysqli_fetch_array($result);
   $zz= $row['id'];
 $fullname= $row['fullname'];
 $department=$row['department'];
$bs=$row['basic_salary'];
$insert="insert into percent_history(id,fullname,department,basic_salary,amount,penality_by,person,reason)values('$zz','$fullname','$department','$bs','$amount','$penality_by','$person','$reason')";
$ins=mysqli_query($db,$insert);
$select="select*from penality_month where id='$zz'";
$sel=mysqli_query($db,$select);
if (mysqli_num_rows($sel)>0) {
$ppp=mysqli_query($db,$select);
$feachbalance=mysqli_fetch_array($ppp);
$balance=$feachbalance['amount'];
$bbb=$balance+$amount;
$update = 'UPDATE penality_month set id ="'.$zz.'",fullname ="'.$fullname.'",
         department ="'.$department.'",amount="'.$bbb.'",reason="'.$reason.'",penality_by="'.$penality_by.'",person="'.$person.'" where id="'.$zz.'"';
$upd=mysqli_query($db,$update);
 echo "<script>alert('Account Successfully Created!');
window.location='addpenality.php';
</script>";
}
else{
  $ii="insert into percent_month(id,fullname,department,basic_salary,amount,penality_by,person,reason)values('$zz','$fullname','$department','$bs','$amount','$penality_by','$person','$reason')";
$in=mysqli_query($db,$ii);
      echo "<script>alert('Account Successfully Created!');
window.location='addpenality.php';
</script>";
}

//if ($ins&& $upd) {
//echo "<script>alert('Insert successfully')</script>";
//header('location:addpenality.php');
}
//}
 ?>
              
 <!doctype html>
 <!DOCTYPE html>
 <html>
 <head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title></title>
 </head>
 <body>

  <style type="text/css">

/* Style the label to display next to the inputs */
label {
  padding: 12px 12px 12px 0;
  display: inline-block;
}

/* Style the submit button */
#update {
   margin-left: 180px;
       width: 160px;
       margin-top: 113px;
          border-radius: 10px;
    border: 1px solid #FF4B2B;
    background-color: #FF4B2B;
    color: #FFFFFF;
    font-size: 9px;
    font-weight: bold;
    padding: 10px 10px;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: transform 80ms ease-in;
}

/* Style the container */
.container {
  border-radius: 5px;
  background-color: #f2f2f2;
  padding: 20px;
}

/* Floating column for labels: 25% width */
.col-25 {
  float: left;
  padding-left: 50px;
  width: 20%;
  margin-top: 6px;
}
.col-26 {
  float: left;
  padding-left: -100px;
  width: 26%;
  margin-top: 6px;
  margin-left: 8px;
}

/* Floating column for inputs: 75% width */
.col-75 {
  float: left;
  margin-left:-80px;
  width: 35%;
  margin-top: 20px;
}

/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;}
   
 </style>

  <div class="container">
  <div style="background-color: white;">
   <form role="form" method="post" autocomplete="off">
        <div style="float: left;width: 100%;">
   <div class="row">
      <div class="col-25">
        <label>Id:</label>
      </div>
      <div class="col-75">
       <input type="text"   name="id" value="<?php echo $zz; ?>" disabled>
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <label>fullname</label>
      </div>
      <div class="col-75">
       <input type="text"   name="fullname" value="<?php echo $fullname; ?> "disabled>
      </div>
    </div>
   <div class="row">
      <div class="col-25">
        <label>Department</label>
      </div>
      <div class="col-75">
       <input type="text"   name="department" value="<?php echo $department; ?>"disabled>
      </div>
    </div>
      <div class="row">
      <div class="col-25">
        <label>Basic_salary</label>
      </div>
      <div class="col-75">
       <input type="text"   name="bs" value="<?php echo $bs; ?>"disabled>
      </div>
      </div>
     </div>
    <div style="float: right;margin-top: -220px;width:68%;">
     
     <div class="row">
      <div class="col-26">
        <label>Amount</label>
      </div>
      <div class="col-75">
       <input type="number"name="amount"  required="">
      </div>
    </div>
      <div class="row">
      <div class="col-26">
 <label>Penality By</label>
</div>
<div class="col-75">
            <select name="penality"class="form-control" style="width: 55%;">
             <option value="" Hidden>Select-Action </option>
           
             <option value="Security">አደጋ መከላከል</option>
             <option value="nibret">ንብረት አስተዳደር</option>
              <option value="camera">ካሜራ</option>
             <option value="kotera">ቆጠራ እና ቁጥጥር</option>
             <option value="other">Other</option>
             </select>
           </div></div>
     <div class="row">
      <div class="col-26">
        <label>ያስተላለፈዉ አካል </label>
      </div>
      <div class="col-75">
       <input type="text"name="person" required="">
      </div>
    </div>

      <div class="row">
      <div class="col-26">
        <label>Penality Reason</label>
      </div>
      <div class="col-75">
       <input type="text"name="reason" required="">
      </div>
    </div>
</div>
</div>
</div>
<div>
    <button type="submit" name="add" id="update" style="text-decoration: none;margin-left: 300px;">Add Penality</button>
     <a href="percentpenality.php" id="update"style="text-decoration: none;margin-left: 100px;">Close</a> 
   </div>
  </form>
 </body>
 </html>
 
                        