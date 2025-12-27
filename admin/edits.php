<?php
include('../database/connection.php');
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
 <title>Hr system</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" />
		
	</title>
</head>
<body>


<?php
			$zz = $_POST['id'];
			$username = $_POST['username'];
		    $password = $_POST['password'];
		    $pass=md5($password);
			$usertype = $_POST['usertype'];
		
			
	   include('../database/connection.php');
		
	 			$query = 'UPDATE user set username ="'.$username.'",
					password ="'.$pass.'", usertype="'.$usertype.'" WHERE id ="'.$zz.'"';
					$result = mysqli_query($db, $query) or die(mysqli_error($db));
							
?>	
	<script type="text/javascript">
			alert("Update Successfull.");
			window.location = "user.php";
		</script>						
	

</body>
</html>