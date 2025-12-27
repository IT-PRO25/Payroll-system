<?php

  //session_start();
include("../database/connection.php");
//include("save_query.php");
include("header.php");
if(isset($_SESSION['username'])){
   $user=$_SESSION['username'];
}
  ?>
<!DOCTYPE html>
<html lang="en">
	<head>
		 <title>Hr system</title>
   <link rel="icon" type="images/x-icon" href="../logo.jfif" />
		<meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1"/>
		<link rel="stylesheet" type="text/css" href="css/bootstrap.css"/>
		<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css" />

	</head>
<body>
	<div class="col-md-13 well">
		<!--search---->
		 <form method="Post" action='usersearch.php'autocomplete="off">
        <div style="padding-left:300px;float:right;margin-top:70px;margin-right:60px;">
        <input type="text" placeholder="Search data" name="search">
        <button name="submit">search</button>
</div>
      </form>
    <!--end of search-->
 <h2 style="font-family: Garamond;padding-left: 220px;"><center><b>List of User and It's Access Previlage </b></center></h2>
			<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal"><span class="glyphicon glyphicon-plus"></span>Add New User</button>
			<!--delete all confirmation-->
			<button type="button" class="btn btn-danger pull-right" data-target="#modal_confirm" data-toggle="modal" style="margin-right:450px;"><span class="glyphicon glyphicon-trash"></span> Delete All</button>
			<!--end of delete confirmation button-->
		<table class="table table-bordered">
			<thead class="alert-success">
				<tr class="static">
					<th>id</th>
					<th>username</th>
					<th>password</th>
					<th>usertype</th>
					<th>Action</th>
				

				</tr>
			</thead>
			<tbody style="background-color:#fff;">
				<?php
					include('../database/connection.php');
					$count=0;
					$x=0;
					$select="select*from user";
					$query=mysqli_query($db,$select);
					while($fetch = $query->fetch_array()){
						$count++;
						$x++;
			   echo '<tr>';
					echo'<td>'.$x.'</td>';
					echo'<td>'.$fetch['username'].'</td>';
					echo'<td>'.$fetch['password'].'</td>';
					echo'<td>'.$fetch['usertype'].'</td>';
					 echo '<td> ';
             echo ' <a  type="button"  href="edit.php?action=edit & id='.$fetch['id'] . '"> Edit </a> ';
                            echo ' <a  type="button"   href="del.php?type=people&delete & id=' . $fetch['id'] . '">Delet </a> </td>';
                            echo '</tr> ';
				

					}
				
				?>
			</tbody>
		</table>
		<h4 style="float: right;margin-top: -728px;margin-right: 350px;font-weight: bold;font-family: gergorian;">Total User</h4>
	<div style="border:1px solid black;border-radius:50%;height: 50px;width: 50px;float: right; margin-right: 290px;margin-top: -745px;">
		<div style="text-align:center;margin-top: 18px;">
			<?php
echo $count;
			?>
		</div>
		</div>
		<!--delete all confirmation div class-->
		<div class="modal fade" id="modal_confirm" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
				</div>
				<div class="modal-body">
					<center><h4>Are you sure you want to delete all data?</h4></center>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
					<a type="button" class="btn btn-success" href="alldelete.php">Yes</a>
				</div>
			</div>
		</div>
	</div>
<!--End of Delete confirmation-->
	</div>
	<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">

		<div class="modal-dialog" role="document">
			<form action=""method="POST"autocomplete="off">
				<div class="modal-content">
					<div class="modal-body">
						<h3 style="padding-left:80px;font-size: 22px;color: black;font-family: Garamond;"><b>Add New User</b></h3>
						<div class=""></div>
						<div class="">
							<div class="form-group">
								<label>username</label>
								<input type="text" name="username" class="form-control"required>
							</div>

							<div class="form-group">
								<label><span style="color:red;font-size: 16px;">*</span>password<span style="color:red;font-size: 16px;">*</span></label>
								<input  type="password" name="password1" class="form-control"id="password1" Hidden required>
							</div>
							<div class="form-group">
								<label><span style="color:red;font-size: 16px;">*</span>Confirm-password<span style="color:red;font-size: 16px;">*</span></label>
								<input type="password" name="password2" class="form-control"id="password2" /Hidden required>
							</div>
								<div class="form-group">
								<label>Usertype</label>
						<select name="usertype"class="form-control" required>
					   <option value=""Hidden>Select-usertype</option>
             <option value="admin">Admin</option>
             <option value="hr">HR</option>
             <option value="late">Late</option>
             <option value="penality">Penality</option>
             <option value="fmanager">F-Manager</option>
             <option value="accountant">Accountant</option>
            
             </select>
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

<?php
require_once '../database/connection.php';

$statusMsg = '';
if(isset($_POST["save"])){
    if(isset($_POST["save"])){
    // Allow certain file formats
    // File upload path
  //$id=$_POST['id'];
$username=$_POST['username'];
if (empty($_POST["username"])) {  
    $errMsg = "Error! You didn't enter the Name.";   
} else {  
    $name = $_POST["username"];  
}
 $password1=$_POST['password1'];
 $password2=$_POST['password2'];

  $usertype=$_POST['usertype'];
   $query="SELECT * FROM user WHERE username='".$username."'"; 
   $res=mysqli_query($db,$query); 
    $numrows=mysqli_num_rows($res);  
    if($numrows==0)
    {
  if($password1==$password2)
  {
  $pass=md5($password1);
            $insert2 = "insert into user(username,password,usertype) VALUES ('$username','$pass','$usertype')";
             $res2=mysqli_query($db,$insert2);
              if($res2){
               echo "<script>alert('Account Successfully Created!');
window.location='user.php';
</script>";
            }
          }else{

echo "<script>alert('The Enterd password is not Match!');
window.location='user.php';
</script>";
}
}else{

echo "<script>alert('The Enterd username already exit!');
window.location='user.php';
</script>";
}

}
}

?>