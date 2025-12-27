<?php
// Include the database configuration file
include '../database/connection.php';
include('header.php');
include('test.php');
$id=$_GET['id'];

// Get images from the database
$query = $db->query("SELECT * FROM empfile WHERE id='$id'");
if($query->num_rows > 0){
    while($rows = $query->fetch_assoc()){
      if($rows['photo']!=""){
        $imageURL = 'file/uploads/'.$rows['photo'];?>
  
    <?php
  }
        else{
      $imageURL =  '../image/icon.png';
   
      
      }

         $g=$rows['gu'];
        $f=$rows['emp'];
?>
 
<?php 
}}
else{
 $imageURL =  '../image/icon.png';

$g="haven't Gurantie";
$f="Haven't.pdf ";
}
?>

             <img src="<?php echo $imageURL; ?>"style="margin-left: 540px;height: 100px;border-radius: 70%;
    border: 2px solid black;  padding: 12px 8px;margin-bottom:-130px;margin-top: 5px;"/>

	<link rel="stylesheet" type="text/css" href="css/bootstrap.css"/>
  <style type="text/css">


/* Style the label to display next to the inputs */
label {
  padding: 12px 12px 12px 0;
  display: inline-block;
}


/* Style the container */
.container {
   border-radius: 5px;
   padding: 0px;
   border: 1px solid black;  padding: 280px 20px;
   width: 1123px;
   margin-left: 60px;
   height: 150px;


}

/* Floating column for labels: 25% width */
.col-25 {
  float: left;
  padding-left: 40px;
  width: 40%;
  margin-top: -4px;
   font-weight: bold;
}
.col-26 {
  float: left;
  padding-left: -100px;
  width: 0%;
  margin-top: -4px;
  margin-left: -330px;
   font-weight: bold;
}

/* Floating column for inputs: 75% width */
.col-75 {
  float: left;
  margin-left:-170px;
  width: 35%;
   margin-top: 10px;

 
}
.col-76 {
  float: left;
  margin-left:-5px;
  width: 35%;
margin-top: 10px;

}

/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}
#update {
	 
     border-radius: 50%;
    border: 0px solid #FF4B2B;
    background-color: #FF4B2B;
    color: #FFFFFF;
    font-weight: bold;
    padding: -3px -2px;
    letter-spacing: 1px;
    text-transform:;
    transition: transform 80ms ease-in;
    width: 100px;
    text-align: center;
}
#updates{
   
     border-radius: 40px;
    border: 0px solid #FF4B2B;
    background-color: orange;
    color: white;
    font-weight: bold;
    padding: -3px -2px;
    letter-spacing: 1px;
    transition: transform 80ms ease-in;
    width: 100px;
    text-align: center;
    text-decoration: none;
    font-size: 18px;
}
#back{
   
     border-radius: 50%;
    border: 0px solid #FF4B2B;
    background-color: #FF4B2B;
    color: white;
    font-weight: bold;
    padding: -3px -2px;
    letter-spacing: 1px;
    transition: transform 80ms ease-in;
    width: 100px;
    text-align: center;
    text-decoration: none;
    font-size: 20px;
}



 </style>
<?php
	$id =$_GET['id'];
$select="select*from employee where id='$id'";
             $result = mysqli_query($db, $select) or die(mysqli_error($db));
             if($result){
              while($row = mysqli_fetch_array($result))
              {   
                $zz= $row['id'];
                $fullname= $row['fullname'];
                $fullname_amharic= $row['fullname_amharic'];
                $gender=$row['gender'];
                $bd=$row['birthdate'];
                $department=$row['department'];
                $position= $row['position'];
                $bs=$row['basic_salary'];
                $ma=$row['mobile_allowance'];
                $ta= $row['transport_allowance'];
                $pa=$row['position_allowance'];
                 $ha=$row['house_allowance'];
                $phn=$row['phone_number'];
                $es=$row['education_status'];
                $total=$row['Total'];
                $marriage=$row['marriage'];
                $hierd_date=$row['hierd_date'];
                $hierd_date_gregorian=$row['hierd_date_gregorian'];
                $penstion_id=$row['penstion_id'];
                $gurantie_quty=$row['gurantie_quty'];


                             $today=date("Y-m-d");    
//$datetime1 = date_create('2016-06-01');
  $datetime1 = date_create($row['hierd_date_gregorian']);
  $datetime2 = date_create($today);

  
  $interval = date_diff($datetime1, $datetime2);
  $wy=$interval->format('%y');
   $wys=$interval->format('%y, year ,%m months,%d day');
 
                
              }}else{
              	$ma=="none";
              	$ta=="none";
              	$ha=="none";
              	$pa=="none";
              }
              
              $id = $_GET['id'];

