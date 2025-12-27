<?php

  session_start();
include("../connection.php");
if(isset($_SESSION['username'])){
   $user=$_SESSION['username'];
}


  ?>
<!DOCTYPE html>
<?php
	require '../connection.php';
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
	<img src="../logo.jfif"style="height: 50px;width: 80px;padding-left: 370px;background: yellow;">
	<h2 style="text-align: center;">Super Double "T" General Trading P.L.C</h2>
	<br /> <br /> <br /> <br />
	<b style="color:blue;">Date Prepared:</b>
	<?php
		$date = date("Y-m-d", strtotime("-6 HOURS"));
		echo $date;
	?>
	<br /><br />
	<table class="table table-striped">
		<thead>
			<tr>
					<th>id</th>
					<th>fullname</th>
					<th>Gender</th>
					<th>department</th>
					<th>position</th>
					<th>basic salary</th>
					<th>mobile allowance</th>
					<th>transpor allowance</th>
					<th>posititon allowance</th>
					<th>House Allowance</th>
					<th>Total Salary</th>
					<th>phone</th>
					<th>Employee file</th>
					<th>Guarantie file</th>
			</tr>
		</thead>
		<tbody>
			<?php
				require '../connection.php';
				
				$query = $db->query("SELECT * FROM `images`");
				while($fetch = $query->fetch_array()){
					$bs=$fetch['basic_salary'] ;
					$ma=$fetch['mobile_allowance'];
					$ta=$fetch['transport_allowance'];
					$pa=$fetch['position_allowance'];
					$ha=$fetch['house_allowance'];

					$total_salary=$bs+$ma+$ta+$pa+$ha;
					
			?>
			
			<tr>
				<td style="text-align:center;"><?php echo $fetch['id']?></td>
				<td style="text-align:center;"><?php echo $fetch['fullname']?></td>
				<td style="text-align:center;"><?php echo $fetch['gender']?></td>
				<td style="text-align:center;"><?php echo $fetch['department']?></td>
				<td style="text-align:center;"><?php echo $fetch['position']?></td>
				<td style="text-align:center;"><?php echo $fetch['basic_salary']?></td>
				<td style="text-align:center;"><?php echo $fetch['mobile_allowance']?></td>
				<td style="text-align:center;"><?php echo $fetch['transport_allowance']?></td>
				<td style="text-align:center;"><?php echo $fetch['position_allowance']?></td>
				<td style="text-align:center;"><?php echo $fetch['house_allowance']?></td>
				<td style="text-align:center;"><?php echo $fetch['total_salary']?></td>
				<td style="text-align:center;"><?php echo $fetch['phone_number']?></td>
				<td style="text-align:center;"><?php echo $fetch['Employee_file']?></td>
				<td style="text-align:center;"><?php echo $fetch['g_file']?></td>
			</tr>
			
			<?php
				}
			?>
		</tbody>

	</table>
	<center><button id="PrintButton" onclick="PrintPage()">Print</button></center>
	<div style="float:left;">
	<h3>prepared by: <?php echo'Ato',",",$_SESSION['username']?></h3>
	<h3>Signature:------------</h3>
</div>
<div style="float:right;">
	<h3>Checked by:------------</h3>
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


