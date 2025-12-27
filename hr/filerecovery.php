
<?php
// Include the database configuration file
include '../database/connection.php';
include('header.php');
 ?>
	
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
   border: 1px solid black;  padding: 260px 0px;
   width: 1150px;
   margin-left: 60px;


}

/* Floating column for labels: 25% width */
.col-25 {
  float: left;
  padding-left: 40px;
  width: 40%;
  margin-top: 6px;
   font-weight: bold;
}
.col-26 {
  float: left;
  padding-left: -100px;
  width: 0%;
  margin-top: 6px;
  margin-left: -330px;
   font-weight: bold;
}

/* Floating column for inputs: 75% width */
.col-75 {
  float: left;
  margin-left:-170px;
  width: 35%;
  margin-top: 20px;
 
}
.col-76 {
  float: left;
  margin-left:-35px;
  width: 35%;
  margin-top: 20px;

}

/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}
#update{
	 
     border-radius: 50%;
    border: 0px solid #FF4B2B;
    background-color: #FF4B2B;
    color: #FFFFFF;
    font-weight: bold;
    padding: -3px -2px;
    letter-spacing: 1px;
    text-transform:;
    transition: transform 80ms ease-in;
    width: 80px;
    text-align: center;
}
#updates{
   
     border-radius: 100px;
    border: 0px solid #FF4B2B;
    background-color: orange;
    color: black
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
    background-color: orange;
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
   <div style="margin-top:-10px;text-align: center;font-size: 21px;font-weight: bold;">
        <label><span style="color: red;font-size: 30px;text-align: center;">*</span>If you Employee file Lost, You Can Recover It!<span style="color: red;font-size: 30px;text-align: center;">*</span></label>
</div>
<?php
	$id =$_GET['id'];
$select="select*from employee_history where id='$id'";
             $result = mysqli_query($db, $select) or die(mysqli_error($db));
              while($row = mysqli_fetch_array($result))
              {   if($result){
                $zz= $row['id'];
                $fullname= $row['fullname'];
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
                $total=$row['total_salary'];
                $marriage=$row['marriage'];
                 $hierd_date=$row['hierd_date'];
                $penstion_id=$row['penstion_id'];
                //$gurantie=$row['gurantie_quty'];
              }else{
              	$ma="none";
              	$ta="none";
              	$ha="none";
              	$pa="none";
                $penstion_id="0";
              }}
              
              $id = $_GET['id'];
 ?>
 <div>

 <div class="container">
   <form role="form" method="post" action="recoveraction.php" autocomplete="off">

        <div style="float: left; margin-left: 123px;margin-top: -245px;">
    <div class="row">
      <div class="col-25">
        <label>ID</label>
      </div>
      <div class="col-76">
  <input type="text" name="id" value="<?php echo $zz; ?>">
      </div>
    </div>

    <div class="row">
      <div class="col-25">
        <label>Fullname</label>
      </div>
      <div class="col-76">
      	<div style="width:300px;">
          <input type="text" name="fullname" value="<?php echo $fullname; ?>">
</div>
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <label>Gender</label>
      </div>
      <div class="col-76"> 
    <input type="text" name="gender" value="<?php echo $gender; ?>">           
      </div>
    </div>
       <div class="row">
      <div class="col-25">
        <label style="width: 200px;">Education</label>
      </div>
      <div class="col-76">
              <input type="text" name="es" value="<?php echo $es; ?>">
      </div>
    </div>
     <div class="row">
      <div class="col-25">
        <label>Birthdate</label>
      </div>
      <div class="col-76">
   <br>
       <input type="text" name="bd" value="<?php echo $bd; ?>">
      </div>
    </div>
        <div class="row">
      <div class="col-25">
        <label>Hired_date</label>
      </div>
      <div class="col-76">
  <input type="text" name="hierd_date" value="<?php echo $hierd_date; ?>">
      </div>
    </div>
        <div class="row">
      <div class="col-25">
        <label style="width: 200%;">Martial Status</label>
      </div>
      <div class="col-76">
  <input type="text" name="marriage" value="<?php echo $marriage; ?>">
      </div>
    </div>
       <div class="row">
      <div class="col-25">
        <label>Penstion_id</label>
      </div>
      <div class="col-76">
     <input type="text" name="penstion_id" value="<?php echo $penstion_id; ?>">
      </div>
    </div>

</div>
    <div style="float: right;margin-top: -250px;padding-left; width:26%;">
    	<div class="row">
      <div class="col-26">
        <label for="country">Department</label>
      </div>   
      <div class="col-75">
  <input type="text" name="department" value="<?php echo $department; ?>">
 </div>
   </div >

     <div class="row">
       <div class="col-26">
        <label for="country">Position</label>
      </div>
      <div class="col-75" style="width:210px"> 
        <input type="text" name="position" value="<?php echo $position; ?>">
 
      </div>
    </div>
       <div class="row">
      <div class="col-26">
        <label>Basic_salary</label>
      </div>
      <div class="col-75">
   <input type="text" name="bs" value="<?php echo $bs; ?>">
      </div>
      </div>
      <div class="row">
      <div class="col-26">
        <label style="width:200px;">Mobile_allowance</label>
      </div>
      <div class="col-75">
<input type="text" name="ma" value="<?php echo $ma; ?>">
      </div>
      </div>
       <div class="row">
      <div class="col-26">
        <label style="width:200px;">Transport_Allowance</label>
      </div>
      <div class="col-75">
<input type="text" name="ta" value="<?php echo $ta; ?>">
      </div>
    </div>
     <div class="row">
      <div class="col-26">
        <label style="width:200px;">Position_allowance</label>
      </div>
      <div class="col-75">
 <input type="text" name="pa" value="<?php echo $pa; ?>">
      </div>
    </div>
     <div class="row">
      <div class="col-26">
        <label  style="width:200px;">House_Allowance</label>
      </div>
      <div class="col-75">
<input type="text" name="ha" value="<?php echo $ha; ?>">
      </div>
    </div>

    <div class="row">
      <div class="col-26">
        <label  style="width: 150px;">Total Salary</label>
      </div>
      <div class="col-75">
<input type="text" name="total_salary" value="<?php echo $total; ?>">
      </div>
    </div>
     <div class="row">
      <div class="col-26">
        <label>Phone_number</label>
      </div>
      <div class="col-75">
<input type="text" name="phn" value="<?php echo $phn; ?>">
      </div>
    </div>
</div>
</div>

<div style="float: right;margin-top: -60px;margin-right: 800px;"id="updates">
<button type="submit"name="submit" style="background: orange;border:none;font-weight: bold;font-size: 16px;">Recover</button>
</div>
 </form>
<div style="float: right;margin-top: -55px;margin-right: 300px;"id="back">
 <a  type="button"  href="employee.php"style="width: 60px; color: black;text-decoration: none;">Back</a>

</div>
</div>