?>

 
 <div>
 <div class="container">
   <form role="form" method="post" action="edits.php">
        <div style="float: left; margin-left: 123px;margin-top: -250px;">
    <div class="row">
      <div class="col-25">
        <label>ID</label>
      </div>
      <div class="col-76">
  <?php echo $zz; ?> 
    </div>
  </div>

    <div class="row">
      <div class="col-25">
        <label>Fullname</label>
      </div>
      <div class="col-76">
      	<div style="width:300px;">
<?php echo $fullname; ?>
</div>
      </div>
    </div>

  <div class="row">
      <div class="col-25">
        <label>ሙሉ ስም </label>
      </div>
      <div class="col-76">
        <div style="width:300px;">
<?php echo $fullname_amharic; ?>
</div>
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <label>Gender</label>
      </div>
      <div class="col-76">
  <?php echo $gender; ?>            
      </div>
    </div>
       <div class="row">
      <div class="col-25">
        <label style="width: 200px;">Education</label>
      </div>
      <div class="col-76">

            <?php echo $es;?>
      </div>
    </div>
     <div class="row">
      <div class="col-25">
        <label>Birthdate</label>
      </div>
      <div class="col-76">
     <?php echo $bd; ?><br>
      </div>
    </div>
          <div class="row">
      <div class="col-25">
        <label style="width: 200%;">Employee File</label>
      </div>
      <div class="col-76">
      	<?php
  echo'<a href="file/uploads/'.$f.'"style="text-decoration: none;color:green;font-weight:bold;">&nbsp;&nbsp;&nbsp;'.$f.'</a>';
  ?>
      </div>
    </div>
          <div class="row">
      <div class="col-25">
        <label style="width: 200%;">Gurantie File</label>
      </div>
      <div class="col-76">
        <!--
<a href="file/guarntie/'.$g.'"style="text-decoration: none;color:green;font-weight:bold;">&nbsp;&nbsp;&nbsp;'.$g.'</a>
-->
  <?php
  $queryss ="select * from empfile where id='$id'";
  $res=mysqli_query($db,$queryss);
  $rows = mysqli_num_rows($res);
  if(($rows)>0){
    
       echo ' <a  type="button"  href="file/detail.php?action=edit & id='.$_GET['id'] . '"style=text-decoration: none; font-weight:bold;font-size:80px;">Detail</a> '; 
  }
     else{
  echo "Haven't Gurantie";
}
  
  

 ?>
 
      </div>
    </div>
       <div class="row">
      <div class="col-25">
        <label>Penstion_id</label>
      </div>
      <div class="col-76">&nbsp;&nbsp;&nbsp;&nbsp;
   <?php echo $penstion_id; ?><br>
      </div>
    </div>
        <div class="row">
      <div class="col-25">
        <label style="width: 200%;">Martial_Status</label>
      </div>
      <div class="col-76">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<?php echo $marriage;?>
      </div>
    </div>
         <div class="row">
      <div class="col-25">
        <label style="width: 200%;">gurantie_quty</label>
      </div>
      <div class="col-76">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
<?php echo $gurantie_quty;?>
      </div>
    </div>
       
</div>
    <div style="float: right;margin-top: -250px;padding-left; width:13%;">
    	<div class="row">
      <div class="col-26">
        <label for="country">Department</label>
      </div>   
      <div class="col-75">
<?php echo $department;?>
 </div>
   </div >

     <div class="row">
       <div class="col-26">
        <label for="country">Position</label>
      </div>
      <div class="col-75" style="width:210px"> 
      	<?php echo $position;?>
 
      </div>
    </div>
       <div class="row">
      <div class="col-26">
        <label>Basic_salary</label>
      </div>
      <div class="col-75">
   <?php echo $bs; ?>
      </div>
      </div>
      <div class="row">
      <div class="col-26">
        <label style="width:200px;">Mobile_allowance</label>
      </div>
      <div class="col-75">
<?php echo $ma; ?>
      </div>
      </div>
       <div class="row">
      <div class="col-26">
        <label style="width:200px;">Transport_Allowance</label>
      </div>
      <div class="col-75">
<?php echo $ta; ?>
      </div>
    </div>
     <div class="row">
      <div class="col-26">
        <label style="width:200px;">Position_allowance</label>
      </div>
      <div class="col-75">
 <?php echo $pa; ?>
      </div>
    </div>
     <div class="row">
      <div class="col-26">
        <label  style="width:200px;">House_Allowance</label>
      </div>
      <div class="col-75">
<?php echo $ha; ?>
      </div>
    </div>

    <div class="row">
      <div class="col-26">
        <label  style="width: 150px;">Total_Salary</label>
      </div>
      <div class="col-75">
<?php echo $total; ?>
      </div>
    </div>
    <div class="row">
      <div class="col-26">
        <label>Hired_date</label>
      </div>
      <div class="col-75" style="width:150px;">
<?php echo $hierd_date; ?>
      </div>
    </div>

        <div class="row">
      <div class="col-26">
        <label>Date_Gregorian:</label>
      </div>
      <div class="col-75" style="width:200px">
