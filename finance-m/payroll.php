<?php

 ini_set('max_execution_time', 600);

session_start();
 include('../database/connection.php');
 //include('finished.php');
//$bssss=$_SESSION[$netsalary];
 $bbb=$_SESSION['username'];
if(isset($_SESSION['$sss'])){
   $date=$_SESSION['$sss'];
}

if ($bbb=="") {
 header('location:../index.php');
}

?>

  <!DOCTYPE html>
<html>
<head>
 <title>finance page</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" /></title>
   <link rel="stylesheet" type="text/css" href="../hr/css/bootstrap.css"/>
   <script type="text/javascript">
      function perventBack(){window.history.forward()};
      setTimeout("perventBack()",0);
      window.onunload=function(){null;}
  </script> 
  <div class="header">
    <br>
      <a href="ind.php">Dashboard</a>&nbsp;&nbsp;&nbsp;&nbsp;
    <a href="payroll.php">Payroll</a>&nbsp;&nbsp;&nbsp;&nbsp;
 <a href="assigndept.php">Assign Department</a>
 <div class="dropdown">
  <button class="dropbtn">History</button>
 <div class="dropdown-content">
  <?php
  $s="1111-12-12";
  $selec="select date from payroll_history order by date desc";
  $quer=mysqli_query($db,$selec);
  while($rss=mysqli_fetch_array($quer))
  {
      $se=strtotime($s);
  $ms=date('F',$se);
  $ys=date('Y',$se);

      $accepted=strtotime($rss['date']);
  $ma=date('F',$accepted);
  $ya=date('Y',$accepted);

  if(($ms!=$ma) || ($ys!=$ya)){
    $da=$rss['date'];
      $de=strtotime($da);
  $month=date('F',$de);
  $year=date('Y',$de);


  ?>
<a href="payroll_history.php? & dat=<?php echo $rss['date'];?>"><?php echo $month.'/'.$year;
  ?></a>
<?php } $s=$da;
}
?>

     </div>
   </div>
 <div class="dropdown">
  <a href="#" id="h" style="padding-left: 350px; color: black;"><button class="dropbtn"><?php echo"Welcome",","," ",$_SESSION['username']?></button></a>
 <div class="dropdown-content" style="margin-left:350px;">
   <a href="profile.php" >Change Password</a>
    <a href="../index.php" >logout</a>
     </div>
   </div>   
  </div>
  <meta charset="utf-8">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <style type="text/css">
     .header a #h{
        padding-left: 30px;
        font-size: 40px;
    }
      .header{
        background-color:#E5E8E8;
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
        font-size: 18px;
  
        
      }
     body{
       background-color:white ;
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
}
.static{
  top:0;
   position: sticky;
   background:#ABEBC6;
   color: black;
   font-weight: bold;
}
/* The container <div> - needed to position the dropdown content */
.dropdown {

  position: relative;
  display: inline-block;

}

/* Dropdown Content (Hidden by Default) */
.dropdown-content {
  display: none;
  position: absolute;
  background-color: #f9f9f9;
  min-width: 240px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
  text-decoration: none;

}
/* Links inside the dropdown */
.dropdown-content a {
  color: black;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
    margin-left: -12px;
   
}

/* Change color of dropdown links on hover */
.dropdown-content a:hover {background-color: #E5E8E8;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {
  display: block;
}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {
  background-color: #E5E8E8;
}
.dropbtn {
  margin-left: 70px;
  background-color:#E5E8E8;
  font-size: 18px;
  border: none;
  cursor: pointer;
  text-align: center;
  text-decoration: none;
  color: black;
}

  </style>
</head>
<body>

  <button class="btn btn-primary" onclick="printTable();"style="float: right;margin-top:38px;"><span class="glyphicon glyphicon-print"></span> Print</button>
      <form method="Post" action='searchpayroll.php'outocomplete="off">
        <div style="float:right;margin-top:45px;margin-right:25px;">
        <input type="text" placeholder="Search data" name="search" style="border:1px solid black;font-weight: bold;t">
        <button name="submit" style="border-radius: 50px;font-weight:bold;font-size: 15px;">search</button>
</div>
      </form>
      <h3 style="margin-left:400px;font-family: gerogorian;"><span style="color: red;">*</span>Employee payroll system<span style="color: red;">*</span></h3>
