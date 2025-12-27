<?php
// Load the database configuration file
include("../database/connection.php");
ini_set('max_execution_time', 1200); 
if(isset($_POST['Import'])){

    // Allowed mime types
  $csvMimes = array('text/x-comma-separated-values', 'text/comma-separated-values', 'application/octet-stream', 'application/vnd.ms-excel',
   'application/x-csv', 'text/x-csv', 'text/csv','text/xls','application/xlsx', 'application/csv', 'application/excel', 'application/vnd.msexcel', 'text/plain');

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
        $id=$line[0];
        $flag = false;
        $prevQuery ="select * from employee where id='$line[0]' ";
        $res=mysqli_query($db,$prevQuery);
        $ids=mysqli_num_rows($res);
        if($ids>0){
          $flag = true;
          $id=$line[0];
          break;

        }
      }

    } 
    fclose($csvFile);
  }

  if($flag==false){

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
          $id  = $line[0];
          $fullname  = $line[1];
          $gender  = $line[2];
          $marriage = $line[3];
          $birthdate   = $line[4];
          $department  = $line[5];
          $position  = $line[6];
          $hierd_date = $line[7];
          $education_status   = $line[8];
          $basic_salary  = $line[9];
          $mobile_allowance  = $line[10];
          $house_allowance = $line[11];
          $position_allowance   = $line[12];
          $transport_allowance  = $line[13];
          $Total  = $line[14];
          $phone_number    = $line[15];
          $penstion_id   = $line[16];
          $gurantie   = $line[17];
          $registerd = 'registerd';
          $tra_salary="";
          $tra_dep="";
          $tra_pos="";
          $fullname_amharic="";


//date conversation
 //$mess='2019-13-1';
          $d=mb_substr($hierd_date, 8,2);
          $m=mb_substr($hierd_date, 5,2);
          $yy=mb_substr($hierd_date, 0,4);

          $yerr=str_replace(',','', $yy);
          $year=intval($yerr);
          $dayy=str_replace(',','', $d);
          $day=intval($dayy);
          $monn=str_replace(',','', $m);
          $month=intval($monn);
          $y=fmod($year,4);
if($y==0)//leap year start
{
  if($month<=4){ // start of 1-4 month of leap
    if(($month==1)){
      if($day<=19)
        $day=$day+11;
      else{
        $day=$day-19;
        $month=++$month;}
      }
      else if($month==3){
        if($day<=20){   $day=$day+10; }
        else{
          $day=$day-20;
          $month=++$month;}
          
        }
        else if(($month==2)){
          if($day<=20)
            $day=$day+11;
          else{
            $day=$day-20;
            $month=++$month;}
          }
          else{
            if($day<=21)
              $day=$day+10;
            else{
              $day=$day-21;
              $month=-7;}
            }

            $year=$year+7;
            $month=$month+8;
  } // end of of 1-4 month of leap

  else{ // start of 5-12 month of leap
    if($month==5)
    {
      if($day<=22)
        $day=$day+9;
      
      else{
        $day=$day-22;
        $month=++$month;}
      }
      

      else if($month==6)
      {
        if($day<=21)
          $day=$day+8;
        
        else{
          $day=$day-21;
          $month=++$month;}
        }
        

        else if($month==7)
        {
          if($day<=22)
            $day=$day+9;
          else{
            $day=$day-22;
            $month=++$month;}
          }
          
          else if($month==8)
          {
            if($day<=22)
              $day=$day+8;
            
            else{
              $day=$day-22;
              $month=++$month;}
              
            }

            else if($month==9)
            {
              if($day<=23)
                $day=$day+8;
              
              else{
                $day=$day-23;
                $month=++$month;}
                
              }

              else if($month==10)
              {
                if($day<=23)
                  $day=$day+7;

                else{
                  $day=$day-23;
                  $month=++$month;}
                }

                else if($month==11)
                {
                  if($day<=24)
                    $day=$day+7;
                  

                  else{
                    $day=$day-24;
                    $month=++$month;}
                    
                  }
                  else if($month==12){
                    if($day<=25)
                      $day=$day+6;
                    
                    else{
                      $day=$day-25;
                      $month=++$month;}
                      
                    }
                    else{
                      $day=$day+5;
                    }

                    $year=$year+8;
                    $month=$month-4;
  }// end of 5-12 month on leap

}//end of leap
else{   // non leap start
 if($month<=4){

  if(($month==1)){
    if($day<=20)
      $day=$day+10;
    else{
      $day=$day-20;
      $month=++$month;}
    }
    else if($month==3){
      if($day<=21){   $day=$day+9; }
      else{
        $day=$day-21;
        $month=++$month;}
        
      }
      else if(($month==2)){
        if($day<=21)
          $day=$day+10;
        else{
          $day=$day-21;
          $month=++$month;}
        }
        else{
          if($day<=21)
            $day=$day+9;
          else{
            $day=$day-22;
            $month=-7;
            $year=++$year;
          }
        }

        $year=$year+7;
        $month=$month+8;


      }
      else{

        if($month==5)
        {
          if($day<=23)
            $day=$day+8;
          else{
            $day=$day-23;
            $month=++$month;}
          }

          else if($month==6)
          {
            if($day<=21)
              $day=$day+7;
            else{
              $day=$day-21;
              $month=++$month;}
            }

            else if($month==7)
            {
              if($day<=22)
                $day=$day+9;
              else{
                $day=$day-22;
                $month=++$month;}
              }
              else if($month==8)
              {
                if($day<=22)
                  $day=$day+8;
                else{
                  $day=$day-22;
                  $month=++$month;}
                }

                else if($month==9)
                {
                  if($day<=23)
                    $day=$day+8;
                  else{
                    $day=$day-23;
                    $month=++$month;}
                  }

                  else if($month==10)
                  {
                    if($day<=23)
                      $day=$day+7;
                    else{
                      $day=$day-23;
                      $month=++$month;}
                      
                    }

                    else if($month==11)
                    {
                      if($day<=24)
                        $day=$day+7;
                      else{
                        $day=$day-24;
                        $month=++$month;}
                      }
                      
                      else if($month==12){
                        if($day<=25)
                          $day=$day+6;
                        
                        else{
                          $day=$day-25;
                          $month=++$month;}
                          
                        }
                        else{
                          $day=$day+5;
                        }
                        $year=$year+8;
                        $month=$month-4;
                      }
}//non leave end

$sss=$year."-".$month."-".$day;
//echo $sss;

//end of date conversation


$db->query("INSERT INTO employee (id,fullname,fullname_amharic, gender, marriage, birthdate, department, position, hierd_date,hierd_date_gregorian, education_status,
  basic_salary, mobile_allowance, house_allowance, position_allowance, transport_allowance, Total, phone_number, penstion_id,gurantie_quty)
VALUES ('".$id."','".$fullname."','".$fullname_amharic."','".$gender."', '".$marriage."', '".$birthdate."','".$department."', '".$position."', '".$hierd_date."','".$sss."',
 '".$education_status."','".$basic_salary."', '".$mobile_allowance."', '".$house_allowance."','".$position_allowance."','".$transport_allowance."', '".$Total."', '".$phone_number."','".$penstion_id."','".$gurantie."')");

                    //insert member data in the Employee History
$db->query("INSERT INTO employee_history (id,fullname,fullname_amharic, gender, marriage, birthdate, department, position, hierd_date,hierd_date_gregorian, education_status,
  basic_salary, mobile_allowance, house_allowance, position_allowance, transport_allowance,total_salary, phone_number,penstion_id,status)
VALUES ('".$id."','".$fullname."','".$fullname_amharic."', '".$gender."', '".$marriage."', '".$birthdate."','".$department."', '".$position."', '".$hierd_date."','".$sss."',
 '".$education_status."','".$basic_salary."', '".$mobile_allowance."', '".$house_allowance."','".$position_allowance."',
 '".$transport_allowance."', '".$Total."', '".$phone_number."','".$penstion_id."','".$registerd."')");
                    //FOR update 
$insert4="insert into dep_transfer(id,fullname,department,position,transferd_dep,transferd_pos)values('".$id."','".$fullname."','".$department."','".$position."','".$tra_dep."','".$tra_pos."')";
$res4=mysqli_query($db,$insert4);
                //header("location:employee.php"); 
$insert5="insert into salary_transfer(id,fullname,department,salary,transferd_salary)values('".$id."','".$fullname."','".$department."','".$basic_salary."','".$tra_salary."')";
$res5=mysqli_query($db,$insert5);
header('location:employee.php');
}
}

} 
fclose($csvFile);
}
else {
                  // code... ?>
                  <script type="text/javascript">alert('Your file has repeated ID = <?php echo $id; ?>')
                  window.location='employee.php'
                </script>
              <?php  }

}//post Import ended


?>



