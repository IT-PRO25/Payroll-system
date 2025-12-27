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
	 /*
      function perventBack(){window.history.forward()};
      setTimeout("perventBack()",0);
      window.onunload=function(){null;}
      */

  </script>
  <style type="text/css">
 

  </style>

	</head>
<body style="background-color:#F2F3F4;">
	<h3 style="font-family: cursive;padding-left: 200px;text-align: center;margin-top: 5px;"><center>List of Employee Information</center></h3>
	<div class="col-md-13 well">
		 
			 <form class="" action="importemployee.php" method="post" name="upload_excel" enctype="multipart/form-data" style="margin-top:-60px;">
						<legend style="color: green;font-family: Lucida Handwriting,cursive;">Upload CSV Employee file</legend>
								<input type="file" name="file" id="file" class="input-large" required><br>
								<div style="margin-left: 200px;margin-top: -45px;">
								<button type="submit" id="submit" name="Import" class="" data-loading-text="Loading..."style="color: #D35400;">Upload</button>
							</div>
				</form>
			<!--End of Import file-->
			<?php
			//$date = date('y-m-d');
?>
			<form action="searchbydate.php"method="GET" style="margin-top: -30px;">
				<div style="float:left;margin-left: 300px;">

					<label>From date:</label>
					<input type="date" name="from-date"value="dd-mm-yyyy" >
				</div>
				<div style="float:right;margin-right:610px;margin-top: -4px;">
					<label>To date:</label>
					<input type="date" name="to-date"value="dd-mm-yyyy" >
				</div>

				<div style="margin-right:-250px;float: right;margin-top:-3px;">
					<button type="submit" name="filter"style="font-weight: bold;background-color: orange;font-size: 16px;border-radius: 50px;">Filter</button>
				</div>
			
						</form>
		

			<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal"  style="margin-top:50px;float: left;margin-left: -440px;"><span class="glyphicon glyphicon-plus"></span>Add new  Employee</button>

			<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exportModal"  style="margin-top:50px;float: left;margin-left: -270px;letter-spacing: 1px;"><span class="glyphicon glyphicon-export"></span>Export</button>

			<button type="button" class="btn btn-danger pull-left" data-target="#modal_confirm" data-toggle="modal"style="margin-top:49px;margin-left: -489px;"><span class="glyphicon glyphicon-trash"></span></button>

			<!--Import Employee file -->
				<!--search---->
		 <form method="Post" action='search.php'outocomplete="off">
        <div style="padding-left:983px;margin-top:64px;border-color: red;">
        <input type="text" placeholder="Search data" name="search" style="border: 2px solid black;">
        <button name="submit" style="font-weight: bold;border-radius: 50px;background: orange;">search</button>
