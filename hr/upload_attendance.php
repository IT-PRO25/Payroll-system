<?php

include("../database/connection.php");
   use reader\ReaderXlsx; 
   
if (isset($_POST['file']))
{
  
     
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
                $fullname  = $line[1];
                $department  = $line[2];
                $late_in = $line[3];
                $absence   = $line[4];
                $Weekend_OT  = $line[5];
                $Holiday_OT  = $line[6];
                //insert member data in the attendance History
                      $db->query("INSERT INTO attendance_history(id,fullname, department, late_in, absent, weekend_ot,holiday_ot)VALUES ('".$employee_id."','".$fullname."', '".$department."', '".$late_in."', '".$absence."','".$Weekend_OT."', '".$Holiday_OT."')"); 
                // Check whether member already exists in the database with the same email
                $prevQuery = "SELECT id FROM attendance WHERE id = '".$line[0]."'";
                $prevResult = $db->query($prevQuery);
                if($prevResult->num_rows > 0){
                    // Update member data in the database
                    $db->query("UPDATE attendance SET fullname = '".$fullname."'
                    department = '".$department."', late_in = '".$late_in."',absent = '".$absence."',weekend_ot = '".$Weekend_OT."',holiday_ot = '".$Holiday_OT."' WHERE id = '".$employee_id."'");
                }else{
                    // Insert member data in the attendance Table
                    $db->query("INSERT INTO attendance (id,fullname, department, late_in, absent, weekend_ot,holiday_ot)VALUES ('".$employee_id."','".$fullname."', '".$department."', '".$late_in."', '".$absence."','".$Weekend_OT."', '".$Holiday_OT."')");
                     
                }
            }

            // Close opened CSV file
            fclose($csvFile);

            $qstring = '?status=succ';
        }else{
            $qstring = '?status=err';
        }
    }else{
        $qstring = '?status=invalid_file';
    }
}

// Redirect to the listing page
header("Location: employee.php".$qstring);