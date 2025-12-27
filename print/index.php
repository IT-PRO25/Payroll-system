<?php

  session_start();
include("../connection.php");
if(isset($_SESSION['username'])){
   $user=$_SESSION['username'];
}


  ?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1"/>
		<link rel="stylesheet" type="text/css" href="css/bootstrap.css"/>
	</head>
<body>
	<nav class="navbar navbar-default">
		<div class="container-fluid">
			<a class="navbar-brand" href="https://sourcecodester.com"></a>
		</div>
	</nav>
	<div class="col-md-3"></div>
	<div class="col-md-6 well">
		<h3 class="text-primary"></h3>
		<hr style="border-top:1px dotted #ccc;" />
		<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal"><span class="glyphicon glyphicon-plus"></span>Add New Employee</button>
		<br /><br />
		<a href="print.php" target="_blank" class="btn btn-success pull-right"><span class="glyphicon glyphicon-print"></span> Print</a>
		<br />
		<br />
		<table class="table table-bordered">
			<thead class="alert-success">
				<tr>
					<th>id</th>
					<th>fullname</th>
					<th>Gender</th>
					<th>department</th>
					<th>position</th>
					<th>basic salary</th>
					<th>mobile_allo</th>
					<th>transpor</th>
					<th>posititon allowance</th>
					<th>house</th>
					<th>total</th>
					<th>phone</th>
				

				</tr>
			</thead>
			<tbody style="background-color:#fff;">
				<?php
					include('../connection.php');
					
					$query = $db->query("SELECT * FROM `images`");
					while($fetch = $query->fetch_array()){
						
				?>
				
				<tr>
					<td><?php echo $fetch['id']?></td>
					<td><?php echo $fetch['fullname']?></td>
					<td><?php echo $fetch['gender']?></td>
					<td><?php echo $fetch['department']?></td>
				    <td><?php echo $fetch['position']?></td>
					<td><?php echo $fetch['basic_salary']?></td>
					<td><?php echo $fetch['mobile_allowance']?></td>
					<td><?php echo $fetch['transport_allowance']?></td>
					<td><?php echo $fetch['position_allowance']?></td>
					<td><?php echo $fetch['house_allowance']?></td>
					<td><?php echo $fetch['total_salary']?></td>
					<td><?php echo $fetch['phone_number']?></td>
				</tr>
				
				<?php
					}
				?>
			</tbody>
		</table>
	</div>
	<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<form action="save_query.php" method="POST">
				<div class="modal-content">
					<div class="modal-body">
						<div class="col-md-2"></div>
						<div class="col-md-8">
							<div class="form-group">
								<label>Id</label>
								<input type="text" name="id" class="form-control"/>
							</div>
							<div class="form-group">
								<label>fullname</label>
								<input type="number" name="fullname" class="form-control"/>
							</div>
							<div class="form-group">
								<label>Gender</label>
								<input type="number" name="gender" class="form-control"/>
							</div>
							<div class="form-group">
								<label>department</label>
								<input type="number" name="department" class="form-control"/>
							</div>
							<div class="form-group">
								<label>position</label>
								<input type="number" name="position" class="form-control"/>
							</div>
							<div class="form-group">
								<label>basic_salary</label>
								<input type="number" name="basic_salary" class="form-control"/>
							</div>
								<div class="form-group">
								<label>mobile_allownace</label>
								<input type="number" name="mobile_allowance" class="form-control"/>
							</div>
								<div class="form-group">
								<label>transport_allownace</label>
								<input type="number" name="transport_allowance" class="form-control"/>
							</div>
								<div class="form-group">
								<label>position_allowance</label>
								<input type="number" name="position_allowance" class="form-control"/>
							</div>
								<div class="form-group">
								<label>house_allowance</label>
								<input type="number" name="house_allowance" class="form-control"/>
							</div>
								<div class="form-group">
								<label>total_salary</label>
								<input type="number" name="total_salary" class="form-control"/>
							</div>
								<div class="form-group">
								<label>phone_number</label>
								<input type="number" name="phone_number" class="form-control"/>
							</div>
						</div>
					</div>
					<div style="clear:both;"></div>
					<div class="modal-footer">
						<button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> Close</button>
						<button name="save" class="btn btn-primary"><span class="glyphicon glyphicon-save"></span> Submit</button>
					</div>
				</div>
			</form>
		</div>
	</div>
</body>
<script src="js/jquery-3.2.1.min.js"></script>
<script src="js/bootstrap.js"></script>
</html>