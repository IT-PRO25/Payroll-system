<?php  
include('../database/connection.php'); 
$sql = "SELECT `id`,`fullname`,`department`,`basic_salary`,`absence`,`total_ot`,`total_allowance`,`gross_salary`,`tax`,`penstion7`,`penstion11`,`net_salary`,`date` FROM `payroll_history` ORDER BY `date` DESC";
$setRec = mysqli_query($db, $sql);  
$columnHeader = '';  
$columnHeader = "User Id" . "\t" . "fullName" . "\t" . "department" . "\t"."basic_salary" . "\t" . "absence" . "\t" . "total_ot" . "\t"."total_allowance" . "\t" . "gross_salary" . "\t" . "tax" . "\t"."penstion7" . "\t" . "penstion11" . "\t" . "net_salary" . "\t". "date" . "\t";  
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
header("Content-Disposition: attachment; filename=payroll_Detail.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  

  echo ucwords($columnHeader) . "\n" . $setData . "\n"; 
 
 
 

?>

