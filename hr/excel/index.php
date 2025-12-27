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

</head>
<body>

	<div id="wrap">
	<div class="container">
		<div class="row">
			<div class="span3 hidden-phone"></div>
			<div class="span6" id="form-login"style="height: 140px;">
				<form class="form-horizontal well" action="import.php" method="post" name="upload_excel" enctype="multipart/form-data" style="margin-top:-100px;margin-left: -195px;height: 140px;">
					<fieldset>
			<legend style="text-align:center;color: green;margin-left: -70px; font-family: cursive;font-size: 19px;font-weight: bold;">Import Monthly Employee Attendance </legend>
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
							<button type="submit" id="submit" name="Import" class="btn btn-primary button-loading" data-loading-text="Loading...">Upload</button>
							</div>
						</div>
					</fieldset>
				</form>
			</div>
			<div class="span3 hidden-phone"></div>
		</div>
		
<img src="../../image/zktecho.png" style="margin-top:-142px;margin-left: -208px;height: 153px;width: 220px;">
		
<img src="../../image/check.jpg" style="margin-top:-206px;margin-left: 550px;height: 140px;width: 604px;">
<!--for Export-->
<a type="button" class="btn btn-primary" data-target="#modalatte" data-toggle="modal"  style="text-decoration: none;margin-top:-102px;margin-left: 35px;font-size: 14px;text-align:center;letter-spacing: 2px;"><span class="glyphicon glyphicon-export"></span>Export</a>
<!--End of Export-->

<!--for Export Modal-->
    <div class="modal fade" id="modalatte" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
        </div>
        <div class="modal-body">
          <center><h4><span style="color: red;">*</span>Are You Ready To Export?<span style="color: red;">*</span></h4></center>
        </div>
        <div class="modal-footer">
           <form method="post" action="exportattendance.php">
          <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
<a href="exportattendance.php" class="btn btn-success">Yes</a>
</form>
   </div>
      </div>
    </div>
  </div>
<!--for export End-->

	<a href="../home.php"><button name="back" value="Back"style="margin-top: -140px;margin-left: 1082px;background: #A04000 ;color: white;font-weight: bold;font-size: 17px;">Back</button></a>
	
  <div style="margin-top:-69px; width: 1350px;margin-left: -208px;border-radius: 50%;padding: 2px;">

		<table class="table table-bordered">
			<thead>
				  	<tr class="static">
				  		<th>#</th>
				  		<th>Emp ID</th>
				  		<th>Fullname</th>
				  		<th>Department</th>
				  		<th>Late_in(<span style="color:red;">M</span>)</th>
				  		<th>Morning_Absence(<span style="color:red;">D</span>)</th>
				  		<th>Early_Leave(<span style="color:red;">D</span>)</th>
				  		<th>Absence(<span style="color:red;">D</span>)</th>
				  		<th>Weekend OT(<span style="color:red;">M</span>)</th>
				  		<th>Holiday OT(<span style="color:red;">M</span>)</th>
				  		<th style="text-align:center;">Date</th>	
				 
				  	</tr>	
				  </thead>
			<?php
				$SQLSELECT = "SELECT * FROM attendance ";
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
						<td><?php echo $row['late_in'];?></td>
						 <td><?php echo $row['morning_absence']; ?></td>
					    <td><?php echo $row['early_out']; ?></td>
						<td><?php echo $row['absent']; ?></td>
						<td><?php echo $row['weekend_ot'];?></td>
						<td><?php echo $row['holiday_ot']; ?></td>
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
</body>
</html>

  <script src="../js/jquery-3.2.1.min.js"></script>
  <script src="../js/bootstrap.js"></script>
