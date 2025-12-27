<?php
session_start();
 include('../database/connection.php');
 $bbb=$_SESSION['username'];
 //$bssss=$_SESSION[$netsalary];

if ($bbb=="") {
 header('location:../index.php');
}
?>

  <!DOCTYPE html>
<html>
<head>
 <title>finance page</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" /></title>
 <link rel="stylesheet" type="text/css" href="../admin/css/bootstrap.css"/>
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
  <a href="#" id="h" style="padding-left: 600px;"><button class="dropbtn"><?php echo"Welcome",","," ",$_SESSION['username']?></button></a>
 <div class="dropdown-content" style="margin-left:700px;">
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
}
.static{
  top:0;
   position: sticky;
   background:#ABEBC6;
   color: black;
}
/* The container <div> - needed to position the dropdown content */
.dropdown {

  position: relative;
  display: inline-block;
  font-weight: bold;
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
    font-weight: bold;
}

/* Change color of dropdown links on hover */
.dropdown-content a:hover {background-color: #70B27A;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {
  display: block;
}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {
  background-color: #3e8e41;
}
.dropbtn {
  margin-left: 20px;
  background-color:white;
  color: black;
  font-size: 15px;
  border: none;
  cursor: pointer;
  font-weight: bold;
  text-align: center;
  text-decoration: none;
}
/* Style the container */
.container {
  border-radius: 5px;
  padding: 0px;
   border: 0px solid black;  padding: 300px 10px;
   width: 1123px;
   margin-left: 60px;


}

/* Floating column for labels: 25% width */
.col-25 {
  float: left;
  padding-left: 40px;
  width: 40%;
  margin-top: 6px;
   font-weight: bold;
}
.col-26 {
  float: left;
  padding-left: -100px;
  width: 5%;
  margin-top: 6px;
  margin-right: -130px;
   font-weight: bold;
}

/* Floating column for inputs: 75% width */
.col-75 {
  float: left;
  margin-left:171px;
  width: 35%;
  margin-top: 8px;
 
}
.col-76 {
  float: left;
  margin-left:45px;
  width: 35%;
  margin-top: 10px;

}

  </style>
</head>
<body>
<hr style="border-top:1px dotted #ccc;margin-top: 3px;" />

  
  <a href="Payroll.php" name="back" value="Back" style="float:right;margin-right: 200px;font-weight: bold;border: 0px solid black;font-size: 24px;">Back</a>

<h3 style="text-align:;font-size: 25px;margin-left: 440px;font-family: gergorian;"><span style="color: red;">*</span>Detail personnel payroll information<span style="color: red;">*</span></h3>
<hr style="border:2px solid black;color: black;"></hr>
  <?php
$id=$_GET['id'];
$netss=$_GET['net'];
$select="select*from employee where id='$id' ";
$query=mysqli_query($db,$select);
$row=mysqli_fetch_array($query);

$id=$row['id'];
$fullname=$row['fullname'];
$basic_salary=$row['basic_salary'];

$position=$row['position_allowance'];
$transport=$row['transport_allowance'];
$house=$row['house_allowance'];
if ((int)$row['mobile_allowance']>0) {
$mobile=$row['mobile_allowance'];
}else{
  $mobile=0;
}
if((int)$row['position_allowance']>0) {
$position=$row['position_allowance'];
}else{
  $position=0;
}
if ((int)$row['transport_allowance']>0) {
$transport=$row['transport_allowance'];
}else{
  $transport=0;
}
if ((int)$row['house_allowance']>0) {
$house=$row['house_allowance'];
}
else{
$house=0;
}

$sss="select*from late where id='$id' ";
$qq=mysqli_query($db,$sss);
$rr=mysqli_fetch_array($qq);
if(mysqli_num_rows($qq)>0) {
      $llat=$rr['late_in'];
      $latebalance=$rr['late_balance'];
    }
  
    else{
     $llat=0;
     $latebalance=0;
    }


$penality="select*from penality_month where id='$id' ";
$pena=mysqli_query($db,$penality);
$ppp=mysqli_fetch_array($pena);
 if(mysqli_num_rows($pena)>0) {
      $penalittty=$ppp['amount'];

    }
  
    else{
     $penalittty=0;
 }
    $percent="select*from percent_month where id='$id' ";
