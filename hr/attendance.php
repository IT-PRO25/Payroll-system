<?php
session_start();
 include('../database/connection.php');
if(isset($_SESSION['username'])){
   $user=$_SESSION['username'];
}
  ?>
  <!DOCTYPE html>
<html>
<head>
 <title>Hr system</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" /></title>
  <div class="header">
    <br>
    <a href="home.php">Dashboard</a>&nbsp;&nbsp;&nbsp;&nbsp;
    <a href="employee.php">Manage_Employee</a>
    <a href="history.php">Employee_History</a>
    <a href="attendance.php">Attendance</a>
     <a href="" id="h"style="padding-left: 680px;"><?php echo"Hello",","," ",$_SESSION['username']?></a> 
  <select style="float: right;width:20px;"name="forma" onchange="location = this.value;">
<option value="" hidden>select</option>
  <option value="profile.php">profile</option>
  <option value="../index.php">logout</option>
 </select>
        
  </div>
  <meta charset="utf-8">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <style type="text/css">
     .header a #h{
        padding-left: 30px;
        font-size: 40px;
    }
      .header{
        background-color:white;
        height: 50px;
        width: 100%;
         margin-top: -10px;
      margin-left: -10px;
      padding-right: 20px;
      }
      .header a{
        color:black;
        text-decoration: none;
        margin-left: 40px;
        font-size: 16px;
  
        
      }
     body{
       background-color:#F2F3F4 ;
     }
       .form
      {
        background-color: orange;
        height: 200px;
        width: 40%;
        margin-left: 200px;
        margin-top: 80px;

      }
      .table{
        width:px;
        padding: 100px;
      }

.count{
 padding-left: 40px;
 padding-top: 30px;


  </style>
</head>
<body>
<hr style="border-top:1px dotted #ccc;margin-top: 3px;" />
<h3 style="text-align:;font-size: 18px;">Wellcome to Human-Resource page!!!!!!!</h3>
<hr style="border-top:1px dotted #ccc;" />
  <br><br>


  <form method="post" action="upload_attendance.php">
<div style="padding-left: 50px;">
<div class="col"style="width: 250px;float: left;">
            <div class="card">
                <div class="card-body">
                    <div class="">
                        <img src="../image/icon1.png"style="height:70px;width: 150px;">
                         <span class=""style="width: 200px;"></span>
                        <div class="">
                  <div class="fs-5"style="width: 200px;text-align: center;">
       
         <div class="custom-file">
              <input type="file" name="file" id="file" class="file">
                       
                    </br>  
         <input type="submit" name="upload" value="Upload">
                  </div></div>
                            <div>
                            </div>
                                
                            <div class="fs-6 text-end fw-bold">



                                <?php 
                                /*
                                use PhpOffice\PhpSpreadsheet\Reader\Xlsx; 
                           if(isset($_POST['upload'])){
 
    $excelMimes = array('text/xls', 'text/xlsx', 'application/excel', 'application/vnd.msexcel', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'); 
     
    // Validate whether selected file is a Excel file 
    if(!empty($_FILES['upload']['name']) && in_array($_FILES['file']['type'], $excelMimes)){ 
         
        // If the file is uploaded 
        if(is_uploaded_file($_FILES['file']['tmp_name'])){ 
            $reader = new Xlsx(); 
            $spreadsheet = $reader->load($_FILES['file']['tmp_name']); 
            $worksheet = $spreadsheet->getActiveSheet();  
            $worksheet_arr = $worksheet->toArray(); 
 
            // Remove header row 
            unset($worksheet_arr[0]); 
 
            foreach($worksheet_arr as $row){ 
                $employee_id = $row[0]; 
                $fullname = $row[1]; 
                $department = $row[2]; 
                $regular = $row[3]; 
                $late_in = $row[4]; 
                 $early_out = $row[5]; 
                  $absence = $row[6]; 
                   $Normal_OT = $row[7]; 
                    $Weekend_OT = $row[8]; 
                     $Holiday_OT = $row[9]; 
 
               
                    // Insert member data in the database 
                    $db->query("INSERT INTO attendance (employee_id, fullname, department, regular, late_in, early_out, absence,Normal_OT,Weekend_OT,Holiday_OT) VALUES ('".$employee_id."', '".$fullname."', '".$department."', '".$regular."', '".$late_in."', '".$early_out."', '".$absence."', '".$Normal_OT."', '".$Weekend_OT."', '".$Holiday_OT."', NOW(), NOW())"); 
                
            } 
             
            $qstring = '?status=succ'; 
        }
        else{ 
            $qstring = '?status=err'; 
        } 
    }else{ 
        $qstring = '?status=invalid_file'; 
    } 
} 
 
// Redirect to the listing page 
//header("Location: hr/home.php".$qstring); 
 */
?>                              



                              
                           
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

      </div>
</form>
      
</body>
</html>