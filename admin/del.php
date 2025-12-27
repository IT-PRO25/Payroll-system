
<?php
       
       include('../database/connection.php');

        ?>  
<html>
<head>
	<title></title>
</head>
<body>
<?php

			if (!isset($_GET['do']) || $_GET['do'] != 1) {
								
	
			switch ($_GET['type']) {
				case 'people':
					$query = 'DELETE FROM user
							WHERE
							id = ' . $_GET['id'];
						$result = mysqli_query($db, $query) or die(mysqli_error($db));
						
?>
			<script type="text/javascript">
				alert("are you sure want to delete?.");
				window.location = "user.php";
			</script>				
				
			<?php
			//break;
				}
			}
			?>

</body>
</html>