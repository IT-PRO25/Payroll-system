<?php  
include('../database/connection.php'); 
$sql = "SELECT `id`,`fullname`,`fullname_amharic`,`gender`,`marriage`,`birthdate`,`department`,`position`,`hierd_date`,`hierd_date_gregorian`,`education_status`,`basic_salary`,`mobile_allowance`,`house_allowance`,`position_allowance`,`transport_allowance`,`Total`,`phone_number`,`penstion_id` FROM `employee` ORDER BY `hierd_date` DESC";
$setRec = mysqli_query($db, $sql);  
$columnHeader = '';  
$columnHeader = "Employee Id" . "\t" . "fullName" . "\t" . "fullName_Amharic" . "\t". "Gender" . "\t"."Marriage" . "\t" . "Birthdate" . "\t" . "Department" . "\t"."Position" . "\t" . "Hierd_date" . "\t" . "Greigorian_Date" . "\t"."Education_status" . "\t" . "Basic_salary" . "\t" . "Mobile_allowance" . "\t". "House_allowance" . "\t". "Position_allowance" . "\t". "Transport_allowance" . "\t". "Total_Salary" . "\t". "Phone_number" . "\t". "penstion_id" . "\t";  
$setData = '';  
  while ($rec = mysqli_fetch_row($setRec)) {  
    $rowData = '';  
    foreach ($rec as $value) {  
        $value = '"' . $value . '"' . "\t";  
        $rowData .= $value;  
    }  
    $setData .= trim($rowData) . "\n";  
}  



header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Employee_file.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  

  echo ucwords($columnHeader) . "\n" . $setData . "\n"; 
 
 
 

?>


