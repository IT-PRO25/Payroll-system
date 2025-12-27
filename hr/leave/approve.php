<?php
  include('../../database/connection.php');
  if(isset($_POST['Approve'])){
$leave=$_POST['leave'];
$ii=$_POST['id'];
$fullname=$_POST['fullname'];
$gender=$_POST['gender'];
$dep=$_POST['department'];
//$position=$_POST['position'];
//$gender=$_POST['gender'];
//$pos=$_POST['pos'];
//$hd=$_POST['hierd_date'];
//$hierd_date_gregorian=$_POST['hierd_date_gregorian'];
//$requestdate=$_POST['date'];
$wys=$_POST['wys'];
$used_leave=$_POST['used_leave1'];
$currentleave=$_POST['currentleave'];
$startdate=$_POST['startdate'];
$enddate=$_POST['enddate'];
if($currentleave<$leave){
	echo"<script>alert('You Have Entered Exceed Than Your currentleave you Have !please Try Again');
                window.location='leave.php';
                </script>";
}

else{
	$currentleave2=$currentleave-$leave;
$insert2="insert into leavehistory(id,fullname,department,gender,workday,usedleave,currentleave,start_date,end_date)values('$ii','$fullname','$dep','$gender','$wys','$leave','$currentleave2','$startdate','$enddate')";
$result2=mysqli_query($db,$insert2);
$selec="select*from le where id='$ii'";
$rese=mysqli_query($db,$selec);
$sels=mysqli_fetch_array($rese);

if(mysqli_num_rows($rese)>0){
	$current_leave=$sels['current_leave'];
$used_leave=$sels['used_leave'];
$useleave=(int)$used_leave+(int)$leave;
$curleave=(int)$current_leave-(int)$leave;
$currentleave1=(int)$currentleave-$leave;
$update='UPDATE le set fullname="'.$fullname.'",gender="'.$gender.'",department="'.$dep.'",used_leave="'.$useleave.'",current_leave="'.$curleave.'" where id="'.$ii.'"';
	$updates=mysqli_query($db,$update);

	echo"<script>alert('Employee Leave Successfully Approved ');
                window.location='leave.php';
                </script>";
}

else{
	$currentleave1=(int)$currentleave-$leave;
	$insert="insert into le(id,fullname,gender,department,used_leave,current_leave,start_date,end_date)values('$ii','$fullname','$gender','$dep','$leave','$currentleave1','$startdate','$enddate')";
$result=mysqli_query($db,$insert);

echo"<script>alert('Employee Leave Successfully Approved ');
                window.location='leave.php';
                </script>";
}
}
}
  ?>
