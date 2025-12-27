<?php
include('../database/connection.php');
include('header.php');
?>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css"/>
	<h4 style="margin-left: 650px;font-family: cursive;font-weight: bold;">Department Transfer</h4>
	<br>


		<form action="dep_trans searchbydate.php"method="GET" style="margin-top: -30px;">
				<div style="float:left;margin-left: 50px;">

					<label><span style="color: red;">*</span>From date<span style="color: red;">*</span>:</label>
					<input type="date" name="from-date"value="DD-MM-YYYY" >
				</div>

				<div style="float:right;margin-right:900px;margin-top: -20px;">
					<label><span style="color: red;">*</span>To date<span style="color: red;">*</span>:</label>
					<input type="date" name="to-date"value="DD-MM-YYYY" >
				</div>

				<div style="margin-right:-250px;float: right;margin-top:-19px;">
					<button type="submit" name="filter"style="font-weight: bold;background-color: orange;font-size: 16px;border-radius: 50px;">Filter</button>
				</div>
			
						</form>

<div style="margin-left: 1010px;margin-top: 10px;" >
	<form method="post" action="departmenttransfersearch.php">
		<input type="text" name="search"placeholder="Search data" style="border:1px solid black;">
		<button type="submit" name="submit" style="border-radius: 50px;font-weight: bold;font-size: 17px;background: orange;">Search</button>
	</form>
</div>


		<button class="btn btn-primary" onclick="printTable();"style="float: right;margin-left: 300px;margin-top: -35px;"><span class="glyphicon glyphicon-print"></span> Print</button>
			
<table class="table table-bordered" id="toPrint" >
<thead class="alert-success">
	<tr class="static">
		<th>#</th>
<th>Emp ID</th>
<th>fullname</th>
<th>Department</th>
<th>Transferd Dep</th>
<th> Transferd date</th>
	</tr>
</thead>
	<tbody>
	<?php
	$select="select*from dep_transfer";
	$result=mysqli_query($db,$select);
	//$row=mysqli_fetch_array($result);
	$cc=1;
	 while($row=$result->fetch_array()) {
	 	if($row['transferd_dep']>0)
	 	{
		echo'<tr>';
		echo'<tbody>';
		echo'<td>'.$cc.'</td>';
	echo'<td>'.$row['id'].'</td>';
	echo'<td>'.$row['fullname'].'</td>';
	echo'<td>'.$row['department'].'</td>';
	echo'<td>'.$row['transferd_dep'].'</td>';
	echo'<td>'.$row['date'].'</td>';
	echo'</tbody>';
	echo'</tr>';
	$cc++;
}
	}
	?>
</tbody>
</table>
 
<script src="js/jquery-3.2.1.min.js"></script>
<script src="js/bootstrap.js"></script>
 <script>   
 function printTable(){
 var divToPrint=document.getElementById("toPrint");
 divToPrint.setAttribute('border', '1px');
 divToPrint.setAttribute('cellpadding', '5');
 newWin= window.open("");
 newWin.document.write("<h3 style='padding-left:10px;color:green;'>SUPER DOUBLE 'T' GENERAL TRADING PLC.</h3>");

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
