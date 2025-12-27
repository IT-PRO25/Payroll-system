<?php 
//session_start() :-this is not required becoase the session is already actine with in header on belowe include 
include('../database/connection.php');
include('header.php');

//include('edits.php');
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

 if(isset($_POST['add'])){
  $amount=$_POST['amount'];
$select="select*from advanced_salary where id='$zz'";
$sel=mysqli_query($db,$select);
if(mysqli_num_rows($sel)>0){
$ppp=mysqli_query($db,$select);
$feachbalance=mysqli_fetch_array($ppp);
$bala=$feachbalance['salary'];
$balance=intval($bala);

$bbb=$balance+$amount;

if($balance){
  $updat="update advanced_salary set salary='".$bbb."' where id='".$zz."'";
  $upres=mysqli_query($db,$updat);
 echo "<script>alert('Salary Successfully Added!');
window.location='Employee.php';
</script>";
}}
else{
$insert="insert into advanced_salary(id,fullname,department,salary)values('$zz','$fullname','$department','$amount')";
$ins=mysqli_query($db,$insert);
      echo "<script>alert('Salary  Successfully Added!');
window.location='Employee.php';
</script>";
}
}
 ?>
              
 <!doctype html>
 <!DOCTYPE html>
 <html>
 <head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width,initial-scale=1">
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
    font-weight: bold;
    padding: 10px 10px;
    letter-spacing: 1px;
    transition: transform 80ms ease-in;
    font-family: cursive;
    border-radius: 50px;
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
  width: 23%;
  margin-top: 6px;
  margin-left: 1px;
}

/* Floating column for inputs: 75% width */
.col-75 {
  float: left;
  margin-left:-28px;
  width: 35%;
  margin-top: 20px;
}

/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}


 </style>
<h3 style="margin-left:400px;font-family: cursive;"><span style="color:red;">*</span>Add Employee Salary<span style="color:red;">*</span> </h3>
  <div class="container">
  <div style="background-color: white;">
   <form role="form" method="post" autocomplete="off">
        <div style="float: left;width: 70%;">
   <div class="row">
      <div class="col-25">
        <label>Id:</label>
      </div>
      <div class="col-75">
       <input type="text" readonly  name="id" value="<?php echo $zz; ?>" disabled>
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <label>fullname:</label>
      </div>
      <div class="col-75">
       <input type="text" readonly  name="fullname" value="<?php echo $fullname; ?> "disabled>
      </div>
    </div>
  </div>
    <div style="float: right;margin-top: -110px;width:70%;">
   <div class="row">
      <div class="col-25">
        <label>Department:</label>
      </div>
      <div class="col-75">
       &nbsp;&nbsp;&nbsp;&nbsp;<input type="text" readonly  name="department" value="<?php echo $department; ?>"disabled>
      </div>
    </div>
     <div class="row">
      <div class="col-25">
        <label>Amount (ETB):</label>
      </div>
      <div class="col-75">
       &nbsp;&nbsp;&nbsp;&nbsp;<input type="number"name="amount"  required="" min="0" placeholder="Enter Amount">
      </div>
    </div>
      <div class="row">
      <div class="col-26">
</div>

</div>
</div>
</div>
<div>
    <button type="submit" name="add" id="update" style="text-decoration: none;margin-left: 300px;">Add Salary</button>
     <a href="Employee.php" id="update"style="text-decoration: none;margin-left: 100px;">Back</a> 
   </div>
  </form>
 </body>
 </html>
 
                        