<?php
//ession_start() :-this is not required becoase the session is already actine with in header on belowe include 
include('../database/connection.php');
include('header.php');
?>

<?php
include('../database/connection.php');
$zz = $_POST['id'];
$fullname = $_POST['fullname'];
$fullname_amharic=$_POST['fullname_amharic'];
$gender = $_POST['gender'];
$birthdate = $_POST['birthdate'];
$department = $_POST['department'];
$position = $_POST['position'];
$bs = $_POST['bs'];
$ma = $_POST['ma'];
$ta= $_POST['ta'];
$pa = $_POST['pa'];
$ha = $_POST['ha'];
$phn = $_POST['pn'];
$gender = $_POST['gender'];
$birthdate = $_POST['birthdate'];
$penstion_id = $_POST['penstion_id'];


$year=$_POST['yy'];


$month=$_POST['mm'];


$day=$_POST['dd'];

$hierd_date=$year.'-'.$month.'-'.$day;

$marriage=$_POST['marriage'];
$total=$_POST['total'];
$es=$_POST['es'];
$gurantie_quty=$_POST['gurantie_quty'];

//date conversation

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

$bs1=str_replace(',','', $bs);
$bs2=intval($bs1);
$ma1=str_replace(',','', $ma);
$ma2=intval($ma1);
$ta1=str_replace(',','', $ta);
$ta2=intval($ta1);
$pa1=str_replace(',','', $pa);
$pa2=intval($pa1);
$ha1=str_replace(',','', $ha);
$ha2=intval($ha1);
$total_salary =$bs2+$ma2+$ta2+$pa2+$ha2;
$select="select*from employee where id='$zz'";
$resss=mysqli_query($db,$select);
$fetchs=mysqli_fetch_array($resss);
$iddd=$fetchs['id'];
$ful=$fetchs['fullname'];
$dep=$fetchs['department'];
$pos=$fetchs['position'];
$totals=$fetchs['Total'];		


//update Employeee information
$query = 'UPDATE employee set fullname ="'.$fullname.'",fullname_amharic="'.$fullname_amharic.'",
gender ="'.$gender.'", birthdate="'.$birthdate.'",department ="'.$department.'",hierd_date_gregorian="'.$sss.'",position ="'.$position.'",basic_salary="'.$bs.'" ,mobile_allowance="'.$ma.'",transport_allowance ="'.$ta.'",penstion_id="'.$penstion_id.'",education_status="'.$es.'",position_allowance ="'.$pa.'", house_allowance="'.$ha.'",Total="'.$total_salary.'",phone_number="'.$phn.'",marriage="'.$marriage.'",hierd_date="'.$hierd_date.'",gurantie_quty="'.$gurantie_quty.'" WHERE id ="'.$zz.'"';
$result = mysqli_query($db, $query) or die(mysqli_error($db));


?>
<script type="text/javascript">
 alert("Update Successfull.");
 window.location = "employee.php";
</script>





