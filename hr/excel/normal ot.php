<!DOCTYPE html>
<?php 
	include ("../../database/connection.php");
	//session_start();
	include('header.php');

?>	<head>

		<meta charset="utf-8">
	
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta name="description" content="Import Excel File To MySql Database Using php">

		<link rel="stylesheet" href="css/bootstrap.min.css">
		<link rel="stylesheet" href="css/bootstrap-responsive.min.css">
		<link rel="stylesheet" href="css/bootstrap-custom.css">
 <style>
        .headd {
 text-align: right;
margin-right: 50px;
margin-top: 20px;
        }
        .static{
  top:0;
   position: sticky;
   background:#ABEBC6;
}

    </style>
	<!-- Navbar
    ================================================== -->
 <div class="headd"style="margin-top: 145px;">
 <button type="button" class="btn btn-primary pull-left" data-target="#modal_export" data-toggle="modal" style="margin-left: 210px;margin-top: 20px;letter-spacing: 2px;"><span class="glyphicon glyphicon-export">Export</span></button>
 <button type="button" class="btn btn-primary pull-left" data-target="#modal_confirm" data-toggle="modal" style="margin-right: 527px;margin-top: 20px;float: right;"><span class="glyphicon glyphicon-trash">Approve</span></button>		
</div>
</head>
<body>
	<div id="wrap">
	<div class="container">
		<div class="row">
			<div class="span3 hidden-phone"></div>
			<div class="span6" id="form-login"style="height: 130px;">
				<form class="form-horizontal well" action="importnormalot.php" method="post" name="upload_excel" enctype="multipart/form-data" style="margin-top:-250px;margin-left: -195px;height: 140px;">
					<fieldset>
						<legend style="text-align:center;color: green;margin-left: -70px; font-family:cursive;font-size: 19px;font-weight: bold;">Import Daily Normal OT</legend>
						<div class="control-group">
							<div class="control-label"style="margin-top: -30px;">
						<label ><b>CSV File:</b></label>
							</div>
							<div class="controls" style="margin-top:-30px;">
								<input type="file" name="file" id="file" class="input-large" required>
							</div>
						</div>
						
						<div class="control-group">
							<div class="controls"style="margin-top: -50px;margin-left: 400px;">
							<button type="submit" id="submit" name="Importnormal" class="btn btn-primary button-loading" data-loading-text="Loading...">Upload</button>
							</div>
						</div>
					</fieldset>
				</form>
			</div>
			<div class="span3 hidden-phone"></div>
		</div>
		<!--end of normal ot Upload-->
			
<img src="../../image/zktecho.png" style="margin-top:-210px;margin-left: -85px;height: 200px;width: 210px;">
		
<img src="../../image/check.jpg" style="margin-top:-256px;margin-left: 685px;height: 200px;width: 584px;">
        <div style="margin-top:-75px; width: 1350px;margin-left: -80px;">
		<table class="table table-bordered">
			<thead>
				  	<tr class="static">
				  		<th>#</th>
				  		<th>Emp ID</th>
				  		<th>Fullname</th>
				  		<th>Department</th>
				  		<th>Normal OT(<span style="color:red;">M</span>)</th>
				  		<th>level1_OT(<span style="color:red;">M</span>)</th>
				  		<th>level2_OT(<span style="color:red;">M</span>)</th>
				  		<th style="text-align:center;">Date</th>
				  	
				 		
				 		
				 		
				 
				  	</tr>	
				  </thead>
			<?php
				$SQLSELECT = "SELECT * FROM normal_ot ";
				$result_set =  mysqli_query($db,$SQLSELECT);
				$cc=1;
				while($row = mysqli_fetch_array($result_set))
				{
    $querysss="select * from employee where id='".$row['id']."'";
    $results=mysqli_query($db,$querysss);
    $emp=$results->fetch_array();
    if($emp>0){
    	$full=$emp['fullname'];
    }else{
    	$full="";
    }
				?>
			
					<tr>
						<td><?php echo $cc; ?></td>
						<td><?php echo $row['id']; ?></td>
						<td><?php echo $full; ?></td>
						<td><?php echo $row['department']; ?></td>
						<td><?php echo $row['normal_ot']; ?></td>
						<td><?php echo $row['ot_level1']; ?></td>
						<td><?php echo $row['ot_level2']; ?></td>

						<td><?php echo $row['date']; ?></td>

					

					</tr>
				<?php
				$cc++;
				}
			?>
		</table>
	</div>
	</div>
	</div>
	<!--delete all confirmation div class-->
		<div class="modal fade" id="modal_confirm" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
				</div>
				<div class="modal-body">
					<center><h4>Are you sure you want to approve Monthly Normal OT?</h4></center>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
					<a type="button" class="btn btn-success" href="approve.php">Yes</a>
				</div>
			</div>
		</div>
	</div>
	<script src="../js/jquery-3.2.1.min.js"></script>
<script src="../js/bootstrap.js"></script>
<!--End of Delete confirmation-->

<!--for Export Modal-->
    <div class="modal fade" id="modal_export" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
        </div>
        <div class="modal-body">
          <center><h4><span style="color: red;">*</span>Are You Ready To Export?<span style="color: red;">*</span></h4></center>
        </div>
        <div class="modal-footer">
           <form method="post" action="normalotexport.php">
          <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
<a href="normalotexport.php" class="btn btn-success">Yes</a>
</form>
   </div>
      </div>
    </div>
  </div>
<!--for export End-->
</body>
</html>

