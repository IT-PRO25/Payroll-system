<?php  
include('../../database/connection.php'); 
$sql = "SELECT `id`,`fullname`,`department`,`normal_ot`,`ot_level1`,`ot_level2`,`date` FROM `normal_ot` ORDER BY `date` DESC";
$setRec = mysqli_query($db, $sql);  
$columnHeader = '';  
$columnHeader = "Emp Id" . "\t" . "fullName" . "\t" . "Department" . "\t"."Normal_OT" . "\t" . "OT_level 1" . "\t" . "OT_level 2" . "\t". "date" . "\t";  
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
header("Content-Disposition: attachment; filename=Normal_OT.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  

  echo ucwords($columnHeader) . "\n" . $setData . "\n"; 
 
 
 

?>

