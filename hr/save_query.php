
<?php
require_once '../database/connection.php';
 //include '../New folder/filesLogic.php';

$statusMsg = '';
if(isset($_POST["save"])){
    // Allow certain file formats
    // File upload path
        //$salary=$_SESSION['$total_salary'];
  $id=$_POST['id'];
$fn=$_POST['fn'];
$fullname_amharic=$_POST['fullname_amharic'];
 $gender=$_POST['Gender'];
 $bd=$_POST['bd'];
  $dep=$_POST['department'];
   $pos=$_POST['position'];
    $bs=$_POST['bs'];
     $ma=$_POST['ma'];
      $ta=$_POST['ta'];
       $pa=$_POST['pa'];
        $ha=$_POST['ha'];
        $yy=$_POST['yy'];
        $yyy=str_replace(',','', $yy);
        $year=intval($yyy);

        $mm=$_POST['mm'];
        $mmm=str_replace(',','', $mm);
        $month=intval($mmm);

        $dd=$_POST['dd'];
        $ddd=str_replace(',','', $dd);
        $day=intval($ddd);

          $phone=$_POST['pn'];
           $marriage=$_POST['marriage'];
           //$hd=$_POST['hd'];
           $es=$_POST['es'];
           $penstion_id=$_POST['penstion_no'];
           $tra_salary="";
           $tra_dep="";
           $tra_pos="";
        $sum=(int)$bs+(int)$ma+(int)$ta+(int)$pa+(int)$ha;
        $hd=$year.'-'.$month.'-'.$day;
// Uploads files
$datetime4 = date('y-m-d',strtotime($hd));
$datetime1 = date_create($datetime4);
$datetime2 = date_create($date);
$interval = date_diff($datetime1, $datetime2);
$wy=$interval->format('%a');//end of difference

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
      if($day<=21){
        echo $day;
      $day=$day+9;
  }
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


if (isset($_POST['save'])){ // if save button on the form is clicked
    // name of the uploaded file
    $filename = $_FILES['myfile']['name'];
    $filename2 = $_FILES['file2']['name'];
    $phot = $_FILES['photo']['name'];

    // destination of the file on the server
    $destination = '../file/uploads/' . $filename;
    $destination2 = '../file/guarntie/' . $filename2;
     $destination3 = '../file/uploads/' . $phot;

    // get the file extension
    $extension = pathinfo($filename, PATHINFO_EXTENSION);
    $extension2 = pathinfo($filename2, PATHINFO_EXTENSION);
    $extension3= pathinfo($phot, PATHINFO_EXTENSION);

    // the physical file on a temporary uploads directory on the server
    $file = $_FILES['myfile']['tmp_name'];
    $size = $_FILES['myfile']['size'];
     $file2 = $_FILES['file2']['tmp_name'];
      $file3 =$_FILES['file2']['tmp_name'];
    $size2 = $_FILES['photo']['size'];
        // move the uploaded (temporary) file to the specified destination
        move_uploaded_file($file, $destination);
            move_uploaded_file($file2, $destination2);
            move_uploaded_file($file3, $destination3);
            $select="select*from employee where id='$id'";
            $result=mysqli_query($db,$select);
           $row=mysqli_fetch_array($result);

           

                if($row>0){
                    echo"<script>alert('Enterd Id have Taken please try another!');
                window.location='employee.php';
                </script>";
            }
            if(!preg_match ("/^[A-z][A-z\s]*$/", $fn) ){
                   echo"<script>alert('fullname Only alphabets and whitespace are allowed!');
                window.location='employee.php';
                </script>";
            }
if($wy<0){
       echo"<script>alert('Hierd Date not Valid!');
                window.location='employee.php';
                </script>";
}



$val=strlen($phone);
      if($val!=9){
                   echo"<script>alert('phone string not grater than or less Than 9 !');
                window.location='employee.php';
                </script>";
            }  



            else{
                $phn='+251'.$phone;
             $insert1 = "insert into employee (id,fullname,fullname_amharic,gender,marriage,birthdate,department,position,hierd_date,hierd_date_gregorian,education_status,basic_salary,mobile_allowance,house_allowance,position_allowance,transport_allowance,Total,phone_number,penstion_id) VALUES ('$id','$fn','$fullname_amharic','$gender','$marriage','$bd','$dep','$pos','$hd','$sss','$es','$bs','$ma','$ha','$pa','$ta','$sum','$phn','$penstion_id')";
              $res1=mysqli_query($db,$insert1);
              if($filename||$filename2||$phot)
              {
             $insert2="insert into empfile(id,gu,emp,photo)values('$id','$filename2','$filename','$phot')";
              $res2=mysqli_query($db,$insert2);}
           $insert3="insert into employee_history (id,fullname,fullname_amharic,gender,marriage,birthdate,department,position,hierd_date,hierd_date_gregorian,education_status,basic_salary,mobile_allowance,house_allowance,position_allowance,transport_allowance,total_salary,phone_number,penstion_id,status) VALUES ('$id','$fn','$fullname_amharic','$gender','$marriage','$bd','$dep','$pos','$hd','$sss','$es','$bs','$ma','$ha','$pa','$ta','$sum','$phn','$penstion_id','registerd')";
           $res3=mysqli_query($db,$insert3);
                  header("location:employee.php");  
            
    }
}
}

// Display status message
echo $statusMsg;
?>

