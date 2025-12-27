	<?php
include('../../database/connection.php');

    $id=$_GET['id'];
	$updat="update leavefield set  status2='Rejected' where id='$id' ";
	$upres=mysqli_query($db,$updat);

	$updat2="update leavefield set  status='' where id='$id' ";
	$upres2=mysqli_query($db,$updat2);

		header("location:requestview.php");
	
	?>