<h3 style="text-align:;font-size: 18px;"></h3>
<div>
  <!-- for finished-->
<a type="button" class="btn btn-primary" data-target="#modal_confirm"  data-toggle="modal"  style="text-decoration: none;margin-top:-28px;float:left; letter-spacing: 1px;"><span class="glyphicon glyphicon-edit"></span> &nbsp;Finished</a>
<!--End of Finshid-->

<!--for Export-->
<a type="button" class="btn btn-primary" data-target="#modalexport" data-toggle="modal"  style="text-decoration: none;margin-top:-28px;float:right;margin-right: 770px;font-size: 15px;width: 90px;text-align:center;letter-spacing: 2px;"><span class="glyphicon glyphicon-export"></span>Export</a>
<!--End of Export-->

</div>
</div>

<!--for finished  modal-->
    <div class="modal fade" id="modal_confirm" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
        </div>
        <div class="modal-body">
          <center><h4><span style="color: red;">*</span>Have You Finished Monthly Personnel Payroll?<span style="color: red;">*</span></h4></center>
        </div>
        <div class="modal-footer">
           <form method="post" action="payroll.php">
          <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
            <?php
  echo '<button type="submit" class="btn btn-success" name="finished">Yes</button>';
?>
</form>
   </div>
      </div>
    </div>
  </div>

<!--End of finshid  confirmation-->

<!--for Export Modal-->
    <div class="modal fade" id="modalexport" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
        </div>
        <div class="modal-body">
          <center><h4><span style="color: red;">*</span>Are You Ready To Export?<span style="color: red;">*</span></h4></center>
        </div>
        <div class="modal-footer">
           <form method="post" action="export.php">
          <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
<a href="export.php" class="btn btn-success">Yes</a>
</form>
   </div>
      </div>
    </div>
  </div>
<!--for export End-->

<table id="toPrint" class="table table-bordered">
      <thead class="alert-success">
  <tr class="static">
   <td>#</td>
    <td>Emp ID</td>
      <td>Full Name</td>
        <td>Department</td>
          <td style="width:155px;">Basic Salary</td>
                <td style="width: 5px;">Absence</td>
                             <td>OT</td>
            <td >Total Allowance</td>
                 <td style="width:175px;">Gross Salary</td>
                  <td>Tax</td>
                  <td>Pension(7%)</td>
                  <td>Pension(11%)</td>
                    <td style="width:115px;">Net Salary</td>
                       <td class="remark">Remark<input type="checkbox" name="remark" checked ></td>
                        <td class="signature">signature<input type="checkbox" name="signature" checked ></td>
                         <td class="Action">Action<input type="checkbox" name="Action" checked ></td>

  </tr>
