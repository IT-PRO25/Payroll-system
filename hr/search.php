<?php

  //session_start(); //session_start() :-this is not required becoase the session is already actine with in header on belowe include 
include("../database/connection.php");
include("save_query.php");
include('header.php');
//include '../New folder/filesLogic.php';
  ?>
<!DOCTYPE html>
<html lang="en">
	<head>
    <!-- Bootstrap CDN -->

		 <title>Hr system</title>
   <link rel="icon" type="images/x-icon" href="../logo.jfif" />
		<meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1"/>
		<link rel="stylesheet" type="text/css" href="css/bootstrap.css"/>
		<!--this pervents see back page-->
	
		<script type="text/javascript">
	
      function perventBack(){window.history.forward()};
      setTimeout("perventBack()",0);
      window.onunload=function(){null;}

  </script>

	</head>
	<h2 style="font-family: Garamond;padding-left: 260px;text-align: center;margin-top: 5px;"><center><b><span style="color:red;font-size: 25px;">*</span>List of Employee Information<span style="color:red;font-size: 25px;">*</span></b></center></h2>
<body style="background-color:#F2F3F4;">
	<div class="col-md-13 well">
		<!--search---->
		 <div style="margin-left:993px;margin-top:30px;">
		 <form method="Post" action='search.php'outocomplete="off">
 <input type="text" placeholder="Search data" name="search" style="border: 2px solid black;border-bottom: 2px solid black;">
        <button name="submit" style="font-weight: bold;border-radius: 50px;background: orange;">search</button>
      </form>
      </div>
    <!--end of search-->
			<form class="" action="importemployee.php" method="post" name="upload_excel" enctype="multipart/form-data" style="margin-top:-130px;">
						<legend style="color: green;margin-top: 3px;">Upload CSV Employee file</legend>
								<input type="file" name="file" id="file" class="input-large" required ><br>
								<div style="margin-left: 200px;margin-top: -45px;">
								<button type="submit" id="submit" name="Import" class="" data-loading-text="Loading..."style="color: orange;">Upload</button>
							</div>
				</form>
			<!--End of Import file-->
			<br>
			<button class="btn btn-primary" onclick="printTable();"style="float: right;"><span class="glyphicon glyphicon-print"></span> Print</button>
			<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal" style="margin-left:10px;"><span class="glyphicon glyphicon-plus"></span>Add new  Employee</button>

			<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exportModal" style="margin-left:10px;letter-spacing: 1px;"><span class="glyphicon glyphicon-export"></span>Export</button>

			<button type="button" class="btn btn-danger pull-left" data-target="#modal_confirm" data-toggle="modal"><span class="glyphicon glyphicon-trash"></span></button>
			<!--Import Employee file -->
