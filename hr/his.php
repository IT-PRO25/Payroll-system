<?php 
include('../database/connection.php');
include('header.php');
//include('hists.php');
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
                $gender=$row['gender'];
                $bd=$row['birthdate'];
                $department=$row['department'];
                $position= $row['position'];
                //$New_dep=$row['New_dep'];
                //$new_posi= $row['new_posi'];
                $bs=$row['basic_salary'];
                $ma=$row['mobile_allowance'];
                $ha=$row['house_allowance'];
                $pa=$row['position_allowance'];
                $ta= $row['transport_allowance'];
                $phn=$row['phone_number'];
                //$transferdate=$row['td'];
                $marriage=$row['marriage'];
                $penstion_id=$row['penstion_id'];
                $phn=$row['phone_number'];
                $total=$row['Total'];
                $es=$row['education_status'];
                $hierd_date=$row['hierd_date'];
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
   margin-left: 400px;
       width: 130px;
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
    margin-top: 30px;

}

/* Style the container */
.container {
  border-radius: 5px;
  background-color: #f2f2f2;
 margin-top: 30px;
  margin-left: 200px;
}

/* Floating column for labels: 25% width */
.col-25 {
  float: left;
  padding-left: -70px;
  width: 40%;
  margin-top: 6px;
  margin-left: 30px;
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
  margin-left:-180px;
  width: 20%;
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
  <div style="margin-left:150px; center;font-size: 30px;  font-family:cursive;"><span style="color:red;">*</span>Transfer Personal Information<span style="color:red;">*</span></div>
   <form role="form" method="post" action="hists.php" autocomplete="off">
 <div style="float: left;margin-top: -10px;width: 60%;">
 <input type="hidden" name="total" value="<?php echo $total;?>">  
   <div class="row">
      <div class="col-25">
        <label>ID:</label>
      </div>
      <div class="col-75">
       <input type="text" readonly name="id" value="<?php echo $zz; ?>">
      </div>
    </div>     
    <div class="row">
      <div class="col-25">
        <label>fullname</label>
      </div>
      <div class="col-75">
       <input type="text" readonly name="fn" value="<?php echo $fullname; ?>">
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <label for="country">Gender</label>
      </div>
      <div class="col-75">
    <input type="text" id="country" readonly name="gender"style="width: 170px;" value="<?php echo $gender;?>"> 
      </div>
    </div> 
    <div class="row">
      <div class="col-25">
        <label for="country">Marriage status</label>
      </div>
      <div class="col-75">
     
  <input type="text" id="country" readonly name="marriage"style="width: 170px;" value="<?php echo $marriage;?>"> 
      </div>
    </div>
     <div class="row">
      <div class="col-25">
        <label for="country">Education_status</label>
      </div>
      <div class="col-75">
  
  <input type="text" id="country" readonly name="es"style="width: 170px;" value="<?php echo $es;?>"> 
      </div>
    </div>
      <div class="row">
      <div class="col-25">
        <label for="country">Birthdate</label>
      </div>
      <div class="col-75">
          <input type="text" id="country"readonly  name="bd"value="<?php echo $bd; ?>">
      </div>
    </div>
       <div class="row">
      <div class="col-25">
        <label for="country">Department</label>
      </div>   <div class="col-75">
              <select name="department"id="country"style="width: 170px;">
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
        <label for="country">position</label>
      </div>
      <div class="col-75"> 
      <select  id="country" name="position"style="width: 170px;">
  <option value="<?php echo $position;?>"><?php echo $position;?></option>
    <option value="Junior">Junior</option>
    <option value="Senior">Senior</option>
    <option value="Manager">Manager</option>
    <option value="Head">Head</option>
     <option value="Head">Expert</option>
   </select>
      </div>
    </div>
     </div>
    <div style="float: right;margin-top: -10px; width:40%;">
       <div class="row">
      <div class="col-26">
        <label>Basic_salary</label>
      </div>
      <div class="col-75">
       <input type="text"   name="bs" value="<?php echo $bs; ?>">
      </div>
      </div>
      <div class="row">
      <div class="col-26">
        <label>Mobile_allowance</label>
      </div>
      <div class="col-75">
       <input type="text"   name="ma" value="<?php echo $ma; ?>">
      </div>
      </div>
       <div class="row">
      <div class="col-26">
        <label>Transport_Allowance</label>
      </div>
      <div class="col-75">
       <input type="text"   name="ta" value="<?php echo $ta; ?>">
      </div>
    </div>
     <div class="row">
      <div class="col-26">
        <label>position_allowance</label>
      </div>
      <div class="col-75">
       <input type="text"   name="pa" value="<?php echo $pa; ?>">
      </div>
    </div>
     <div class="row">
      <div class="col-26">
        <label>House_Allowance</label>
      </div>
      <div class="col-75">
       <input type="text" name="ha" value="<?php echo $ha; ?>">
      </div>
    </div>
      <div class="row">
      <div class="col-26">
        <label style="width: 100px;">Hierd Date</label>
      </div>
         <div class="col-75">
       <input type="date"name="hierd_date" readonly value="<?php echo $hierd_date;?>"style="width: 165px;">
      </div>
      </div>
      <div class="row">
      <div class="col-26">
        <label>phone_number</label>
      </div>
      <div class="col-75">
       <input type="number" readonly name="pn" value="<?php echo $phn; ?>">
      </div>
    </div>
         <div class="row">
      <div class="col-26">
        <label>penstion_id</label>
      </div>
      <div class="col-75">
       <input type="number" readonly name="penstion_id" value="<?php echo $penstion_id; ?>">
      </div>
    </div>
    </div>
  </div>
</div>
<br>
    <button type="submit" name="submit" id="update"style="">Transfer</button> 

  </form>
  <a href="employee.php"style="margin-left: 140px;text-decoration: none;"id="update">Back</a>
</div>
</div>

              
                        