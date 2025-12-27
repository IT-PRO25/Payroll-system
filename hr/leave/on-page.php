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
<h4 style="font-family:cursive;margin-top: -10px;font-size: 25px;"><center><span style="color:red;">*</span>Leave Information<span style="color:red;">*</span> </center></h4>
<!--search---->
		 <div style="padding-left:10px;margin-top:7px;float:left;">
		 <form method="Post" action='filter.php' autocomplete="off">
       <?php
       $selec="select fullname from employee ORDER BY fullname ASC";
       $resss=mysqli_query($db,$selec);
    $row=mysqli_fetch_all($resss,MYSQLI_ASSOC);
       
       ?>
       
        <select name="filter" style="width:132px;">
   <option>Filter By fullname</option>
  <?php
  foreach($row as $row) {
  ?>
    <option value="<?php echo $row['fullname']; ?>"><?php echo $row['fullname']; ?></option>
    <?php 
    }
   ?>
</select>

        <button name="filt" style="border-radius: 50px;font-weight: bold;font-size: 17px;background: orange;">filter</button>

      </form>
      </div>





      <div style="padding-left:400px;margin-top:7px;float:left;">
		 <form method="Post" action='filter.php' autocomplete="off">
       <?php
       $selec="select id from employee";
       $resss=mysqli_query($db,$selec);
    $row=mysqli_fetch_all($resss,MYSQLI_ASSOC);
       
       ?>
       
        <select name="filter" style="width:97px;">
   <option> Filter By  ID</option>
  <?php
  foreach($row as $row) {
  ?>
    <option value="<?php echo $row['id']; ?>"><?php echo $row['id']; ?></option>
    <?php 
    }
   ?>
</select>

        <button name="filt" style="border-radius: 50px;font-weight: bold;font-size: 17px;background: orange;">filter</button>

      </form>
      </div>
    <!--end of search-->
		<!--search---->
<form method="Post" action="leave.php">
		<button name="submit" style="border-radius: 50px;font-weight: bold;font-size: 17px; border: none;margin-left: 400px;"><img src="../../image/toggle-on.PNG"></button>
</form>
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
					<th>id</th>
					<th>fullname</th>
					<th>Gender</th>
					<th>Birthdate</th>
					<th>department</th>
					<th>position</th>
					<th>phone number</th>
					<th>Hired date</th>				
						<th>Action</th>
				

				</tr>
			</thead>
			<tbody style="background-color:#fff;">
				<?php
					include('../../database/connection.php');
					$select="select*from employee";
					$result=mysqli_query($db,$select);
					while($fetch = $result->fetch_array()){
			   echo '<tr>';
				  echo'<td>'.$fetch['id'].'</td>';
					echo'<td>'.$fetch['fullname'].'</td>';
					echo'<td>'.$fetch['gender'].'</td>';
					echo'<td>'.$fetch['birthdate'].'</td>';
					echo'<td>'.$fetch['department'].'</td>';
				  echo'<td>'.$fetch['position'].'</td>';
				  echo'<td>'.$fetch['phone_number'].'</td>';
					echo'<td>'.$fetch['hierd_date'].'</td>';
				
					
					  echo'<td>';
         
                              echo ' <a  type="button" style=" font-size:20px;font-family:cursive;" href="leaveview.php?action=his & id='.$fetch['id'] . '">View</a> </td>';
                            echo '</tr> ';
				

					}
				
				?>


			</tbody>
		</table>