</div>
      </form>
      	<button class="btn btn-primary" onclick="printTable();"style="float: right;margin-left: 535px;margin-top: -35px;"><span class="glyphicon glyphicon-print"></span> Print</button>
    <!--end of search-->

         <?php
                $connection = mysqli_connect("localhost","root","");
                $db = mysqli_select_db($connection, 'payroll');
                $sql = "SELECT * FROM employee";
                $result=mysqli_query($connection,$sql);
                $num=mysqli_num_rows($result);
                $num_pages=20;
                $totalpages=ceil($num/$num_pages);
               
                $query = "SELECT * FROM employee";
                $query_run = mysqli_query($connection, $query);

            ?>
                       <table id="pro-table" class="table table-bordered table-gray" cl>
                        <thead>
                        	<div style="background-color:ghostwhite;">
                            <tr class="static">
                                 
        <th >#</th>           
        <th >Emp ID</th>
                                <th col-index = 3>Full Name
                <select class="table-filter" onchange="filter_rows()" style="width:100%;">
                    <option value="all" style="width:100%"> All</option>
                </select>
            </th> 
                              <th col-index = 4>FullName(A)
                <select class="table-filter" onchange="filter_rows()" style="width:100%;">
                    <option value="all" style="width:100%"> All</option>
                </select>
            </th>  
                              <th col-index = 5>Gender
                <select class="table-filter" onchange="filter_rows()" style="width:100%;">
                    <option value="all" style="width:100%"> All</option>
                </select>
            </th>  
            <th scope="col">Martial status</th>
            <th scope="col">Birthdate</th> 
            <th col-index =8> department
                <select class="table-filter" onchange="filter_rows()" style="width:70%;">
                    <option value="all" style="width:70%"> All</option>
                </select>
            </th>   
                <th col-index = 9>position
                <select class="table-filter" onchange="filter_rows()"  style="width:100%">
                    <option value="all"  style="width:100%">All</option>
                </select>
                            </th>
                                <th scope="col"> Hired date </th>
                                <th scope="col"> Gregorian Date </th>
                                <th col-index =12> Education status
                <select class="table-filter" onchange="filter_rows()" style="width:70%;">
                    <option value="all" style="width:70%"> All</option>
                </select>
            </th>
                                <th scope="col"> Basic Salary</th>
                                <th scope="col"> Mobile Allowance </th>
                                <th scope="col"> House Allowance</th>
                                <th scope="col"> position Allowance</th>
                                <th scope="col"> Transport Allowance</th>
                                <th scope="col"> Total Salary</th>
                                <th scope="col"> Phone Number</th>
                                <th scope="col"> Penstion Id</th>
                                <th scope="col"> Gurantie Qnt</th>
                            </tr>
                            
                        </thead>
                        <?php
         if($query_run)
         {
        $count=1;
            while ($row=mysqli_fetch_array($query_run)) {
             $hierd_date_gregorian=$row['hierd_date_gregorian'];
             if($hierd_date_gregorian=='7-8-10'){
             	$hierd_date_gregorian="";
             }
        ?>  
         <tbody>
       <tr>
       <td> <?php echo $count; ?> </td>
         <?php
 $count++; 
          echo '<td  > <a  type="button"  href="employeedetail.php?action=downloads & id='.$row['id'] . '"style="color:#6495ED;">'.$row['id'].'</a> </td>';?>
         <td> <?php echo $row['fullname'] ?> </td>
         <td> <?php echo $row['fullname_amharic'] ?> </td>
         <td> <?php echo $row['gender']; ?> </td>
         <td> <?php echo $row['marriage']; ?> </td>
          <td> <?php echo $row['birthdate']; ?> </td>
         <td> <?php echo $row['department'] ?> </td>
         <td> <?php echo $row['position'] ?> </td>
         <td> <?php echo $row['hierd_date']; ?> </td>
         <td> <?php echo $hierd_date_gregorian; ?> </td>
          <td> <?php echo $row['education_status']; ?> </td>
         <td> <?php echo $row['basic_salary'] ?> </td>
         <td> <?php echo $row['mobile_allowance'] ?> </td>
         <td> <?php echo $row['house_allowance']; ?> </td>
         <td> <?php echo $row['position_allowance']; ?> </td>
         <td> <?php echo $row['transport_allowance']; ?> </td>
            <td> <?php echo $row['Total'] ?> </td>
         <td> <?php echo $row['phone_number']; ?> </td>
         <td> <?php echo $row['penstion_id']; ?> </td>
         <td> <?php echo $row['gurantie_quty']; ?> </td>

     </tr>
    </tbody>
                        <?php 

                    }
                }
                else 
                {
                    echo "No Record Found";
                }
            ?>
                    </table>
                </div>
<script>
            // Get unique values for the desired columns
// {2 : ["M", "F"], 3 : ["RnD", "Engineering", "Design"], 4 : [], 5 : []}
function getUniqueValuesFromColumn() {
var unique_col_values_dict = {}
allFilters = document.querySelectorAll(".table-filter")
allFilters.forEach((filter_i) => {
    col_index = filter_i.parentElement.getAttribute("col-index");
    // alert(col_index)
    const rows = document.querySelectorAll("#pro-table > tbody > tr")
    rows.forEach((row) => {
        cell_value = row.querySelector("td:nth-child("+col_index+")").innerHTML;
        // if the col index is already present in the dict
        if (col_index in unique_col_values_dict) {
            // if the cell value is already present in the array
            if (unique_col_values_dict[col_index].includes(cell_value)) {
                // alert(cell_value + " is already present in the array : " + unique_col_values_dict[col_index])
            } else {
                unique_col_values_dict[col_index].push(cell_value)
                // alert("Array after adding the cell value : " + unique_col_values_dict[col_index])
            }
        } else {
            unique_col_values_dict[col_index] = new Array(cell_value)
        }
    });
});
updateSelectOptions(unique_col_values_dict)

};

// Add <option> tags to the desired columns based on the unique values

