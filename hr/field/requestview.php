<?php

include('../leave/header.php');

  ?>
<!DOCTYPE html>
<html lang="en">
	<head>
    <!-- Bootstrap CDN -->

		 <title>Hr system</title>
   <link rel="icon" type="images/x-icon" href="../logo.jfif" />
		<meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1"/>
		<link rel="stylesheet" type="text/css" href="../../admin/css/bootstrap.css"/>
		<link rel="stylesheet" type="text/css" href="../css/bootstrap.css"/>
		<script type="text/javascript">
    /*
      function perventBack(){window.history.forward()};
      setTimeout("perventBack()",0);
      window.onunload=function(){null;}
      */
  </script> 
	</head>
	<body>
	<table class="table table-bordered">
			<thead class="alert-success">
			<tr>
				<th>id</th>
				<th>fullname</th>
				<th>Department</th>
				<th>date</th>
				<th>out_time</th>
				<th>perm</th>
				<th>approved</th>
				<th>Status</th>
				
			</tr>
		</thead>
	
			
		<?php
		$sls="select*from leavefield";
		$slasres=mysqli_query($db,$sls);
	
			while($slsrow=$slasres->fetch_array()){
$f=$slsrow['name1'];
$s=$slsrow['name2'];
$t=$slsrow['name3'];
$conc=$f.','.$s.','.$t;

		
		echo'<tr>';
		echo'<tbody>';
echo'<td>'.$slsrow['id'].'</td>';
echo'<td>'.$conc.'</td>';
echo'<td>'.$slsrow['department'].'</td>';
echo'<td>'.$slsrow['date'].'</td>';
echo'<td>'.$slsrow['out_time'].'</td>';
echo'<td>'.$slsrow['permissionman'].'</td>';
echo'<td>'.$slsrow['approvedman'].'</td>';
//echo'<td>'.$slsrow['status'].'</td>';

					  echo'<td>';


 echo ' <a  type="button"  style=" font-size:20px;font-family:cursive; text-decoration:none;color:green" href="allowedpage.php?action=his & id='.$slsrow['id'] . '">'.$slsrow['status'].'</a>
 &nbsp;&nbsp;&nbsp;
 <a  type="button" style=" font-size:20px;font-family:cursive; text-decoration:none;color:red;" href="rejectpage.php?action=his & id='.$slsrow['id'] . '">'.$slsrow['status2'].'</a>
 </td>';


echo'<tbody>';
echo'</tr>';

}
	?>
</table>
	</body>
	</html>
	<script src="../js/jquery-3.2.1.min.js"></script>
<script src="../js/bootstrap.js"></script>

