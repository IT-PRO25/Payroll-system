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
	<table class="table table-striped">
		<thead>
			<tr>
					<th>id</th>
					<th>fullname</th>
					<th>Gender</th>
					<th>preivous department</th>
					<th>preivous position</th>
					<th>new department</th>
					<th>new position</th>
					<th>Updated Date</th>
			</tr>
		</thead>
		<tbody>
			<?php
				require '../database/connection.php';
				
				$query = $db->query("SELECT * FROM `history`");
				while($fetch = $query->fetch_array()){
			
			?>
			
			<tr>
				<td style="text-align:center;"><?php echo $fetch['id']?></td>
				<td style="text-align:center;"><?php echo $fetch['fullname']?></td>
				<td style="text-align:center;"><?php echo $fetch['gender']?></td>
				<td style="text-align:center;"><?php echo $fetch['department']?></td>
				<td style="text-align:center;"><?php echo $fetch['position']?></td>
				<td style="text-align:center;"><?php echo $fetch['new_dep']?></td>
				<td style="text-align:center;"><?php echo $fetch['new_posi']?></td>
				<td style="text-align:center;"><?php echo $fetch['date']?></td>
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
	<h3>Checked by:<?php echo'Zelalem';?></h3>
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


