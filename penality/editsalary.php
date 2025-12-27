<?php 
//session_start() :-this is not required becoase the session is already actine with in header on belowe include 
include('../database/connection.php');
include('header.php');
//include('edits.php');
$id=$_GET['id'];
$query = "select * from advanced_salary
              WHERE
              id ='$id'";
             $result = mysqli_query($db, $query) or die(mysqli_error($db));
             if(mysqli_num_rows($result)>0){
              while($row = mysqli_fetch_array($result))
              {   
                $zz= $row['id'];
                $fullname= $row['fullname'];
                $amount=$row['salary'];
                $department=$row['department'];

              }
              
              $id = $_GET['id'];
            }else{
    echo "<script>alert('Unable to Edit Because Salary Value  is Null!');
window.location='Employee.php';
</script>";
            }
 ?>
 <?php
 include('../database/connection.php');
 if(isset($_POST['add'])){
  $amount=$_POST['amount'];
  //$fullname=$_POST['fullname'];
  //$id=$_POST['id'];
  $id=$_GET['id']; 
$update = 'UPDATE advanced_salary set salary="'.$amount.'"where id="'.$zz.'"';
$upd=mysqli_query($db,$update);
 echo "<script>alert('Salary Successfully Updated!');
window.location='Employee.php';
</script>";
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
<h3 style="margin-left:400px;font-family: cursive;"><span style="color:red;">*</span>Edit Employee Salary<span style="color:red;">*</span> </h3>
  <div class="container">
  <div style="background-color: white;">
   <form role="form" method="post" autocomplete="off">
        <div style="float: left;width: 70%;">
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
        <label>Fullname:</label>
      </div>
      <div class="col-75">
       <input type="text"   name="fullname" value="<?php echo $fullname; ?> "disabled>
      </div>
    </div>
  </div>
    <div style="float: right;margin-top: -110px;width:70%;">
       <div class="row">
      <div class="col-25">
        <label>Department:</label>&nbsp;&nbsp;&nbsp;&nbsp;
      </div>

      <div class="col-75">
       &nbsp;&nbsp;&nbsp;&nbsp;<input type="text" readonly name="department" value="<?php echo $department; ?>">
      </div>
    </div>
     <div class="row">
      <div class="col-25">
        <label>Amount (ETB):</label>&nbsp;&nbsp;&nbsp;&nbsp;
      </div>

      <div class="col-75">
       &nbsp;&nbsp;&nbsp;&nbsp;<input type="text"   name="amount" value="<?php echo $amount; ?>">
      </div>
    </div>

</div>
</div>
<div>
    <button type="submit" name="add" id="update" style="text-decoration: none;margin-left: 300px;">Edit Salary</button>
     <a href="Employee.php" id="update"style="text-decoration: none;margin-left: 100px;">Back</a> 
   </div>
  </form>
 </body>
 </html>
 
                        