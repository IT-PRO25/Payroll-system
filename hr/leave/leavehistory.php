
	<link rel="stylesheet" type="text/css" href="../css/bootstrap.css"/>
<?php
include('header.php');
include('../../database/connection.php');


?>
<a href="leave.php" style="float: right;margin-right: 15px;margin-bottom: 10px;margin-top: 24px;border: 1px solid black;font-weight: bold;"><button>Back</button></a>
<div style="float: right;margin-right: 30px;margin-top: 23px;">
 <form method="Post" action='searchleavehistory.php'>
        <input type="text" placeholder="Search data" name="search"style="border: 1px solid black;">
        <button name="submit" style="border-radius: 50px;font-weight: bold;font-size: 17px;background: orange;">search</button>
      </form>
  </div>
    <!--end of search-->
<h3 style="text-align: center;font-family: gergorian;"><span style="color:red;">*</span>Employee Leave History<span style="color:red;">*</span></h3>	
		<table class="table table-bordered">
			<thead class="alert-success">
				<tr class="static">
	         <th># </th>
					<th>Emp ID</th>
					<th width="10%">fullname</th>
					<th>Gender</th>
					<th>department</th>
					<th>position</th>
					<th>Hired date</th>
					<th>Greigorian Date</th>
					<th>Worked Day</th>
					<th>Used Leave</th>
					<th>Current Leave</th>	
					<th>Date</th>		
				</tr>
			</thead>


<?php
 
$sele="select *from leavehistory";
$q=mysqli_query($db,$sele);
$cc=1;
	while ($row=mysqli_fetch_array($q)) {
		$id=$row['id'];
	if (mysqli_num_rows($q)>0) {
$select="select*from employee where id='$id'";
             $result = mysqli_query($db, $select) or die(mysqli_error($db));
             $fetch = mysqli_fetch_array($result);
             if($result){
 
	$used=$row['usedleave'];
	$current=$row['currentleave'];
	$id=$row['id'];
	$fullname=$row['fullname'];
	$gender=$row['gender'];
	$department=$row['department'];
	$position=$fetch['position'];
	$workday=$row['workday'];
	$date1=$row['date'];
  $date2=$fetch['hierd_date'];
}
               
 else{
	$used_leave1="";
	$id="";
	$fullname="";
	$gender="";
	$department="";
	$position=="";
	$date1="";
	$date2=="";

}
echo '<tr>';
          echo'<td>'.$cc.'</td>';
				  echo'<td>'.$id.'</td>';
					echo'<td>'.$fullname.'</td>';
					echo'<td>'.$gender.'</td>';
					echo'<td>'.$department.'</td>';
				  echo'<td>'.$position.'</td>';
					echo'<td>'.$date2.'</td>';
					echo'<td>'.$fetch['hierd_date_gregorian'].'</td>';
					echo'<td>'.$workday.'</td>';
					echo'<td>'.$used.'</td>';
					echo'<td>'.$current.'</td>';
					echo'<td>'.$date1.'</td>';

 
 }
 $cc++;
}

?>
		
			
</table>