</thead>
<?php
$cc=1;
  $select="select*from employee";
  $query=mysqli_query($db,$select);
  while ($row=mysqli_fetch_array($query)) {
    $idd=$row['id'];
    $fullname=$row['fullname'];
    $department=$row['department'];
    $basic_salary=$row['basic_salary'];
$penality="select * from penality_month where id='$idd' ";
    $penalitty=mysqli_query($db,$penality);
    $pena=mysqli_fetch_array($penalitty);
    
    $la="select * from late where id='$idd' ";
    $lat=mysqli_query($db,$la);
    $late=mysqli_fetch_array($lat);

  if (mysqli_num_rows($penalitty)>0) {
$penalityy=$pena['amount'];
}  
$percent="select*from percent_month where id='$idd' ";
$perc=mysqli_query($db,$percent);
$prc=mysqli_fetch_array($perc);
 if (mysqli_num_rows($perc)>0) {
  $percents=$prc['amount'];
  if(((($percents)>0)||($penalityy)>0)){
    $result="*";
  }}
  elseif((mysqli_num_rows($lat)>0))
    {
      $lateee=$late['late_in'];
      if($lateee>0){
      $result="**";
    }}
  else{
    $result="";
  }
$mot="select * from attendance where id='$idd' ";
$ot=mysqli_query($db,$mot);
$rot=mysqli_fetch_array($ot);
if($rot){
$date=$rot['date'];
$early_out=$rot['early_out'];
$morning_absence=$rot['morning_absence'];
}else{
  $date=null;
  $early_out=0;
  $morning_absence=0;
}
$normalt="select * from normal_ot where id='$idd' ";
$nnnn=mysqli_query($db,$normalt);
$nor=mysqli_fetch_array($nnnn);
$ss=$row['basic_salary'];
$mobile=$row['mobile_allowance'];
$position=$row['position_allowance'];
$transport=$row['transport_allowance'];
$house=$row['house_allowance'];
$basicsalary1=str_replace(',','', $ss);
$basicsalary=intval($basicsalary1);
$mobile1=str_replace(',','', $mobile);
$mobile2=intval($mobile1);
$position1=str_replace(',','', $position);
$position2=intval($position1);
$house1=str_replace(',','', $house);
$house2=intval($house1);
$transport1=str_replace(',','', $transport);
$transport2=intval($transport1);
$total_allowance=$mobile2+$position2+$transport2+$house2;
$pensionn=$row['penstion_id'];
//OVERTIME MODULE
if ($basicsalary=="") {
  $basicsalary=0;
}
$novertime=(($basicsalary/30)/8)/60;
if (mysqli_num_rows($nnnn)>0) {
  $nottt=$nor['normal_ot'];
  $otlevel1=$nor['ot_level1'];
  $otlevel2=$nor['ot_level2'];
$otl1=($otlevel1*$novertime)*1.5;
$otl2=($otlevel2*$novertime)*1.75;
$not=$otl1+$otl2;
}
else{
  $not=0;
}
/* hierd date and attendance date difference*/
$select33="select*from employee where id='$idd'";
$res=mysqli_query($db,$select33);
$row=mysqli_fetch_array($res);

/*date conversation
$datetime3 =strtotime('2056-13-2');
$yy=date('Y',$datetime3);
$m=date('m',$datetime3);
$d=date('d',$datetime3);
$yerr=str_replace(',','', $yy);
$year=intval($yerr);
$dayy=str_replace(',','', $d);
$day=intval($dayy);
$monn=str_replace(',','', $m);
$month=intval($monn); */
//echo $day.'-'.$month.'-'.$year;
 $mess='2019-13-1';
 $d=mb_substr($mess, 8,2);
  $m=mb_substr($mess, 5,2);
  $yy=mb_substr($mess, 0,4);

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

       else if($month==12)
    {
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
}//non leap end

$sss=$year."-".$month."-".$day;
//echo $sss;

//end of date conversation

$datetime3 = $row['hierd_date'];
$datetime4 = date('y-m-d', strtotime($datetime3));
$datetime1 = date_create($datetime4);
$datetime2 = date_create($date);
$interval = date_diff($datetime1, $datetime2);
$wy=$interval->format('%a');//end of difference
if(mysqli_num_rows($ot)>0) {
$absence=$rot['absent'];
$wot=$rot['weekend_ot'];
$hot=$rot['holiday_ot'];
  if($wy<28)
  { 
$absent22=30-$wy;
$absent=$absent22+$absence;
$aaa=$absent+$early_out+$morning_absence;
$absent33=(int)$basicsalary/30;
$abss=$aaa*$absent33;
$abs=round($abss,2);

    }else{
 //$absent=$absence;
$absent=(int)$basicsalary/30;
$aaa=$absence+$early_out+$morning_absence;
$abss=$aaa*$absent;
$abs=round($abss,2);
    }

  }
  
    else{
   $wot=0;
$hot=0;
$absence=0;
$date=0;

$abs=0;
    }


if ($wot=="") {
  // code...
}

$normalovertime=$not;
$weekendovertime=($wot*$novertime)*2;
$holidayovertime=($hot*$novertime)*2.5;

$aaa=$absence+$early_out+$morning_absence;
$absent=$basicsalary/30;
$abss=$aaa*$absent;
$abs=round($abss,2);
$overti=$normalovertime+$weekendovertime+$holidayovertime;
$overtimee=round($overti,2);

//END NORMAL OVERTIME
//pension start
 $pension=((int)$basicsalary*7)/100;
 $pension2=((int)$basicsalary*11)/100;
//pension end
//TAX CALCULATION
$grosssalary=($basicsalary-$abs+$overtimee+$total_allowance);
if ($grosssalary>0 && (int)$grosssalary<600) {
  $tax=(int)$grosssalary*0;
}
elseif($grosssalary>601 && $grosssalary<1650){
  //$bsss=$grosssalary-$abs;
  //$bss=$bsss+$overtimee+$total_allowance;
  $tax=($grosssalary*0.1)-60;
}
elseif($grosssalary>1651 && $grosssalary<3200){
  //$bsss=$basicsalary-$abs;
//$bss=$bsss+$overtimee+$total_allowance;
  $tax=($grosssalary*0.15)-142.50;
}
elseif($grosssalary>3201 && $grosssalary<5250){
  //$bsss=$basicsalary-$abs;
 //$bss=$bsss+$overtimee+$total_allowance;
  $tax=($grosssalary*0.2)-302.50;
}
elseif($grosssalary>5251 && $grosssalary<7800){
  //$bsss=$basicsalary-$abs;
  //$bss=$bsss+$overtimee+$total_allowance;
  $tax=($grosssalary*0.25)-565;
}
elseif($grosssalary>7801 && $grosssalary<10900){
  //$bsss=$basicsalary-$abs;
//$bss=$bsss+$overtimee+$total_allowance;
  $tax=($grosssalary*0.3)-955;
}
elseif($grosssalary>10900){
  //$bsss=$basicsalary-$abs;
//$bss=$bsss+$overtimee+$total_allowance;
  $tax=($grosssalary*0.35)-1500;
}

else{
  $tax=0;
}

//END TAX CALCULATION
$grosssalary=($basicsalary-$abs+$overtimee+$total_allowance);

$netsa=((($basicsalary+$overtimee)-$abs)-$tax)-$pension+$total_allowance;
$taxx=round($tax,2);
$netsalary=round($netsa,2);
   echo'<tr>'; 
   echo'<td>'.$cc.'</td>';
            echo'<td name="id">'.$row['id'].'</td>';
              echo'<td name="fullname">'.$row['fullname'].'</td>';
              echo'<td name="department">'.$row['department'].'</td>';
              echo'<td name="basic_salary">'.$row['basic_salary'].'</td>'; 
             echo'<td name="abs">'.$abs .'</td>'; 
              echo'<td name="overtimee">'.$overtimee.'</td>';
                  echo'<td name="total_allowance">'.$total_allowance.'</td>';
                  echo'<td name="grosssalary">'.$grosssalary .'</td>';
                  //echo'<td>'.$lateee.'</td>'; 
              echo'<td name="taxx">'.$taxx.'</td>';
               echo'<td name="pension">'.$pension.'</td>';
                 echo'<td name="pension2">'.$pension2.'</td>';
                      //echo'<td>'.$totalpenstion.'</td>'; 
           echo'<td name="netsalary">'.$netsalary.'</td>';
                    echo'<td class="remark">'.$result.'</td>';
           echo'<td class="signature">'.''.'</td>';  
?>
           <td><a href="detail.php?id=<?php echo $row['id'];?> & net=<?php echo $netsalary;?>" style=" " ><button type="button" style="background-color: #2E86C1;color: white;border: 0px;font-weight: bold;" class="Action">Detail</button></a></td>

          <?php     
                     echo'<tr>';
$cc++;

  }

  ?>

