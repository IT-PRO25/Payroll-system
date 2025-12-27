<?php
include('../../database/connection.php');

$id=$_GET['id'];
	$updat="update leavefield set  status='Pending' where id='$id' ";
	$upres=mysqli_query($db,$updat);
	header("location:requestview.php");
	
	?>