<div style="width:70%;">
		<table id="toPrint" class="table table-bordered">
			<thead class="alert-success">
					<tr class="static">
						<th>#</th>
					<th class="id">Emp ID <br><input type="checkbox" name="id" checked ></th>
					<th class="fullname">fullname<br><input type="checkbox" name="fullname" checked ></th>
					<th class="fullname_amharic">Amharic Fullname<input type="checkbox" name="fullname_amharic" checked ></th>
					<th class="Gender">Gender<input type="checkbox" name="Gender" checked ></th>
					<th class="marriage">Marriage Status<br><input type="checkbox" name="marriage" checked ></th>
					<th class="Birthdate">Birthdate<input type="checkbox" name="Birthdate" checked ></th>
					<th class="department">department<input type="checkbox" name="department" checked ></th>
					<th class="position">position<br><input type="checkbox" name="position" checked ></th>
				  <th class="Hired">Hired date<input type="checkbox" name="Hired" checked ></th>
				  <th class="hierd_gre">By_Gregorian<input type="checkbox" name="hierd_gre" checked ></th>
					<th class="Education">Education status<br><input type="checkbox" name="Education" checked ></th>
					<th class="basic_salary">basic salary<br><input type="checkbox" name="basic_salary" checked ></th>
					<th class="mobile_Allownace">mobile Allowance<input type="checkbox" name="mobile_Allownace" checked ></th>
					<th class="House_Allowance">House Allowance<input type="checkbox" name="House_Allowance" checked ></th>
				<th class="position_Allowance">position allowance<input type="checkbox" name="position_Allowance" checked ></th>
					<th class="Transport_Allownace">Transport Allowance<input type="checkbox" name="Transport_Allownace" checked ></th>
					<th class="total">Total Salary<br><input type="checkbox" name="total" checked ></th>
					<th class="phone_number">phone number<br><input type="checkbox" name="phone_number" checked ></th>
				  <th class="pension">pension_id<input type="checkbox" name="pension" checked ></th>
					<th class="gur">grantie Qnt<br><input type="checkbox" name="gur" checked ></th>
				</tr>
			</thead>
			<tbody style="background-color:#fff;">

				<?php
					include('../database/connection.php');
					if(isset($_POST['submit'])){
					$search = $_POST['search'];
					 $count=0;
					
						$query = $db->query("SELECT * FROM employee WHERE (id LIKE'%$search%') || (fullname LIKE '%$search%') || (gender LIKE '%$search%') || (department LIKE '%$search%') || (position LIKE '%$search%') || (marriage LIKE '%$search%') || (mobile_allowance LIKE '%$search%')||(hierd_date LIKE '%$search%')ORDER BY id asc");
					//$res=mysqli_query($db,$select);
						$cc=1;
					while($fetch = $query->fetch_array()){
						$hierd_date_gregorian=$fetch['hierd_date_gregorian'];
             if($hierd_date_gregorian=='7-8-10'){
             	$hierd_date_gregorian="";
             }
			    echo '<tr>';
			    echo'<td>'.$cc.'</td>';
				 echo '<td class="id" > <a  type="button"  href="employeedetail.php?action=downloads & id='.$fetch['id'] . '"style="color:#6495ED;">'.$fetch['id'].'</a> </td>';
					echo'<td class="fullname" style="width:12px;">'.$fetch['fullname'].'</td>';
						echo'<td class="fullname_amharic" style="width:12px;">'.$fetch['fullname_amharic'].'</td>';
					echo'<td class="Gender" >'.$fetch['gender'].'</td>';
					echo'<td class="marriage" >'.$fetch['marriage'].'</td>';
					echo'<td class="Birthdate" >'.$fetch['birthdate'].'</td>';
					echo'<td class="department" >'.$fetch['department'].'</td>';
				  echo'<td class="position">'.$fetch['position'].'</td>';
				  echo'<td class="Hired">'.$fetch['hierd_date'].'</td>';
				  echo'<td class="hierd_gre">'.$hierd_date_gregorian.'</td>';
				  echo'<td class="Education">'.$fetch['education_status'].'</td>';
					echo'<td class="basic_salary">'.$fetch['basic_salary'].'</td>';
					echo'<td class="mobile_Allownace">'.$fetch['mobile_allowance'].'</td>';
					echo'<td class="House_Allowance">'.$fetch['house_allowance'].'</td>';
					echo'<td class="position_Allowance">'.$fetch['position_allowance'].'</td>';
					echo'<td class="Transport_Allownace">'.$fetch['transport_allowance'].'</td>';
					echo'<td class="total">'.$fetch['Total'].'</td>';
					echo'<td class="phone_number">'.$fetch['phone_number'].'</td>';
					echo'<td class="pension">'.$fetch['penstion_id'].'</td>';
					echo'<td class="gur">'.$fetch['gurantie_quty'].'</td>';
	         $cc++;
					$count++;
		
				

					}
				
					
	}
				?>


			</tbody>
			<div style="border:1px solid black;border-radius:30%;height: 50px;width: 50px;margin: auto;margin-top: -60px;margin-left: 340px;">
  <div style="margin-top: 15px;text-align: center;font-weight: bold;">
<?php
 echo $count;