$perc=mysqli_query($db,$percent);
$prc=mysqli_fetch_array($perc);
 if(mysqli_num_rows($perc)>0) {
      $percents=$prc['amount'];
      $perc=$prc['percent'];

    }
  
    else{
     $percents=0;
     $perc=0;
    }


$overtime="select*from attendance where id='$id' ";
$ot=mysqli_query($db,$overtime);
$ooo=mysqli_fetch_array($ot);
$basicsalary2=$row['basic_salary'];
if (mysqli_num_rows($ot)>0) {
$wot=$ooo['weekend_ot'];
$hot=$ooo['holiday_ot'];
$absent=$ooo['absent'];
$early_out=$ooo['early_out'];
$morning_absence=$ooo['morning_absence'];

}
else{
   $wot=0;
   $hot=0;
   $absent=0;
   $ac_work=0;
   $early_out=0;
   $morning_absence=0;
}
$basicsalary1=str_replace(',', '', $basicsalary2);
$basicsalary=intval($basicsalary1);
$novertime=(($basicsalary/30)/8)/60;
$normalt="select * from normal_ot where id='$id' ";
$nnnn=mysqli_query($db,$normalt);
$nor=mysqli_fetch_array($nnnn);
if (mysqli_num_rows($nnnn)>0) {
  $nottt=$nor['normal_ot'];
  $otlevel1=$nor['ot_level1'];
  $otlevel2=$nor['ot_level2'];

$otl111=($otlevel1*$novertime)*1.5;
$otl222=($otlevel2*$novertime)*1.75;

$otl1=round($otl111,2);
$otl2=round($otl222,2);

$notss=$otl1+$otl2;
$not=round($notss,2);
}
else{
  $not=0;
  $otl2=0;
  $otl1=0;
  $otlevel1=0;
  $otlevel2=0;
}

$normalovertime=$not;
$weekendovertime=($wot*$novertime)*2;
$holidayovertime=($hot*$novertime)*2.5;

$normal=round($normalovertime,2);
$weekend=round($weekendovertime,2);

$holidayy=round($holidayovertime,2);
 $pension=($basicsalary*7)/100;
 $pension2=($basicsalary*11)/100;
 $totalpenstion=$pension+$pension2;
 //$per=($percents*100)/$bssss;
 $total_abscence=$early_out+$absent+$morning_absence;


 ?> 

    <div>
 <div class="container">
        <div style="float: left; margin-left: 123px;margin-top: -280px;">
    <div class="row">
      <div class="col-25">
        <label>ID</label>
      </div>
      <div class="col-76">
  <?php echo $id;?> 
    </div>
  </div>

    <div class="row">
      <div class="col-25">
        <label>Fullname</label>
      </div>
      <div class="col-76">
        <div style="width:300px;">
<?php echo $fullname; ?>
</div>
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <label>Basic_Salary</label>
      </div>
      <div class="col-76">
  <?php echo $basic_salary; ?>            
      </div>
    </div>
       
 <div class="row">
      <div class="col-25">
<label>Total_penstion(18%)</label>
      </div>
      <div class="col-76">
   <?php echo $totalpenstion; ?>
      </div>
      </div>



<div class="row">
      <div class="col-25">
        <label>otlevel1(M)</label>
      </div>
      <div class="col-76">

<?php echo $otlevel1; ?>
      </div>
    </div>
     <div class="row">
      <div class="col-25">
        <label>Amount_(ETB):</label>
      </div>
      <div class="col-76">
<?php echo $otl1; ?>
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <label>otlevel2(M)</label>
      </div>
      <div class="col-76">
<?php echo $otlevel2; ?>
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <label>Amount_(ETB):</label>
      </div>
      <div class="col-76">
<?php echo $otl2; ?>
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <label>Normal_OT(ETB):</label>
      </div>
      <div class="col-76">
<?php echo $not; ?>
      </div>
    </div>

 <div class="row">
      <div class="col-25">
        <label>Weekend_OT(M):</label>
      </div>
      <div class="col-76">
<?php echo $wot; ?>
      </div>
    </div>
