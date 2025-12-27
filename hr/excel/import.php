
<!DOCTYPE html>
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



<?php
include '../../database/connection.php';
ini_set('max_execution_time', 1200); 
$del="delete from attendance";
$delres=mysqli_query($db,$del);


if(isset($_POST["Import"])){
		
 $csvMimes = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel',
     'application/x-csv', 'text/x-csv', 'text/csv', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');

    // Validate whether selected file is a CSV file
    if(!empty($_FILES['file']['name']) && in_array($_FILES['file']['type'], $csvMimes)){

        // If the file is uploaded
        if(is_uploaded_file($_FILES['file']['tmp_name'])){

            // Open uploaded CSV file with read-only mode
            $csvFile = fopen($_FILES['file']['tmp_name'], 'r');

            // Skip the first line
            fgetcsv($csvFile);

            // Parse data from CSV file line by line
            while(($line = fgetcsv($csvFile)) !== FALSE){
                // Get row data
                $employee_id   = $line[0];
                $fullname  =   $line[1];
                $department  = $line[2];
                $late_in = $line[3];
                $early_out  = $line[4];
                $absence   = $line[5];
                $Weekend_OT  = $line[6];
                $Holiday_OT  = $line[7];
                 //$early_out  = $line[7];
                $late_ins=fmod((int)$late_in,20000);
                     $morning_abs=(int)$late_in/20000;
                     $re=(int)$morning_abs;
                     $res2=$re/2;

                $currentDate = date('Y-m-d');

                //insert member data in the attendance History
                     $db->query("INSERT INTO attendance_history(id,fullname, department, late_in,early_out,absence, weekend_ot,holiday_ot,morning_absence)VALUES ('".$employee_id."','".$fullname."', '".$department."', '".$late_ins."','".$early_out."','".$absence."','".$Weekend_OT."', '".$Holiday_OT."','".$res2."')"); 
                // Check whether member already exists in the database with the same id
                //$prevQuery = "SELECT id FROM attendance WHERE id = '".$line[0]."'";
                //$prevResult = $db->query($prevQuery);
                //if($prevResult->num_rows > 0){
                    // Update member data in the database
                 //$db->query("UPDATE attendance SET fullname = '".$fullname."',department = '".$department."', late_in = '".$late_ins."',absent = '".$absence."',weekend_ot = '".$Weekend_OT."',holiday_ot = '".$Holiday_OT."',morning_absence = '".$res2."',early_out='".$early_out."',date='".$currentDate."' WHERE id = '".$employee_id."'");
                
                    // Insert member data in the attendance Table
                    $db->query("INSERT INTO attendance (id,fullname, department, late_in,early_out, absent, weekend_ot,holiday_ot,morning_absence)VALUES ('".$employee_id."','".$fullname."', '".$department."', '".$late_in."','".$early_out."', '".$absence."','".$Weekend_OT."', '".$Holiday_OT."','".$res2."')");    
                
         }
            // Close opened CSV file
            fclose($csvFile);
                echo "<script type=\"text/javascript\">
						alert(\"Attendance File has been successfully Uploaded.\");
						window.location = \"index.php\"
					</script>";
        }else{
        	    echo "<script type=\"text/javascript\">
						alert(\"something is Wrong Please check the file and try Again!\");
						window.location = \"index.php\"
					</script>";
        }
    }
}

?>
</body>
</html>