</table>
  <b><h3 style=" margin-top:30px; text-align: center;font-family: cursive;">No More Searched Data Found!</h3></b>



  <?php  //this is way of insert payroll data into payroll history
  $select="select*from employee";
  $query=mysqli_query($db,$select);
  while ($row=mysqli_fetch_array($query)) {
    $idd=$row['id'];
    $fullname=$row['fullname'];
    $department=$row['department'];
    $basic_salary=$row['basic_salary'];
$penality="select * from penality_month where id='$idd' ";
    $penalitty=mysqli_query($db,$penality);
    $pena=mysqli_fetch_array($penalitty);
    
    $la="select * from late where id='$idd' ";
    $lat=mysqli_query($db,$la);
    $late=mysqli_fetch_array($lat);

  if (mysqli_num_rows($penalitty)>0) {
$penalityy=$pena['amount'];
}  
$percent="select*from percent_month where id='$idd' ";
$perc=mysqli_query($db,$percent);
$prc=mysqli_fetch_array($perc);
 if (mysqli_num_rows($perc)>0) {
  $percents=$prc['amount'];
  if(((($percents)>0)||($penalityy)>0)){
    $result="*";
  }}
  elseif((mysqli_num_rows($lat)>0))
    {
      $lateee=$late['late_in'];
      if($lateee>0){
      $result="**";
    }}
  else{
    $result="";
  }
$mot="select * from attendance where id='$idd' ";
$ot=mysqli_query($db,$mot);
$rot=mysqli_fetch_array($ot);
if($rot){
$date=$rot['date'];
$early_out=$rot['early_out'];
$morning_absence=$rot['morning_absence'];
}else{
  $date=null;
  $early_out=0;
  $morning_absence=0;
}
$normalt="select * from normal_ot where id='$idd' ";
$nnnn=mysqli_query($db,$normalt);
$nor=mysqli_fetch_array($nnnn);
$ss=$row['basic_salary'];
$mobile=$row['mobile_allowance'];
$position=$row['position_allowance'];
$transport=$row['transport_allowance'];
$house=$row['house_allowance'];
$basicsalary1=str_replace(',','', $ss);
$basicsalary=intval($basicsalary1);
$mobile1=str_replace(',','', $mobile);
$mobile2=intval($mobile1);
$position1=str_replace(',','', $position);
$position2=intval($position1);
$house1=str_replace(',','', $house);
$house2=intval($house1);
$transport1=str_replace(',','', $transport);
$transport2=intval($transport1);
$total_allowance=$mobile2+$position2+$transport2+$house2;
$pensionn=$row['penstion_id'];
//OVERTIME MODULE
if ($basicsalary=="") {
  $basicsalary=0;
}
$novertime=(($basicsalary/30)/8)/60;
if (mysqli_num_rows($nnnn)>0) {
  $nottt=$nor['normal_ot'];
  $otlevel1=$nor['ot_level1'];
  $otlevel2=$nor['ot_level2'];
$otl1=($otlevel1*$novertime)*1.5;
$otl2=($otlevel2*$novertime)*1.75;
$not=$otl1+$otl2;
}
else{
  $not=0;
}
/* hierd date and attendance date difference*/
$select33="select*from employee where id='$idd'";
$res=mysqli_query($db,$select33);
$row=mysqli_fetch_array($res);
//$hierd=$row['hierd_date'];
//$string="10-1-2020";// can bein any formt
//echo date('d M Y', strtotime($string));
$datetime3 = $row['hierd_date'];
$datetime4 = date('y-m-d', strtotime($datetime3));
$datetime1 = date_create($datetime4);
$datetime2 = date_create($date);
$interval = date_diff($datetime1, $datetime2);
$wy=$interval->format('%a');//end of difference
if(mysqli_num_rows($ot)>0) {
$absence=$rot['absent'];
$wot=$rot['weekend_ot'];
$hot=$rot['holiday_ot'];
  if($wy<28)
  { 
$absent22=30-$wy;
$absent=$absent22+$absence;
$aaa=$absent+$early_out+$morning_absence;
$absent33=(int)$basicsalary/30;
$abss=$aaa*$absent33;
$abs=round($abss,2);

    }else{
 //$absent=$absence;
$absent=(int)$basicsalary/30;
$aaa=$absence+$early_out+$morning_absence;
$abss=$aaa*$absent;
$abs=round($abss,2);
    }

  }
  
    else{
   $wot=0;
$hot=0;
$absence=0;
$date=0;

$abs=0;
    }


if ($wot=="") {
  // code...
}

$normalovertime=$not;
$weekendovertime=($wot*$novertime)*2;
$holidayovertime=($hot*$novertime)*2.5;

$aaa=$absence+$early_out+$morning_absence;
$absent=$basicsalary/30;
$abss=$aaa*$absent;
$abs=round($abss,2);
$overti=$normalovertime+$weekendovertime+$holidayovertime;
$overtimee=round($overti,2);

//END NORMAL OVERTIME
//pension start
 $pension=((int)$basicsalary*7)/100;
 $pension2=((int)$basicsalary*11)/100;
//pension end
//TAX CALCULATION
$grosssalary=($basicsalary-$abs+$overtimee+$total_allowance);
if ($grosssalary>0 && (int)$grosssalary<600) {
  $tax=(int)$grosssalary*0;
}
elseif($grosssalary>601 && $grosssalary<1650){
  //$bsss=$grosssalary-$abs;
  //$bss=$bsss+$overtimee+$total_allowance;
  $tax=($grosssalary*0.1)-60;
}
elseif($grosssalary>1651 && $grosssalary<3200){
  //$bsss=$basicsalary-$abs;
//$bss=$bsss+$overtimee+$total_allowance;
  $tax=($grosssalary*0.15)-142.50;
}
elseif($grosssalary>3201 && $grosssalary<5250){
  //$bsss=$basicsalary-$abs;
 //$bss=$bsss+$overtimee+$total_allowance;
  $tax=($grosssalary*0.2)-302.50;
}
elseif($grosssalary>5251 && $grosssalary<7800){
  //$bsss=$basicsalary-$abs;
  //$bss=$bsss+$overtimee+$total_allowance;
  $tax=($grosssalary*0.25)-565;
}
elseif($grosssalary>7801 && $grosssalary<10900){
  //$bsss=$basicsalary-$abs;
//$bss=$bsss+$overtimee+$total_allowance;
  $tax=($grosssalary*0.3)-955;
}
elseif($grosssalary>10900){
  //$bsss=$basicsalary-$abs;
//$bss=$bsss+$overtimee+$total_allowance;
  $tax=($grosssalary*0.35)-1500;
}

else{
  $tax=0;
}

//END TAX CALCULATION
$grosssalary=($basicsalary-$abs+$overtimee+$total_allowance);

$netsa=((($basicsalary+$overtimee)-$abs)-$tax)-$pension+$total_allowance;
$taxx=round($tax,2);
$netsalary=round($netsa,2);
  
   if(isset($_POST['finished']))
   {
$select="select date from payroll_history where id='$idd' order by date desc ";
$sel=mysqli_query($db,$select);
$fetch=mysqli_fetch_array($sel);
if($fetch>0){
$resss=$fetch['date'];  
}else{
$resss=12-12-1700;
}
$todayy=date('Y-m-d');
$da4 = date('y-m-d', strtotime($resss));
$da1 = date_create($da4);
$da2 = date_create($todayy);
$in = date_diff($da1, $da2);
$ins=$in->format('%a');
if($ins!=0)
{
   $insert="insert into payroll_history(id,fullname,department,basic_salary,absence,total_ot, total_allowance,gross_salary,tax, penstion7,penstion11,net_salary) values ('$idd','$fullname','$department','$basic_salary','$abs','$overtimee','$total_allowance','$grosssalary','$taxx','$pension','$pension2','$netsalary')";
      $res=mysqli_query($db,$insert);
}
else{
   echo"<script>alert('Have already Existed');
  window.location='payroll.php';
  </script>";
   }
 }

 }
   ?>