<div class="row">
      <div class="col-25">
        <label>Amount_(ETB):</label>
      </div>
      <div class="col-76">
<?php echo $weekend; ?>
      </div>
    </div>
<div class="row">
      <div class="col-25">
        <label>Holiday_OT(M):</label>
      </div>
      <div class="col-76">
<?php echo $hot; ?>
      </div>
    </div>

<div class="row">
      <div class="col-25">
        <label>Amount_(ETB):</label>
      </div>
      <div class="col-76">
<?php echo $holidayy; ?>
      </div>
    </div>
 <div class="row">
      <div class="col-25">
        <label>Total_OT(ETB):</label>
      </div>
      <div class="col-76">
   <?php echo($holidayy+$weekend+$not); ?>
      </div>
      </div>
 <div class="row">
      <div class="col-25">
        <label style="width: 200px;">Mobile_Allowance</label>
      </div>
      <div class="col-76">

            <?php echo $mobile;?>
      </div>
    </div>
      
</div>


<div style="float: right;margin-top: -280px; width:38%;">

     <div class="row">
      <div class="col-26">
        <label>Transport_Allowance</label>
      </div>
      <div class="col-75">
     <?php echo $transport; ?><br>
      </div>
    </div>

          <div class="row">
      <div class="col-26">
        <label style="width: 200%;">Position_Allowance</label>
      </div>
      <div class="col-75">
      <?php echo $position;?>
      </div>
    </div>
       <div class="row">
      <div class="col-26">
        <label>House_Allowance</label>
      </div>
      <div class="col-75">
   <?php echo $house; ?><br>
      </div>
    </div>



        <div class="row">
      <div class="col-26">
        <label style="width: 200%;">morning_absence(Day):</label>
      </div>
      <div class="col-75">
<?php echo $morning_absence;?>
      </div>
    </div>
         <div class="row">
      <div class="col-26">
        <label style="width: 200%;">Early_out(Day):</label>
      </div>
      <div class="col-75">
<?php echo $early_out;?>
      </div>
    </div>
       
      <div class="row">
      <div class="col-26">
        <label for="country">Absence(Day):</label>
      </div>   
      <div class="col-75">
<?php echo $absent;?>
 </div>
   </div >

     <div class="row">
       <div class="col-26">
        <label for="country">Total_abscence(Day):</label>
      </div>
      <div class="col-75" style="width:210px"> 
        <?php echo $total_abscence;?>
 
      </div>
    </div>



     <div class="row">
      <div class="col-26">
        <label  style="width:200px;">Late_per_minute</label>
      </div>
      <div class="col-75">
<?php echo $llat; ?>
      </div>
    </div>

    <div class="row">
      <div class="col-26">
        <label  style="width: 150px;">Amount_(ETB):</label>
      </div>
      <div class="col-75">
<?php echo $latebalance; ?>
      </div>
    </div>



 <div class="row">
      <div class="col-26">
        <label style="width:200px;">Percent_Penality(%)</label>
      </div>
      <div class="col-75">
<?php echo $perc; ?>
      </div>
      </div>
       <div class="row">
      <div class="col-26">
        <label style="width:200px;">Amount_(ETB):</label>
      </div>
      <div class="col-75">
<?php echo $percents; ?>
      </div>
    </div>
     <div class="row">
      <div class="col-26">
        <label style="width:200px;">penality_(ETB):</label>
      </div>
      <div class="col-75">
 <?php echo $penalittty; ?>
      </div>
    </div>



  <div class="row">
       <div class="col-26">
        <label for="country">Total_deduction:</label>
      </div>
      <div class="col-75" style="width:210px"> 
        <?php echo($penalittty+$percents+$latebalance);?>
 
      </div>
    </div>


    <div class="row">
       <div class="col-26">
        <label for="country">Net_salary before_deduction:</label>
      </div>
      <div class="col-75" style="width:210px"> 
        <?php echo $netss;?>
 
      </div>
    </div>

  <div class="row">
       <div class="col-26">
        <label for="country">Net_salary:</label>
      </div>
      <div class="col-75" style="width:210px"> 
        <?php echo($netss-($penalittty+$percents+$latebalance));?>
 
      </div>
    </div>
 
</div>
</div>


</body>
</html>
                       