<?php
include('../../database/connection.php');
$id=$_GET['id'];
	$sl="select*from leavefield where status='Pending' && id='$id'";
	$slresp=mysqli_query($db,$sl);
	if(mysqli_num_rows($slresp)>0){
	$updat="update leavefield set  status='Approved',approvedman='Birhanu' where id='$id' ";
	$upres=mysqli_query($db,$updat);
	header('location:approvedpage.php');
}

	
	?>