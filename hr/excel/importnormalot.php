
<<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>attendance</title>
	 <div class="header">
	<a href="../hr/home.php">Back</a>
</div>
</head>
<body>
</body>
</html>


<?php
include '../../database/connection.php';
if(isset($_POST["Importnormal"])){
		

		echo $filename=$_FILES["file"]["tmp_name"];
		

		 if($_FILES["file"]["size"] > 0)
		 {

		  	$file = fopen($filename, "r");
		  	fgetcsv($file);
	         while(($emapData = fgetcsv($file, 10000, ",")) !== FALSE)
	         
{
	    if ($emapData[4]>0 || $emapData[5]>0) {
	    	$nott=(int)$emapData[4]+(int)$emapData[5];
	           $sql = "insert into normal_ot_history(id, fullname, department,normal_ot, ot_level1, ot_level2) 
	            	values('$emapData[0]','$emapData[1]','$emapData[2]','$nott','$emapData[4]','$emapData[5]')";
	         //we are using mysql_query function. it returns a resource on true else False on error
	          $result = mysqli_query($db,$sql);
	   }
	   else{
	   	continue;
	   }

$select="select*from normal_ot where id='$emapData[0]'";
$sel=mysqli_query($db,$select);
$fetch=mysqli_fetch_array($sel);
if (mysqli_num_rows($sel)>0) {

$ot1=$fetch['ot_level1'];
$ot2=$fetch['ot_level2'];
$nott=$fetch['normal_ot'];

$ot11=$ot1 + (int)$emapData[4];
$ot22=$ot2 + (int)$emapData[5];
$nottt=$ot11+$ot22;

$sq = "update normal_ot set fullname='$emapData[1]',department='$emapData[2]',normal_ot='$nottt', ot_level1='$ot11', ot_level2='$ot22' where id='$emapData[0]' "; 
       $resul = mysqli_query($db,$sq);
}
else{

	 if ($emapData[4]>0 || $emapData[5]>0) {
	 	$nott=(int)$emapData[4]+(int)$emapData[5];
 $sqlll = "insert into normal_ot (id, fullname, department,normal_ot, ot_level1, ot_level2) 
	            	values('$emapData[0]','$emapData[1]','$emapData[2]','$nott','$emapData[4]','$emapData[5]')";	
	            	$iinn=mysqli_query($db,$sqlll);
}
else{
	continue;
}
}}

				if(! $result)
				{
					echo "<script type=\"text/javascript\">
							alert(\"Invalid File:Please Upload CSV File.\");
							//window.location = \"normal ot.php\"
						</script>";
				
				}

	         }
	         fclose($file);
	         //throws a message if data successfully imported to mysql database from excel file
	         echo "<script type=\"text/javascript\">
						alert(\"CSV File has been successfully Imported.\");
						window.location = \"normal ot.php\"
					</script>";
	        
			 

			 //close of connection
			mysqli_close($db); 
				
		 	
			
		 }
		 
?>		 