<?php echo $hierd_date_gregorian; ?>
      </div>
    </div>

           <div class="row">
      <div class="col-26">
        <label>Experiance_Year:</label>
      </div>
      <div class="col-75" style="width:200px">
<?php echo $wys; ?>
      </div>
    </div>

     <div class="row">
      <div class="col-26">
        <label>Phone_number</label>
      </div>
      <div class="col-75">
<?php echo $phn; ?>
      </div>
    </div>
</div>
  </form>
</div>
<div style="margin-top: 335px;">
<div style="float: right;margin-top: -830px;margin-right: 200px;"id="updates">
  <?php
 echo ' <a  type="button"  href="edit.php?action=edit & id='.$_GET['id'] . '"style="color:#6495ED;color: black;text-decoration: none;">Edit</a> ';
 ?>
</div>
<br>
<br>

<div style="float: right;margin-top: -820px;margin-right: 200px;"id="updates">
  <?php
 echo ' <a  type="button"  href="his.php?action=his & id='.$_GET['id'] . '"style="width: 60px; color: black;text-decoration: none;">Transfer</a> ';
 ?>
</div>
<br>
<br>

<div style="float: right;margin-top: -810px;margin-right: 200px;"id="updates">
<a href="" ></a>
<a type="button"  data-target="#Upload"  data-toggle="modal" style="color:#6495ED;color: black;text-decoration: none">Upload File</a>


</div>

<br>
<br>
<br><br>
<div style="float: right;margin-top: -815px;margin-right: 200px;"id="updates">

<a type="button"  data-target="#modal_confirm"  data-toggle="modal" style="text-decoration: none;color: red;">Delete</a>
</div>
</div>
 <!--delete all confirmation div class-->
 
    <div class="modal fade" id="modal_confirm" aria-hidden="true">
      
 

    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
        </div>
        <div class="modal-body">
          <center><h4>Are you sure to Terminate Employee?</h4></center>
        </div>
       <form action="del.php" method="post">
  &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;<label>Enter Terminated  Reason</label>
            <input type="text" name="reason" required>
           <input type="text" name="id" value="<?php echo $zz;?>" hidden readonly >
        <div class="modal-footer">

           
          <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
         
     <?php 
 echo'<button  type="submit" class="btn btn-success" name="yes" >Yes</a>';
?>
</form>
        </div>
      </div>
    </div>
  </div>

  <script src="js/jquery-3.2.1.min.js"></script>
<script src="js/bootstrap.js"></script>
<!--End of Delete confirmation-->

<br><br>
<br>
<br>
<div style="float: right;margin-top: -835px;margin-right: 200px;"id="back">
 <a  type="button"  href="employee.php"style="width: 60px; color: black;text-decoration: none;">Back</a>

</div>
</div>

 
     <div class="modal fade" id="Upload" aria-hidden="true">
      <form action="test.php" method="post" autocomplete="off"  enctype="multipart/form-data" >
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">

          <label style="margin-left:200px;"><span style=" color: red;">*</span>Employee File<span style=" color: red;">*</span></label>
        </div>
      
        <div style="margin-top:-30px;">

    <label style="margin-left:10px;"><span style="color:green;">Employee Id:</span>&nbsp;<input type="text" style="border:0px;width:72px;" name="id"value="<?php echo $zz;?>"></label>
            <label style="margin-left:-10px;"><span style="color:green;">Fullname:</span>&nbsp;<?php echo $fullname;?></label>
            <label style="margin-left:5px;"><span style="color:green;">Department:</span>&nbsp;<?php echo $department;?></label>
          </div>
      
       
        <div style="float:right; margin-right: -20px;">
           <label>#</label><br>
            <select name="gu" required style="width:200px;" >

        <?php

      for($i=1; $i<=4;$i++){

        ?>
        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
        
      <?php 

    }

      ?>
         </select>
<br>
        <label>Employee Photo</label> 
            <input type="file" name="photo" required>
            <label>Employee CV</label>
           <input type="file" name="file2" required>
           <label>Gurantie Letter</label>
            <input type="file" name="myfile" required>
         </div>
         <div style="float:left; margin-left:50px;">
          <label>Gurantie Name</label><br>
            <input type="text" name="gname" required><br>
            <label>Phone Number 1</label><br>
           <input type="text" name="number1" required><br>
           <label>Phone Number 2</label><br>
            <input type="text" name="number2" required><br>
            <label>Company Name</label><br>
           <input type="text" name="cname" required><br>
           <label>Address</label><br>
           <input type="text" name="address" required>
         </div>
         
        <div class="modal-footer">

           
          <button type="button" class="btn btn-danger" data-dismiss="modal" style="margin-top:330px;">No</button>
         <div style="margin-top:-32px;"> 
 <button name="yes"  class="btn btn-success" >Yes</button>

</div>
</div>

        </div>
      </div>
  </form>
   </div>