?>
</div>
</div>
		</table>
	</div>
	</div>
	<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

		<div class="modal-dialog" role="document" style="height:800px;width: 640px;">
			<form action="save_query.php" method="POST" enctype="multipart/form-data"autocomplete="off">
				<div class="modal-content">
					<div class="modal-body">
	<h3 style="padding-left:80px;font-size: 22px;color: black;font-family: Garamond;"><b><span style="color:red;">*</span>Register New Employee_Information <span style="color:red;">*</span></b></h3>
						<div class=""></div>
						<div class="">
							<div style="float: left;">
							<div class="form-group">
								<label><span style="color:red;">*</span>Personnel Id<span style="color:green;">*</span></label>
								<input type="text" name="id" class="form-control" required style="border: 1px solid black;">
							</div>
							<div class="form-group">
						<label><span style="color:red;">*</span>fullname<span style="color:green;">*</span></label>
								<input type="text" name="fn"class="form-control"required style="border: 1px solid black;"/>
							</div>
								<div class="form-group">
						<label><span style="color:red;">*</span>ሙሉ ስም<span style="color:green;">*</span></label>
								<input type="text" name="fullname_amharic"class="form-control"required style="border: 1px solid black;"/>
							</div>
							<div class="form-group">
				<label><span style="color:red;">*</span>Gender<span style="color:green;">*</span></label>
						<select name="Gender"class="form-control"required style="border: 1px solid black;">
					   <option value=""Hidden>Select-Gender</option>
             <option value="male">Male</option>
             <option value="female">Female</option>
   </select>
                <br>
 							<div class="form-group">
			<label><span style="color:red;">*</span>marriage Status<span style="color:green;">*</span></label>
						<select name="marriage"class="form-control"required style="border: 1px solid black;">
					   <option value=""Hidden>Select-marriage Status</option>
             <option value="single">single</option>
             <option value="married">married</option>
   </select>
 </div>
   	<div class="form-group">
		<label><span style="color:red;">*</span>Birthdate<span style="color:green;">*</span></label>
								<input type="date" value="2023-06-01" name="bd" class="form-control"required style="border: 1px solid black;"/>
							</div>
							</div>
							 
							<div class="form-group">
					<label><span style="color:red;">*</span>Department<span style="color:green;">*</span></label>
							<select name="department"class="form-control"required style="border: 1px solid black;">
					  <option value=""Hidden>Select- Department</option>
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
              <option value="Human resource">Human resource(HR)</option>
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
							
			<div class="form-group">
	<label><span style="color:red;">*</span>position<span style="color:green;">*</span></label>
		<select name="position" class="form-control"required style="border: 1px solid black;">
			<option value=""Hidden>select-position</option>
    <option value="Junior">Junior</option>
    <option value="Senior">Senior</option>
    <option value="Manager">Manager</option>
    <option value="Head">Head</option>
     <option value="Expert">Expert</option>
   </select>
		</div>
		<div >

			<label><span style="color:red;">*</span>Hierd_Date<span style="color:green;">*</span></label>
				 <div style="width:50%;">
		<select name="yy" class="form-control"required style="border: 1px solid black;margin-left: 10px;">
			<?php

for($i=1900; $i<=2100;$i++){
	//$res=i++;
			?>
    <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
  <?php } ?>
   </select>

							</div>
							<div style="margin-top:-35px;margin-left: 70px;width: 33%;margin-left: 70px;">
									<select name="mm" class="form-control"required style="border: 1px solid black;">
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
		<div style="margin-top:-35px;float:right; width:35%;margin-right: 0px;margin-left: 50px;">
			<select name="dd" class="form-control"required style="border: 1px solid black;">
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
								<div class="form-group">
<label><span style="color:red;">*</span>Education status<span style="color:green;">*</span></label>
		<select name="es" class="form-control"required style="border: 1px solid black;">
			<option value=""Hidden>select-Education status</option>
    <option value="PHD">PHD</option>
    <option value="master">master</option>
    <option value="degree">degree</option>
    <option value="diploma">diploma</option>
     <option value="10+">10+</option>
   </select>
		</div>
								
								</div>
					<div style="float: right;">

										<div class="form-group">
			<label><span style="color:red;">*</span>basic_salary<span style="color:green;">*</span></label>
								<input type="number" name="bs" class="form-control"required style="border: 1px solid black;" min="1000" />
							</div>

						<div class="form-group">
		<label><span style="color:red;">*</span>mobile_Allownace<span style="color:green;">*</span></label>
								<input type="number" name="ma" class="form-control" value="0"  required style="border: 1px solid black;"/>
							</div>
								<div class="form-group">
		<label><span style="color:red;">*</span>House_Allowance<span style="color:green;">*</span></label>
								<input type="number" name="ha" class="form-control"value="0"min="0"required style="border: 1px solid black;"/>
							</div>
								<div class="form-group">
	<label><span style="color:red;">*</span>position_Allowance<span style="color:green;">*</span></label>
								<input type="number" name="pa" class="form-control"value="0"min="0"required style="border: 1px solid black;"/>
							</div>
								<div class="form-group">
