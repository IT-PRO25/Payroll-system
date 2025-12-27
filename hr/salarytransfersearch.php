<?php
include('../database/connection.php');
include('header.php');
?>
	<link rel="stylesheet" type="text/css" href="css/bootstrap.css"/>
	<h4 style="font-family: cursive;text-align: center; font-weight: bold;">Salary Increament</h4>
	<br>
		<button class="btn btn-primary" onclick="printTable();"style="float: right;"><span class="glyphicon glyphicon-print"></span> Print</button>
			<div style="margin-left: 1010px;margin-top: 7px;">
	<form method="post" action="salarytransfersearch.php">
		<input type="text" name="search"placeholder="Search data" style="border:1px solid black;">
		<button type="submit" name="submit" style="border-radius: 50px;font-weight: bold;font-size: 17px;background: orange;">Search</button>
	</form>
</div>
<table class="table table-bordered" id="toPrint">
<thead class="alert-success">
	<tr class="static">
		<th>#</th>
<th>Emp ID</th>
<th>fullname</th>
<th>Department</th>
<th>Salary</th>
<th>Transferd salary</th>
<th>Transferd date</th>
	</tr>
</thead>
	<tbody>
	<?php
	include('../database/connection.php');
	if(isset($_POST['submit'])){
		$search=$_POST['search'];
		$cc=1;
		$count=0;
	$query = $db->query("SELECT * FROM salary_transfer WHERE (id LIKE'%$search%') || (fullname LIKE '%$search%') || (department LIKE '%$search%')||(date ='$search')ORDER BY id asc");
	//$result=mysqli_query($db,$select);
	//$row=mysqli_fetch_array($result);
	 while($row=$query->fetch_array()) {
	 	if($row['transferd_salary']){
	 			$count++;
		echo'<tr>';
		echo'<tbody>';
		echo'<td>'.$cc.'</td>';
	echo'<td>'.$row['id'].'</td>';
	echo'<td>'.$row['fullname'].'</td>';
	echo'<td>'.$row['department'].'</td>';
	echo'<td>'.$row['salary'].'</td>';
	echo'<td>'.$row['transferd_salary'].'</td>';
	echo'<td>'.$row['date'].'</td>';
	echo'</tbody>';
	echo'</tr>';
	$cc++;
}}
	}
	?>
	<div style="border:1px solid black;border-radius:30%;height: 50px;width: 50px;margin: auto;margin-top:-51px;margin-left: 640px;">
  <div style="margin-top: 15px;text-align: center;font-weight: bold;">
<?php
 echo $count;
?>
</div>
</div>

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