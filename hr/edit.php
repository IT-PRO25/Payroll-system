<?php 
//session_start() :-this is not required becoase the session is already actine with in header on belowe include 
include('../database/connection.php');
include('header.php');
//include('edits.php');
/*this is opitional inorder to get id 
$query = 'SELECT * FROM employee
              WHERE
              id ='.$_GET['id'];*/
              $id =$_GET['id'];
              $select="select*from employee where id='$id'";
              $result = mysqli_query($db, $select) or die(mysqli_error($db));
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
               

                $datetime3 =strtotime($hierd_date);
                $year=date('Y',$datetime3);
                $month=date('m',$datetime3);
                $day=date('d',$datetime3);


                $penstion_id=$row['penstion_id'];
                $gurantie_quty=$row['gurantie_quty'];
                
              }
              
              $id = $_GET['id'];
              ?>

              <style type="text/css">

/* Style the label to display next to the inputs */
label {
  padding: 12px 12px 12px 0;
  display: inline-block;
}

/* Style the submit button */
#update {
  margin-left: 340px;
  width: 150px;
  margin-top: 15px;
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
  width: 0%;
  margin-top: 6px;
  margin-left: -330px;
}

/* Floating column for inputs: 75% width */
.col-75 {
  float: left;
  margin-left:-120px;
  width: 35%;
  margin-top: 20px;
}
.col-76 {
  float: left;
  margin-left:-140px;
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
<div class="container">
  <div style="background-color: white;">
   <form role="form" method="post" action="edits.php" autocomplete="off">
    <div style="font-family: cursive;margin-left: 470px;font-size: 28px;">Edit Personal Information</div>
    <div style="margin-left:200px;">
      <div style="float: left;">
        <input type="hidden" name="id" value="<?php echo $zz; ?>" />      
      </div>
      <input type="hidden" name="total" value="<?php echo $total;?>">
      <div class="row">
        <div class="col-25">
          <label><span style="color:red;">*</span>Fullname<span style="color:red;">*</span></label>
        </div>
        <div class="col-75">
         <input type="text"   name="fullname" value="<?php echo $fullname; ?>">
       </div>
     </div>
     <div class="row">
      <div class="col-25">
        <label><span style="color:red;">*</span>ሙሉ ስም<span style="color:red;">*</span></label>
      </div>
      <div class="col-75">
       <input type="text"   name="fullname_amharic" value="<?php echo $fullname_amharic; ?>">
     </div>
   </div>
   <div class="row">
    <div class="col-25">
      <label for="country"><span style="color:red;">*</span>Gender<span style="color:red;">*</span></label>
    </div>
    <div class="col-75"style="width: 440px;">
      <select id="country" name="gender"value="<?php echo $gender; ?>">
        <option value="male">male</option>
        <option value="female">female</option>
      </select>
    </div>
  </div>
  <div class="row">
    <div class="col-25">
  <label style="margin-left:-14px;"><span style="color:red;">*</span>Marrial Status<span style="color:red;">*</span></label>
    </div>
    <div class="col-75" style="width: 440px;">
      <select name="marriage"class="form-control"required value="<?php echo $marriage;?>">
       <option value="single">single</option>
       <option value="married">married</option>
     </select>
   </div>
 </div>
 <div class="row">
  <div class="col-25">
    <label for="country"><span style="color:red;">*</span>Education<span style="color:red;">*</span></label>
  </div>
  <div class="col-75">
    <select id="country" name="es" style="width: 180px;">
      <option value="<?php echo $es;?>"><?php echo $es;?></option>
      <option value="PHD">PHD</option>
      <option value="master">master</option>
      <option value="Degree">Degree</option>
      <option value="Diploma">Diploma</option>
      <option value="10+">10+</option>
    </select>
  </div>
</div>
<div class="row">
  <div class="col-25">
    <label>Birthdate</label>
  </div>
  <div class="col-75">
   <input type="date"name="birthdate" value="<?php echo $bd; ?>"style="width: 180px;"><br>
 </div>
</div>
<div class="row">
  <div class="col-25">
    <label><span style="color:red;">*</span>Penstion_id<span style="color:red;">*</span></label>
  </div>
  <div class="col-75"style="width: 440px;">
   <input type="text"  name="penstion_id" value="<?php echo $penstion_id; ?>"><br>
 </div>
</div>
<div class="row">
  <div class="col-25">
    <label for="country"><span style="color:red;">*</span>Department<span style="color:red;">*</span></label>
  </div>   
    <div class="col-75" style="width: 440px;">
    <select name="department"id="country">
     <option value="<?php echo $department;?>"><?php echo $department;?></option>
     <option value="finance">Finanace</option>
     <option value="ICT">ICT</option>
     <option value="auditor">Auditor</option>
     <option value="Fiber production">Fiber production</option>
     <option value="Marble">Marble</option>
     <option value="Getema">Getema</option>
     <option value="Driver">Driver</option>
     <option value="Store">Store</option>
     <option value="Guard">Janitor</option>
     <option value="Technic">Technic</option>
     <option value="Finshing">Finshing</option>
     <option value="Paint Production">Paint Production</option>
     <option value="sales">Sales</option>
     <option value="Genda">Genda</option>
     <option value="Multimidea">Multimidea</option>
     <option value="Camera">Camera</option>
     <option value="Human resource(HR)">Human resource(HR)</option>
     <option value="Administrator">Administrator</option>
     <optgroup label="Head office">
       <option value="Finshing(HO)">Finshing(HO)</option>
       <option value="Guard(HO)">Guard(HO)</option>
       <option value="Store(HO)">Store(HO)</option>
       <option value="Sales(HO)">Sales(HO)</option>
       <option value="Driver(HO)">Driver(HO)</option>
     </optgroup>



   </select>
 </div>
</div >

<div class="row">
 <div class="col-25">
  <label for="country"><span style="color:red;">*</span>Position<span style="color:red;">*</span></label>
</div>
<div class="col-75" style="width: 440px;"> 
  <select  id="country" name="position"value="">
    <option value="<?php echo $position;?>"><?php echo $position;?></option>
    <option value="Junior">Junior</option>
    <option value="Senior">Senior</option>
    <option value="Manager">Manager</option>
    <option value="Head">Head</option>
    <option value="Expert">Expert</option>
  </select>
</div>
</div>
</div>
<div style="float: right;margin-top: -433px; width:27%;">
 <div class="row">
  <div class="col-26">
    <label><span style="color:red;">*</span>Basic_salary<span style="color:red;">*</span></label>
  </div>
  <div class="col-76">
   <input type="text"   name="bs" value="<?php echo $bs; ?>">
 </div>
</div>
<div class="row">
  <div class="col-26">
    <label><span style="color:red;">*</span>Mobile_allowance<span style="color:red;">*</span></label>
  </div>
  <div class="col-76">
   <input type="text"   name="ma" value="<?php echo $ma; ?>">
 </div>
</div>
<div class="row">
  <div class="col-26">
    <label><span style="color:red;">*</span>Transport_Allowance<span style="color:red;">*</span></label>
  </div>
  <div class="col-76">
   <input type="text"   name="ta" value="<?php echo $ta; ?>">
 </div>
</div>
<div class="row">
  <div class="col-26">
    <label><span style="color:red;">*</span>Position_allowance<span style="color:red;">*</span></label>
  </div>
  <div class="col-76">
   <input type="text"   name="pa" value="<?php echo $pa; ?>">
 </div>
</div>
<div class="row">
  <div class="col-26">
    <label><span style="color:red;">*</span>House_Allowance<span style="color:red;">*</span></label>
  </div>
  <div class="col-76">
   <input type="text"   name="ha" value="<?php echo $ha; ?>">
 </div>
</div>
<div class="row">
  <div class="col-26">
    <label><span style="color:red;">*</span>Hired_date<span style="color:red;">*</span></label>
  </div>
  <div class="col-76">
   <div style="width:110%;">
    <select name="yy" class="form-control"required style="border: 1px solid black;margin-left: 0px;">
     <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
     <?php

     for($i=1900; $i<=2100;$i++){
  //$res=i++;
      ?>
      
      <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
    <?php } ?>
  </select>

</div>
<div style="margin-top:-20px;width: 100%;margin-left: 70px;">
  <select name="mm" class="form-control"required style="border: 1px solid black;">
   <option value="<?php echo $month; ?>"><?php echo $month; ?></option>
   <?php

   for($i=1; $i<=13;$i++){
    if($i<10){

      
  //$res=i++;
      ?>
      <option value="<?php echo '0'.$i; ?>"><?php echo '0'.$i; ?></option>
    <?php }
    else {
      ?>
      <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
      <?php
    }
  } ?>
</select>
</div>
<div style="margin-top:-20px;float:right; width:100%;margin-right: -130px;margin-left: 130px;">
  <select name="dd" class="form-control"required style="border: 1px solid black;">
    <option value="<?php echo $day; ?>"><?php echo $day; ?></option>
    <?php

    for($i=1; $i<=30;$i++){
      if($i<10){

        
  //$res=i++;
        ?>
        <option value="<?php echo '0'.$i; ?>"><?php echo '0'.$i; ?></option>
      <?php }
      else {
        ?>
        <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
        <?php
      }
    } ?>
  </select>
</div>
</div>
<br>
</div>
<div class="row">
  <div class="col-26">
    <label><span style="color:red;">*</span>Gregorian_Date<span style="color:red;">*</span></label>
  </div>
  <div class="col-76">
   <input type="text" readonly name="gg" value="<?php echo $hierd_date_gregorian; ?>">
 </div>
</div>
<div class="row">
  <div class="col-26">
    <label><span style="color:red;">*</span>Phone_number<span style="color:red;">*</span></label>
  </div>
  <div class="col-76">
   <input type="text"   name="pn" value="<?php echo $phn; ?>">
 </div>
</div>
<div class="row">
  <div class="col-26">
    <label><span style="color:red;">*</span>Gurantie_Quty<span style="color:red;">*</span></label>
  </div>
  <div class="col-76">
   <input type="text"   name="gurantie_quty" value="<?php echo $gurantie_quty; ?>">
 </div>
</div>
</div>
<br>
<button type="submit" name="submit" id="update"style="">Update Record</button>  
<a href="employee.php" id="update"style="text-decoration: none;">Back</a>
</form>
</div>
</div>