function updateSelectOptions(unique_col_values_dict) {
allFilters = document.querySelectorAll(".table-filter")

allFilters.forEach((filter_i) => {
    col_index = filter_i.parentElement.getAttribute('col-index')

    unique_col_values_dict[col_index].forEach((i) => {
        filter_i.innerHTML = filter_i.innerHTML + `\n<option value="${i}">${i}</option>`
    });

});
};


// Create filter_rows() function

// filter_value_dict {2 : Value selected, 4:value, 5: value}
function filter_rows() {
allFilters = document.querySelectorAll(".table-filter")
var filter_value_dict = {}

allFilters.forEach((filter_i) => {
    col_index = filter_i.parentElement.getAttribute('col-index')

    value = filter_i.value
    if (value != "all") {
        filter_value_dict[col_index] = value;
    }
});

var col_cell_value_dict = {};

const rows = document.querySelectorAll("#pro-table tbody tr");
rows.forEach((row) => {
    var display_row = true;

    allFilters.forEach((filter_i) => {
        col_index = filter_i.parentElement.getAttribute('col-index')
        col_cell_value_dict[col_index] = row.querySelector("td:nth-child(" + col_index+ ")").innerHTML
    })
    for (var col_i in filter_value_dict) {
        filter_value = filter_value_dict[col_i]
        row_cell_value = col_cell_value_dict[col_i]
        
        if (row_cell_value.indexOf(filter_value) == -1 && filter_value != "all") {
            display_row = false;
            break;
        }
    }
    if (display_row == true) {
        row.style.display = "table-row"
    } else {
        row.style.display = "none"
    }
})
}
        window.onload = () => {
            console.log(document.querySelector("#pro-table > tbody > tr:nth-child(1) > td:nth-child(2) ").innerHTML);
        };

        getUniqueValuesFromColumn()
        
    </script>

   <!--
<div style="width:70%;">
		<table id="toPrint" class="table table-bordered">
			<thead class="alert-success">
				<tr class="static">
					<th class="id">id <br><input type="checkbox" name="id" checked ></th>
					<th class="fullname">fullname<br><input type="checkbox" name="fullname" checked ></th>
				  <th class="fullname_amharic">fullname(A)<input type="checkbox" name="fullname_amharic" checked ></th>
					<th class="Gender">Gender<input type="checkbox" name="Gender" checked ></th>
					<th class="marriage">Marriage Status<br><input type="checkbox" name="marriage" checked ></th>
					<th class="Birthdate">Birthdate<input type="checkbox" name="Birthdate" checked ></th>
					<th class="department">department<input type="checkbox" name="department" checked ></th>
					<th class="position">position<br><input type="checkbox" name="position" checked ></th>
				  <th class="Hired">Hired date<input type="checkbox" name="Hired" checked ></th>
				  <th class="hierd_gre">Greigorian_Date<input type="checkbox" name="hierd_gre" checked ></th>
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
-->

				<?php
				/*
					include('../database/connection.php');
			
					 
				$select="select*from employee ORDER BY id ASC";
					$res=mysqli_query($db,$select);
					while($fetch = $res->fetch_array()){
						$id=$fetch['id'];
			   echo '<tr>';
				 echo '<td class="id" > <a  type="button"  href="employeedetail.php?action=downloads & id='.$fetch['id'] . '"style="color:#6495ED;">'.$fetch['id'].'</a> </td>';
					echo'<td class="fullname" style="width:12px;">'.$fetch['fullname'].'</td>';
						echo'<td class="fullname_amharic" style="width:12px;">'.$fetch['fullname_amharic'].'</td>';
					echo'<td class="Gender" >'.$fetch['gender'].'</td>';
					echo'<td class="marriage" >'.$fetch['marriage'].'</td>';
					echo'<td class="Birthdate" >'.$fetch['birthdate'].'</td>';
					echo'<td class="department" >'.$fetch['department'].'</td>';
				  echo'<td class="position">'.$fetch['position'].'</td>';
				  echo'<td class="Hired">'.$fetch['hierd_date'].'</td>';
				  echo'<td class="hierd_gre">'.$fetch['hierd_date_gregorian'].'</td>';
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
	
				

					}
					
	*/
				?>


			</tbody>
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
				<input type="date" value="dd-mm-yyyy" name="bd" class="form-control"required style="border: 1px solid black;"/>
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
 var divToPrint=document.getElementById("pro-table");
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
