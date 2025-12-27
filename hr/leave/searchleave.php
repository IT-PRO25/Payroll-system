<?php

include('header.php');

  ?>
<!DOCTYPE html>
<html lang="en">
	<head>
    <!-- Bootstrap CDN -->

		 <title>Hr system</title>
   <link rel="icon" type="images/x-icon" href="../logo.jfif" />
		<meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1"/>
		<link rel="stylesheet" type="text/css" href="../../admin/css/bootstrap.css"/>
		<script type="text/javascript">
    /*
      function perventBack(){window.history.forward()};
      setTimeout("perventBack()",0);
      window.onunload=function(){null;}
      */
  </script> 
	</head>
<body style="background-color:#F2F3F4;">
	<div class="col-md-13 well">
		 <h4 style="font-family: cursive;padding-left: 14px;margin-top: -10px;font-size: 25px;"><center>Leave Information </center></h4>
		<!--search---->
	<div style="padding-left:1040px;margin-top:7px;">
		 <form method="Post" action='searchleave.php'>
       
        <input type="text" placeholder="Search data" name="search"style="border: 1px solid black;">
        <button name="submit" style="border-radius: 50px;font-weight: bold;font-size: 17px;background: orange;">search</button>

      </form>
      </div>
    <!--end of search-->	
		<table class="table table-bordered">
			<thead class="alert-success">
				<tr class="static">
					<th>#</th>
					<th>Emp ID</th>
					<th>fullname</th>
					<th>Gender</th>
					<th>Birthdate</th>
					<th>department</th>
					<th>position</th>
					<th>phone number</th>
					<th>Hired date</th>
					<th>Greigorian Date</th>				
						<th>Action</th>
				

				</tr>
			</thead>
			<tbody style="background-color:#fff;">
				<?php
					include('../../database/connection.php');
					if(isset($_POST['submit'])){
					$search = $_POST['search'];
					$count=0;
					$cc=1;
					$query = $db->query("SELECT * FROM employee WHERE (id LIKE '%$search%') || (fullname LIKE '%$search%') || (gender LIKE '%$search%') || (department LIKE '%$search%') || (position LIKE '%$search%') || (basic_salary LIKE '%$search%') || (mobile_allowance LIKE '%$search%') || (transport_allowance LIKE '%$search%') || (position_allowance LIKE '%$search%') || (house_allowance LIKE '%$search%') || (phone_number LIKE '%$search%')");
					while($fetch = $query->fetch_array()){
						$count++;
			   echo '<tr>';
			   echo'<td>'.$cc.'</td>';
				  echo'<td>'.$fetch['id'].'</td>';
					echo'<td>'.$fetch['fullname'].'</td>';
					echo'<td>'.$fetch['gender'].'</td>';
					echo'<td>'.$fetch['birthdate'].'</td>';
					echo'<td>'.$fetch['department'].'</td>';
				  echo'<td>'.$fetch['position'].'</td>';
				  echo'<td>'.$fetch['phone_number'].'</td>';
					echo'<td>'.$fetch['hierd_date'].'</td>';
					 echo'<td>'.$fetch['hierd_date_gregorian'].'</td>';
				
					
					  echo'<td>';
         
                              echo ' <a  type="button"  href="leaveview.php?action=his & id='.$fetch['id'] . '"> View </a> </td>';
                            echo '</tr> ';
				$cc++;

					}
					
				}
				?>


			</tbody>
			<div style="border:1px solid black;border-radius:30%;height: 50px;width: 50px;margin: auto;margin-top:-52px;margin-left: 340px;">
  <div style="margin-top: 8px;text-align: center;font-weight: bold;">
<?php
 echo $count;
?>
</div>
</div>
		</table>
	</div>