</body>
</html>              
      
              <script>   
 function printTable(){
 var divToPrint=document.getElementById("toPrint");
 divToPrint.setAttribute('border', '1px');
 divToPrint.setAttribute('cellpadding', '5');
 newWin= window.open("");
 newWin.document.write("<h3 style='padding-left:400px;color:green;'>SUPER DOUBLE 'T' GENERAL TRADING PLC.</h3>");

 newWin.document.write(divToPrint.outerHTML);
  newWin.document.write("<h3 style='padding-bottom:-100px;'>Prepared By:<?php echo $_SESSION['username']?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Approved by:<?php echo'Ato','Eskinder(F.manager)';?></h3>");
    newWin.document.write("<h3 style='padding-bottom:-100px;'>Signature:____________&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signature:____________</h3>");
 newWin.print();
 newWin.close();
 }

 $('btnprint').on('click',function(){
 printData();
 })
 </script>
 <script src="../hr/js/jquery-3.2.1.min.js"></script>
  <script src="../hr/js/bootstrap.js"></script>

   <script type="text/javascript">
  $("input:checkbox:not(:checked)").each(function() {
    var column = "table ." + $(this).attr("name");
    $(column).hide();
});

$("input:checkbox").click(function(){
    var column = "table ." + $(this).attr("name");
    $(column).toggle();
});
 </script>