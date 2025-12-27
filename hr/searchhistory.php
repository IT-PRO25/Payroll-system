<?php

  //session_start() :-this is not required becoase the session is already actine with in header on belowe include 
include("../database/connection.php");
include("save_query.php");
include('header.php');
  ?>
<!DOCTYPE html>
<html lang="en">
	<head>
		 <title>Hr system</title>
   <link rel="icon" type="images/x-icon" href="../logo.jfif" />
		<meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1"/>
		<link rel="stylesheet" type="text/css" href="css/bootstrap.css"/>
		  <script type="text/javascript">
      /*
      function perventBack(){window.history.forward()};
      setTimeout("perventBack()",0);
      window.onunload=function(){null;}
      */
  </script>

    <style type="text/css" media="print">
    @page 
    {
        size: auto;   /* auto is the initial value */
        margin: 0mm;  /* this affects the margin in the printer settings */
    }
</style>
	</head>
<body style="background-color:#F2F3F4;">
	<div class="col-md-12 well">
		<!--search---->
		 <form method="Post" action='history.php'>
        <div style="padding-left:300px;float:right;margin-top:-12px;margin-right:100px;">
        <input type="text" placeholder="Search data" name="search" style="border:1px solid black;font-weight: bold;">
        <button name="submit"style="border-radius:50px;font-weight: bold;font-size: 16px;background: orange;">search</button>
</div>
      </form>
    <!--end of search-->
	<h2 style="font-family: Garamond;padding-left: -200px;margin-top: -45px;"><center><b>Employee History </b></center></h2>
		
			<button class="btn btn-primary" onclick="printTable();"style="float: right;margin-top: -20px;margin-right:-660px;"><span class="glyphicon glyphicon-print"></span> Print</button>
			<button type="button" class="btn btn-danger pull-left" data-target="#modal_confirm" data-toggle="modal" style="margin-top: -22px;"><span class="glyphicon glyphicon-trash"></span> Delete All</button>
		<table id="toPrint"class="table table-bordered"style="">
			<thead class="alert-success">
				<tr class="static">
					<th>id</th>
					<th>fullname</th>
					<th>Gender</th>
					<th>Marriage Status</th>
					<th>Birthdate</th>
					<th>department</th>
					<th>position</th>
				  <th>Hired date</th>
				  <th>Greigorian Date</th>
					<th>Education status</th>
					<th>basic salary</th>
					<th>mobile Allowance</th>
					<th>House Allowance</th>
				  <th>posititon allowance</th>
					<th>Transpor Allowancce</th>
					<th>Total Salary</th>
					<th>phone number</th>
				<th>pension id</th>
					<th style="text-align: center;">Status</th>

				</tr>
			</thead>
			<tbody style="background-color:#fff;">
				<?php
					include('../database/connection.php');
					
					if(isset($_POST['submit'])){
					$search = $_POST['search'];
					$count=0;
					$query = $db->query("SELECT * FROM employee_history WHERE (id='$search') || (fullname LIKE '%$search%') || (gender LIKE '%$search%') || (department LIKE '%$search%') || (position LIKE '%$search%') || (marriage LIKE '%$search%') || (mobile_allowance LIKE '%$search%') ");
					while($fetch = $query->fetch_array()){
						$count++;
			  echo '<tr>';
				 echo '<td> <a  type="button"  href="filerecovery.php?action=filerecovery & id='.$fetch['id'] . '"style="color:#6495ED;">'.$fetch['id'].'</a> </td>';
					echo'<td>'.$fetch['fullname'].'</td>';
					echo'<td>'.$fetch['gender'].'</td>';
					echo'<td>'.$fetch['marriage'].'</td>';
					echo'<td>'.$fetch['birthdate'].'</td>';
					echo'<td>'.$fetch['department'].'</td>';
				  echo'<td>'.$fetch['position'].'</td>';
				  echo'<td>'.$fetch['hierd_date'].'</td>';
				   echo'<td>'.$fetch['hierd_date_gregorian'].'</td>';
				  echo'<td>'.$fetch['education_status'].'</td>';
					echo'<td>'.$fetch['basic_salary'].'</td>';
					echo'<td>'.$fetch['mobile_allowance'].'</td>';
					echo'<td>'.$fetch['transport_allowance'].'</td>';
					echo'<td>'.$fetch['position_allowance'].'</td>';
					echo'<td>'.$fetch['house_allowance'].'</td>';
					echo'<td>'.$fetch['total_salary'].'</td>';
					echo'<td>'.$fetch['phone_number'].'</td>';
					echo'<td>'.$fetch['penstion_id'].'</td>';
				    echo'<td>'.$fetch['status'].'</td>';
      //echo'<td>'.$fetch($file['downloads'].'</td>';
				   //echo'<td>';
                            echo '</tr> ';
				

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
					<a type="button" class="btn btn-success" href="deleteallhistory.php">Yes</a>
				</div>
			</div>
		</div>
	</div>
<!--End of Delete confirmation-->