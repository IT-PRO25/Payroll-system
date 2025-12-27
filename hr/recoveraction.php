<?php
//ession_start() :-this is not required becoase the session is already actine with in header on belowe include 
include('../database/connection.php');
include('header.php');
?>

<?php
include('../database/connection.php');
if(isset($_POST['submit'])){

			$zz = $_POST['id'];
			$fullname = $_POST['fullname'];
		     $gender = $_POST['gender'];
			$bd = $_POST['bd'];
			$department = $_POST['department'];
		     $position = $_POST['position'];
		     $bs = $_POST['bs'];
			  $ma = $_POST['ma'];
			  $ta= $_POST['ta'];
		      $pa = $_POST['pa'];
			  $ha = $_POST['ha'];
			  $phn = $_POST['phn'];
		      //$gender = $_POST['gender'];
			  //$birthdate = $_POST['birthdate'];
			   $penstion_id = $_POST['penstion_id'];
			   $hierd_date=$_POST['hierd_date'];
			   $marriage=$_POST['marriage'];
			   $total=$_POST['total_salary'];
			   $es=$_POST['es'];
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
		if($fetchs=mysqli_num_rows($resss)>0)
		{	
//update Employeee information
echo "<script>alert('Employee File Have Already existed!');
window.location='employee.php';
</script>";

}
else{
					//recover employee data on here 
					 $ins="insert into employee (id,fullname,gender,marriage,birthdate,department,position,hierd_date,education_status,basic_salary,mobile_allowance,house_allowance,position_allowance,transport_allowance,Total,phone_number,penstion_id,gurantie_quty) VALUES ('$zz','$fullname','$gender','$marriage','$bd','$department','$position','$hierd_date','$es','$bs','$ma','$ha','$pa','$ta','$total_salary','$phn','$penstion_id','0')";
					$result1 = mysqli_query($db,$ins) or die(mysqli_error($db));


					$delete="delete from out_employee where id='$zz'";
					$resdel=mysqli_query($db,$delete);



echo "<script>alert('Employee File Have Successfully Recoverd!');
window.location='employee.php';
</script>";

		}					}
?>	
	

