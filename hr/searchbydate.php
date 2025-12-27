
<?php
include('../database/connection.php');
include('header.php');
?>
  <style type="text/css">
  	.static{
  top:0;
   position: sticky;
   background:#ABEBC6;
   color: black;
}

  </style>
		<link rel="stylesheet" type="text/css" href="css/bootstrap.css"/>
	</head>
<body style="background-color:#F2F3F4;">
	<h3 style="font-family: cursive;padding-left: 220px;text-align: center;margin-top: 5px;"><center><span style="color:red;">*</span>List of Employee Information<span style="color:red;">*</span></center></h3>
	<div class="col-md-13 well">
		 
			<!--End of Import file-->
			<?php
			$date = date('y-m-d');

?>
			<form action="searchbydate.php"method="GET" style="margin-top: -30px;">
				<div style="float:left;margin-left: 3px;margin-top: -20px;">

					<label>From date:</label>
					<input type="date" name="from-date"value="<?php echo $fromdate; ?>" >
				</div>
				<div style="float:right;margin-right:820px;margin-top: -20px;">
					<label style="">To date:</label>&nbsp;&nbsp;
					<input type="date" name="to-date"value="<?php echo $todate; ?>">
				</div>
			<div style="margin-right:-252px;float: right;margin-top:-20px;">
					<button type="submit" name="filter"style="border-radius: 50px;background: orange;font-size: 17px;font-weight: bold;">Filter</button>
				</div>
			
						</form>

	<button class="btn btn-primary" onclick="printTable();"style="float: right;margin-left: 580px;margin-top: 25px;"><span class="glyphicon glyphicon-print"></span> Print</button>
									<!--search---->
				<div style="float:right;margin-top:34px;margin-right:-565px;">
		 <form method="Post" action='search.php'outocomplete="off">
        <div>
        <input type="text" placeholder="Search data" name="search" style="border:1px solid black;font-weight: bold;">
        <button name="submit" style="border-radius:50px;font-weight: bold;background: orange;">search</button>
</div>
      </form>
    </div>
    <!--end of search-->
			
			<!--Import Employee file -->
<div style="width:70%;">
		<table id="toPrint" class="table table-bordered">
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
				   <th>Gregorian Date</th>
					<th>Education status</th>
					<th>basic salary</th>
					<th>mobile Allowance</th>
					<th>House Allowance</th>
				<th>posititon allowance</th>
					<th>Transpor Allowancce</th>
					<th>Total Salary</th>
					<th>phone number</th>
				<th>pension_id</th>
					<th>grantie Qnt</th>
				

				</tr>
			</thead>
			<tbody style="background-color:#fff;">
				<?php
include('../database/connection.php');
//include('header.php');
   if(isset($_GET['from-date'])&& isset($_GET['to-date'])){
   	$fromdate=$_GET['from-date'];
    $todate=$_GET['to-date'];
    $count=0;
    $select="SELECT*FROM employee WHERE hierd_date BETWEEN '$fromdate'AND '$todate'";
    $result=mysqli_query($db,$select);

    //$fetch=mysqli_fetch_array($result);
     if(mysqli_num_rows($result)>0)
     {
     	while ( $fetch=mysqli_fetch_array($result))
     	{
     		$hierd_date_gregorian=$fetch['hierd_date_gregorian'];
             if($hierd_date_gregorian=='7-8-10'){
             	$hierd_date_gregorian="";
             }
     		$count++;
             echo '<tr>';
				 echo '<td> <a  type="button"  href="employeedetail.php?action=downloads & id='.$fetch['id'] . '"style="color:#6495ED;">'.$fetch['id'].'</a> </td>';
					echo'<td style="width:12px;">'.$fetch['fullname'].'</td>';
					echo'<td>'.$fetch['gender'].'</td>';
					echo'<td>'.$fetch['marriage'].'</td>';
					echo'<td>'.$fetch['birthdate'].'</td>';
					echo'<td>'.$fetch['department'].'</td>';
				  echo'<td>'.$fetch['position'].'</td>';
				  echo'<td>'.$fetch['hierd_date'].'</td>';
				  echo'<td>'.$hierd_date_gregorian.'</td>';
				  echo'<td>'.$fetch['education_status'].'</td>';
					echo'<td>'.$fetch['basic_salary'].'</td>';
					echo'<td>'.$fetch['mobile_allowance'].'</td>';
					echo'<td>'.$fetch['house_allowance'].'</td>';
					echo'<td>'.$fetch['position_allowance'].'</td>';
					echo'<td>'.$fetch['transport_allowance'].'</td>';
					echo'<td>'.$fetch['Total'].'</td>';
					echo'<td>'.$fetch['phone_number'].'</td>';
					echo'<td>'.$fetch['penstion_id'].'</td>';
					echo'<td>'.$fetch['gurantie_quty'].'</td>';


     }
     }else{
     	?>
     	<div style="margin-top: 30px;margin-left: 370px;font-weight: bold;font-size: 20px;font-family: cursive;">
     		<?php
     echo'No Data Found!';
      }
  } 
     ?>
   </div>

	<div style="border:1px solid black;border-radius:30%;height: 50px;width: 50px;margin: auto;margin-top: 20px;margin-left: 100px;">
  <div style="margin-top: 15px;text-align: center;font-weight: bold;">
<?php
 echo $count;
?>
</div>
</div>
</tbody>
</table>

	</div>
<!--delete all confirmation div class-->
		
<script src="js/jquery-3.2.1.min.js"></script>
<script src="js/bootstrap.js"></script>
<!--End of Delete confirmation-->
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