<?php  
include('../../database/connection.php'); 
$sql = "SELECT `id`,`fullname`,`department`,`late_in`,`morning_absence`,`early_out`,`absent`,`weekend_ot`,`holiday_ot`,`date` FROM `attendance` ORDER BY `date` DESC";
$setRec = mysqli_query($db, $sql);  
//$columnHeader = '';  
$columnHeader = "User Id" . "\t" . "fullName" . "\t" . "department" . "\t"."Late_In" ."\t". "morning_absence" . "\t" . "Early_out" . "\t" . "Absent" . "\t"."Weekend_Ot" . "\t" . "Holiday_Ot" . "\t" .  "date" . "\t";  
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
header("Content-Disposition: attachment; filename=Attendance.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  

  echo ucwords($columnHeader) . "\n" . $setData . "\n"; 


?>


