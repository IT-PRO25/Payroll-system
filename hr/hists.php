<?php
include('../database/connection.php');
include('header.php');
 $zz=$_POST['id'];
$fn=$_POST['fn'];
 $gender=$_POST['gender'];
  $bd=$_POST['bd'];
   $deps=$_POST['department'];
    $poss=$_POST['position'];
     $bs=$_POST['bs'];
      $ma=$_POST['ma'];
       $ta=$_POST['ta'];
        $pa=$_POST['pa'];
         $ha=$_POST['ha'];
          $phn=$_POST['pn'];
          $marriage=$_POST['marriage'];
          $Hierd_date=$_POST['hierd_date'];
          $es=$_POST['es'];
          //$td=$_POST['td'];
            $total=$_POST['total'];
           $penstion_id=$_POST['penstion_id'];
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
		$sum =$bs2+$ma2+$ta2+$pa2+$ha2;


	   $select="select*from employee where id='$zz'";
		$resss=mysqli_query($db,$select);
		$fetchs=mysqli_fetch_array($resss);
		$iddd=$fetchs['id'];
		$ful=$fetchs['fullname'];
		$dep=$fetchs['department'];
		$pos=$fetchs['position'];
		$totals=$fetchs['Total'];	


		//Department Transfer	


		
		//$selectss="select*from dep_transfer where id='$iddd'";
		  //$ressss=mysqli_query($db,$selectss);
		  //$rowss=mysqli_fetch_array($ressss);
		
		  	if($dep!=$deps)
		  {
$insertt="insert into dep_transfer(id,fullname,department,position,transferd_dep,transferd_pos)values('$iddd','$ful','$dep','$pos','$deps','$poss')";
	  $red=mysqli_query($db,$insertt);
				}



		  	if((int)$sum>(int)$totals){
$insertt="insert into salary_transfer(id,fullname,department,salary,transferd_salary)values('$iddd','$ful','$dep','$totals','$sum')";
	  $red=mysqli_query($db,$insertt);
				
				}

		//Update Employee Information............................................
if(($dep!=$deps)||($poss!=$pos)||((int)$sum!=(int)$totals))
{
	 			$query = 'UPDATE employee set fullname ="'.$fn.'",education_status="'.$es.'",marriage="'.$marriage.'",
					gender ="'.$gender.'",department ="'.$deps.'",position ="'.$poss.'",phone_number="'.$phn.'",penstion_id="'.$penstion_id.'",
					 basic_salary="'.$bs.'",mobile_allowance="'.$ma.'",transport_allowance="'.$ta.'"
					,position_allowance ="'.$pa.'",house_allowance="'.$ha.'",Total="'.$sum.'" ,hierd_date="'.$Hierd_date.'" WHERE id ="'.$iddd.'"';
					$result = mysqli_query($db, $query) or die(mysqli_error($db));
					//employee history

					$ins="insert into employee_history (id,fullname,gender,marriage,birthdate,department,position,hierd_date,education_status,basic_salary,mobile_allowance,house_allowance,position_allowance,transport_allowance,total_salary,phone_number,penstion_id,status) VALUES ('$iddd','$fn','$gender','$marriage','$bd','$deps','$poss','$Hierd_date','$es','$bs','$ma','$ha','$pa','$ta','$sum','$phn','$penstion_id','Updated')";

					$result1 = mysqli_query($db,$ins) or die(mysqli_error($db));

		 echo"<script>alert('Data Transfered Successfully!');
                window.location='employee.php';
                </script>";
}


else{
		 echo"<script>alert('There is No change  So Can not Transferd It!');
                window.location='employee.php';
                </script>";
}

?>


