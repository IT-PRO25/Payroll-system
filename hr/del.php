<html>
<head>
	<title></title>
</head>
<body>
<?php
       //session_start();
       include('../database/connection.php');
       //$del=$_SESSION['yes'];
         
if (isset($_POST['yes'])){

	$reason=$_POST['reason'];
	 $id=$_POST['id'];  
	$select="select*from employee WHERE id='$id'";
	$res=mysqli_query($db,$select);
	while ($fetch=$res->fetch_array()) {
		$fullname=$fetch['fullname'];
		$department=$fetch['department'];
		//$fullname=$fetch['fullname'];
		$insert="insert into out_employee (id,fullname,department,reason)values('$id','$fullname','$department','$reason')";
		mysqli_query($db,$insert);
	$query = "delete from employee WHERE id='$id'";
	$result = mysqli_query($db, $query) or die(mysqli_error($db));
    echo '<script>alert("Employee  sucessfully Terminated");
window.location="employee.php";
</script>';	
}	
	}	
?>
					

</body>
</html>