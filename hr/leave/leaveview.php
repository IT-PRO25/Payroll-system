    
	<link rel="stylesheet" type="text/css" href="../css/bootstrap.css"/>
<?php
include('header.php');
include('../../database/connection.php');
$id =$_GET['id'];
$select="select*from employee where id='$id'";
             $result = mysqli_query($db, $select) or die(mysqli_error($db));
              while($fetch = mysqli_fetch_array($result)){
$ii=$fetch['id'];
$fullname=$fetch['fullname'];
$gender=$fetch['gender'];
$dep=$fetch['department'];
//$ii=$fetch['id'];
$sele="select *from le where id='$ii'";
$q=mysqli_query($db,$sele);
$row=mysqli_fetch_array($q);
if($row)
{
	$used_leave1=$row['used_leave'];
}else{
	$used_leave1=0;
}


?>
<a href="leave.php" style="float: right;margin-right: 15px;margin-bottom: 10px;margin-top: 10px;"><button>Back</button></a>
<table class="table table-bordered">
			<thead class="alert-success">
				<tr class="static">
					<th>id</th>
					<th width="10%">fullname</th>
					<th>Gender</th>
					<th>department</th>
					<th>position</th>
					<th>Hired date</th>
					<th>Date_Gregorian</th>
					<th>Requested Date</th>
					<th>Worked Day </th>
					<th>Used Leave</th>
					<th>Current Leave</th>
					<th>Action</th>			

				</tr>
			</thead>


<?php
$today=date("Y-m-d");    
//$datetime1 = date_create('2016-06-01');
  $datetime1 = date_create($fetch['hierd_date_gregorian']);
  $datetime2 = date_create(date("Y-m-d"));

  
  $interval = date_diff($datetime1, $datetime2);
  $wy=$interval->format('%y');
   $wys=$interval->format('%y,%m months');
 
 if ($interval->format('%y')==1) {
             $currentleave=14-$used_leave1;  	
               }   
                else if ($interval->format('%y')==2) {
             $currentleave=29-$used_leave1;  	
               }   
  else if ($interval->format('%y')>2) {
             $currentleave=30-(int)$used_leave1;  	
               } 
               else{
               	 $currentleave=0;
               } 
echo '<tr>';
				      echo'<td>'.$fetch['id'].'</td>';
					echo'<td>'.$fetch['fullname'].'</td>';
					echo'<td>'.$fetch['gender'].'</td>';
					echo'<td>'.$fetch['department'].'</td>';
				      echo'<td>'.$fetch['position'].'</td>';
				      	echo'<td>'.$fetch['hierd_date'].'</td>';
					echo'<td>'.$fetch['hierd_date_gregorian'].'</td>';
}
?>
				<td> <?php echo $today; ?> </td>
				<td> <?php echo $interval->format('%y , %m months') ?> </td>
				<td><?php echo $used_leave1;?></td>
				<td><?php echo $currentleave ?></td>
<td><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal"><span class="glyphicon glyphicon-plus"></span>Approve leave</button></td> 
</table>
<?php
	include('../../database/connection.php');
	if(isset($_POST['save'])){
$leave=$_POST['leave'];
$ii=$_POST['id'];
$fullname=$_POST['fullname'];
$gender=$_POST['gender'];
$dep=$_POST['dep'];
//$pos=$_POST['pos'];
//$hd=$fetch['hierd_date'];
if($currentleave<$leave){
	echo"<script>alert('You Have Entered Exceed Than Your currentleave you Have !please Try Again');
                window.location='leave.php';
                </script>";
}
else{
$insert2="insert into leavehistory(id,fullname,department,gender,workday,usedleave,currentleave)values('$ii','$fullname','$dep','$gender','$wys','$leave','$currentleave')";
$result2=mysqli_query($db,$insert2);
$selec="select*from le where id='$ii'";
$rese=mysqli_query($db,$selec);
$sels=mysqli_fetch_array($rese);
//$resu=mysqli_query($db,$selec);
if(mysqli_num_rows($rese)>0){
	$current_leave=$sels['current_leave'];
$used_leave=$sels['used_leave'];
$useleave=(int)$used_leave+(int)$leave;
$curleave=(int)$current_leave-(int)$currentleave;
	$update='UPDATE le set fullname="'.$fullname.'",gender="'.$gender.'",department="'.$dep.'",used_leave="'.$useleave.'",current_leave="'.$curleave.'" where id="'.$ii.'"';
	$updates=mysqli_query($db,$update);

	echo"<script>alert('Employee Leave Successfully Approved ');
                window.location='leave.php';
                </script>";
}
else{
	$insert="insert into le(id,fullname,gender,department,used_leave,current_leave)values('$ii','$fullname','$gender','$dep','$leave','$currentleave')";
$result=mysqli_query($db,$insert);

echo"<script>alert('Employee Leave Successfully Approved ');
                window.location='leave.php';
                </script>";
}}
}
	?>
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

		<div class="modal-dialog" role="document">
			<form action=""method="POST"autocomplete="off">
				<div class="modal-content">
					<div class="modal-body">
						<h3 style="padding-left:80px;font-size: 22px;color: black;font-family: Garamond;"><b><span style="color: red;">*</span>Approve Leave Form <span style="color:red;">*</span></b></h3>
						<div class=""></div>
						<div class="">
						
	              <div class="form-group">
	              	<label><span style="color: red;">*</span>ID<span style="color: red;">*</span></label>
								<input  type="text" name="id" class="form-control" readonly value="<?php echo $ii;?>">
							</div>
								<div class="form-group">
									<label><span style="color: red;">*</span>Fullname<span style="color: red;">*</span></label>
								<input  type="text" name="fullname" class="form-control" readonly value="<?php echo $fullname;?>">
							</div>
								<div class="form-group">
									<label><span style="color: red;">*</span>Gender<span style="color: red;">*</span></label>
								<input  type="text" name="gender" class="form-control" readonly value="<?php echo $gender;?>">
							</div>
								<div class="form-group">
									<label><span style="color: red;">*</span>Department<span style="color: red;">*</span></label>
								<input  type="text" name="dep" class="form-control" readonly value="<?php echo $dep;?>">
							</div>
								<div class="form-group">
								<label> <span style="color: red;">*</span> Total <u>N</u>o of Available Leave <span style="color: red;">*</span></label>
								<input type="text" name="total" class="form-control"required  readonly value="<?php echo $currentleave;?>">
							</div>
							<div class="form-group">
								<label><span style="color: red;">*</span>Enter Employee Leave Day<span style="color: red;">*</span></label>
								<input  type="number" name="leave"  class="form-control" min="0">
							</div>
						</div>
						</div>
							<div style="clear:both;"></div>
					<div class="modal-footer">
						<button type="button" class="btn btn-danger" data-dismiss="modal"><span class="glyphicon glyphicon-remove"></span> Close</button>
						<button name="save" class="btn btn-primary"><span class="glyphicon glyphicon-save"></span> Approve</button>
					</div>
					</div>
			</form>
		</div>
	</div>
<script src="../../admin/js/jquery-3.2.1.min.js"></script>
<script src="../../admin/js/bootstrap.js"></script>
