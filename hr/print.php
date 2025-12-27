<?php

  session_start();
include("../database/connection.php");
?>
<!DOCTYPE html>
<?php
	require '../database/connection.php';
?>
<html lang="en">
	<head>
		<style>	
		.table {
			width: 100%;
			margin-bottom: 20px;
		}	
		
		.table-striped tbody > tr:nth-child(odd) > td,
		.table-striped tbody > tr:nth-child(odd) > th {
			background-color: #f9f9f9;
		}
		
		@media print{
			#print {
				display:none;
			}
		}
		@media print {
			#PrintButton {
				display: none;
			}
		}
		
		@page {
			size: auto;   /* auto is the initial value */
			margin: 0;  /* this affects the margin in the printer settings */
		}
	</style>
	</head>
<body>
	<img src="../image/logo.jfif"style="height: 50px;width: 80px;padding-left: 370px;background: yellow;">
	<h2 style="text-align: center;">Super Double "T" General Trading P.L.C</h2>
	<br /> <br /> <br /> <br />
	<b style="color:blue;">Date Prepared:</b>
	<?php
		$date = date("Y-m-d", strtotime("-6 HOURS"));
		echo $date;
	?>
	<br /><br />
	<table class="table table-striped" border="1">
		<thead>
			<tr>
					<th>id</th>
					<th>fullname</th>
					<th>Gender</th>
					<th>Marriage status</th>
					<th>Birthdate</th>
					<th>department</th>
					<th>position</th>
					<th>Education status</th>
					<th>Hierd date</th>
					<th>basic salary</th>
					<th>mobile allowance</th>
					<th>House Allowance</th>
					<th>posititon allowance</th>
					<th>transpor allowance</th>
					<th>Total Salary</th>
					<th>phone number</th>
					<th>penstion id</th>
				
			</tr>
		</thead>
		<tbody>
			<?php
				require '../database/connection.php';
				
				$query = $db->query("SELECT * FROM `employee`");
				while($fetch = $query->fetch_array()){
					$bs=$fetch['basic_salary'] ;
					$ma=$fetch['mobile_allowance'];
					$ta=$fetch['transport_allowance'];
					$pa=$fetch['position_allowance'];
					$ha=$fetch['house_allowance'];
					$total_salary=(int)$bs+(int)$ma+(int)$ta+(int)$pa+(int)$ha;
					//$count=0;
					//if($fetch['Employee_file'])
					//{
					 //++$count;
					//}
					
			?>
			
			<tr>
				<td style="text-align:center;"><?php echo $fetch['id']?></td>
				<td style="text-align:center;"><?php echo $fetch['fullname']?></td>
				<td style="text-align:center;"><?php echo $fetch['gender']?></td>
					<td style="text-align:center;"><?php echo $fetch['marriage']?></td>
				<td style="text-align:center;"><?php echo $fetch['birthdate']?></td>
				<td style="text-align:center;"><?php echo $fetch['department']?></td>
				<td style="text-align:center;"><?php echo $fetch['position']?></td>
					<td style="text-align:center;"><?php echo $fetch['education_status']?></td>
					<td style="text-align:center;"><?php echo $fetch['hierd_date']?></td>
				<td style="text-align:center;"><?php echo $fetch['basic_salary']?></td>
				<td style="text-align:center;"><?php echo $fetch['mobile_allowance']?></td>
				<td style="text-align:center;"><?php echo $fetch['house_allowance']?></td>
				<td style="text-align:center;"><?php echo $fetch['position_allowance']?></td>
				<td style="text-align:center;"><?php echo $fetch['transport_allowance']?></td>
				<td style="text-align:center;"><?php echo $total_salary?></td>
				<td style="text-align:center;"><?php echo $fetch['phone_number']?></td>
				<td style="text-align:center;"><?php echo $fetch['penstion_id']?></td>

			</tr>
			
			<?php
				}
			?>
		</tbody>

	</table>
	<center><button id="PrintButton" onclick="PrintPage()">Print</button></center>
	<div style="float:left;">
	<h3>prepared by: <?php echo $_SESSION['username']?></h3>
	<h3>Signature:------------</h3>
</div>
<div style="float:right;">
	<h3>Checked by:<?php echo'Zelalem(HR)';?></h3>
	<h3>Signature:------------</h3>
</div>


</body>
<script type="text/javascript">
	function PrintPage() {
		window.print();
	}
	document.loaded = function(){
		
	}
	window.addEventListener('DOMContentLoaded', (event) => {
   		PrintPage()
		setTimeout(function(){ window.close() },750)
	});
</script>
</html>