<label><span style="color:red;">*</span>Transport_Allownace<span style="color:green;">*</span></label>
								<input type="number" name="ta" class="form-control"value="0"min="0"required style="border: 1px solid black;"/>
							</div>
								<div class="form-group">
								<label>phone_number</label>
								<input type="number" name="pn" class="" placeholder="+251"  required disabled style="font-weight:bold;border: 1px solid black;"/>
								<div style="margin-top:-28px;margin-left: 150px;">
								<input type="number" name="pn" class="" prequired width="3%;"/>
								</div>
							</div>
									<div class="form-group">
		<label><span style="color:red;">*</span>pension <u>id</u><span style="color:green;">*</span></label>
								<input type="number" name="penstion_no" class="form-control"placeholder="pension id" style="border: 1px solid black;"/>
							</div>
								<div class="form-group">
<input type="number" value="<?php echo $sum;?>" hidden style="border: 1px solid black;"/><br>
</div>
							<div class="form-group" style="margin-top:-30px;">
<label><span style="color:red;">*</span>Upload_employee_file<span style="color:green;">*</span><h6 style="color:red;float: right;">(Optional)</h6></label>
 <input type="file" name="myfile" class="form-control" style="border: 1px solid black;">
</div>
							<div class="form-group">
<label><span style="color:red;">*</span>Upload_guarntie_file<span style="color:green;">*</span><h6 style="color:red;float: right;">(Optional)</h6></label>
 <input type="file" name="file2" class="form-control" style="border: 1px solid black;">
</div>
							<div class="form-group">
<label><span style="color:red;">*</span>Employee photo<span style="color:green;">*</span><h6 style="color:red;float: right;">(Optional)</h6></label>
 <input type="file" name="photo" class="form-control" style="border: 1px solid black;">
</div>
</div>
						</div>
						</div>
			
					<div style="clear:both;" ></div>
					<div class="modal-footer">
						<button name="save" class="btn btn-primary"><span class="glyphicon glyphicon-save"></span> Submit</button>
							<button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> Close</button>
					</div>
							</div>
				</div>
			</form>
		</div>
	</div>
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
					<button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
					<a type="button" class="btn btn-success" href="deleteallemployee.php">Yes</a>
				</div>
			</div>
		</div>
	</div>
<!--End of Delete confirmation-->


	<!--start of Export confirmation-->
			<div class="modal fade" id="exportModal" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
				</div>
				<div class="modal-body">
					<center><h4>Are You Sure to  Export Employee data?</h4></center>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
					<a type="button" class="btn btn-success" href="export.php">Yes</a>
				</div>
			</div>
		</div>
	</div>
	<!--End of Export confirmation-->
	<script src="js/jquery-3.2.1.min.js"></script>
<script src="js/bootstrap.js"></script>

 <script>   
 function printTable(){
 var divToPrint=document.getElementById("toPrint");
 divToPrint.setAttribute('border', '1px');
 divToPrint.setAttribute('cellpadding', '5');
 newWin= window.open("");
 newWin.document.write("<h3 style='padding-left:400px;color:green;'>SUPER DOUBLE 'T' GENERAL TRADING PLC.</h3>");

 newWin.document.write(divToPrint.outerHTML);
  newWin.document.write("<h3 style='padding-bottom:-100px;'>Prepared By:<?php echo $_SESSION['username']?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Approved by:<?php echo'Zelalem(HR)';?></h3>");
    newWin.document.write("<h3 style='padding-bottom:-100px;'>Signature:____________&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signature:____________</h3>");
 newWin.print();
 newWin.close();
 }

 $('btnprint').on('click',function(){
 printData();
 })
 </script>
 <script type="text/javascript">
 	$("input:checkbox:not(:checked)").each(function() {
    var column = "table ." + $(this).attr("name");
    $(column).hide();
});

$("input:checkbox").click(function(){
    var column = "table ." + $(this).attr("name");
    $(column).toggle();
});
 </script>