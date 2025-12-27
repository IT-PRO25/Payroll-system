<?php
session_start();
include('../../database/connection.php');
include('header.php');
$id=$_GET['id'];
  $select="select*from employee where id='$id'";
  $query=mysqli_query($db,$select);
  while ($row=mysqli_fetch_array($query)) {
    $idd=$row['id'];
    $position=$row['position'];
    $penality="select * from penality_month where id='$idd' ";
    $penalitty=mysqli_query($db,$penality);
    $pena=mysqli_fetch_array($penalitty);
    if (mysqli_num_rows($penalitty)>0) {
      $penalittty=$pena['amount'];
      //$ps=str_replace(',','',$)
    }
  
    else{
     $penalittty=0;
    }

    $la="select * from late where id='$idd' ";
    $lat=mysqli_query($db,$la);
    $late=mysqli_fetch_array($lat);
    if (mysqli_num_rows($lat)>0) {
      $lateee=$late['late_balance'];
    }
  
    else{
     $lateee=0;
    }


$mot="select * from attendance where id='$idd' ";
$ot=mysqli_query($db,$mot);
$rot=mysqli_fetch_array($ot);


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
if (mysqli_num_rows($ot)>0) {
    $wot=$rot['weekend_ot'];
$hot=$rot['holiday_ot'];
$absence=$rot['absent'];
$absent=(int)$basicsalary/30;
$abss=$absence*$absent;
$abs=round($abss,2);

    }
  
    else{
   $wot=0;
$hot=0;
$absence=0;

$abs=0;
    }


if ($wot=="") {
  // code...
}

$normalovertime=$not;
$weekendovertime=($wot*$novertime)*2;
$holidayovertime=($hot*$novertime)*2.5;

$absent=(int)$basicsalary/30;
$abs=$absence*$absent;

$overti=$normalovertime+$weekendovertime+$holidayovertime;
$overtimee=round($overti,2);

//END NORMAL OVERTIME
//pension start
$basicsalary3=(int)$basicsalary-$abs;
 $pension=((int)$basicsalary3*7)/100;
 $pension2=((int)$basicsalary3*11)/100;
 //$totalpenstion=$pension+$pension2;



//pension end

//TAX CALCULATION

if ((int)$basicsalary>0 && (int)$basicsalary<600) {
  $tax=(int)$basicsalary*0;
}
elseif($basicsalary>601 && $basicsalary<1650){
  $bsss=$basicsalary-$abs;
  $bss=$bsss+$overtimee+$total_allowance;
  $tax=($bss*0.1)-60;
}
elseif($basicsalary>1651 && $basicsalary<3200){
  $bsss=$basicsalary-$abs;
$bss=$bsss+$overtimee+$total_allowance;
  $tax=($bss*0.15)-142.50;
}
elseif($basicsalary>3201 && $basicsalary<5250){
  $bsss=$basicsalary-$abs;
 $bss=$bsss+$overtimee+$total_allowance;
  $tax=($bss*0.2)-302.50;
}
elseif($basicsalary>5251 && $basicsalary<7800){
  $bsss=$basicsalary-$abs;
  $bss=$bsss+$overtimee+$total_allowance;
  $tax=($bss*0.25)-565;
}
elseif($basicsalary>7801 && $basicsalary<10900){
  $bsss=$basicsalary-$abs;
$bss=$bsss+$overtimee+$total_allowance;
  $tax=($bss*0.3)-955;
}
elseif($basicsalary>10900){
  $bsss=$basicsalary-$abs;
$bss=$bsss+$overtimee+$total_allowance;
  $tax=($bss*0.35)-1500;
}

else{
  $tax=0;
}

//END TAX CALCULATION
$grosssalary=($basicsalary-$abs+$overtimee+$total_allowance);

//$lateeee=$ll['late_balance'];

$netsa=(((($basicsalary+$overtimee)-$abs)-$lateee)-$tax)-$pension+$total_allowance;
$taxx=round($tax,2);
$netsalary=round($netsa,2);
}
?>

  <!DOCTYPE html>
<html>
<head>
 <title>Accountant page</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" /></title>
   <script type="text/javascript">
      function perventBack(){window.history.forward()};
      setTimeout("perventBack()",0);
      window.onunload=function(){null;}
  </script> 

  <meta charset="utf-8">
  <link rel="stylesheet" href="../../admin/css/bootstrap.min.css">

<?php 
//session_start() :-this is not required becoase the session is already actine with in header on belowe include 
include('../../database/connection.php');
//include('header.php');
//include('../ind.php');
$id=$_GET['id'];
$query = "select * from employee
              WHERE
              id ='$id'";
             $result = mysqli_query($db, $query) or die(mysqli_error($db));
              while($row = mysqli_fetch_array($result))
              {   
                $zz= $row['id'];
                $fullname= $row['fullname'];
                $department=$row['department'];
                $bs=$row['basic_salary'];
                
              }
              
              $id = $_GET['id'];
 ?>
 <?php
 include('../../database/connection.php');
 if(isset($_POST['add'])){
  $amount=$_POST['amount'];
  $reason=$_POST['reason'];
  $person=$_POST['person'];
  $penality_by=$_POST['penality'];
  $id=$_GET['id']; 
$query = "select *from employee
              WHERE
              id ='$id'";
             $result = mysqli_query($db, $query) or die(mysqli_error($db));
            $row = mysqli_fetch_array($result);
   $zz= $row['id'];
 $fullname= $row['fullname'];
 $department=$row['department'];
$bs=$row['basic_salary'];
$bass=((($netsalary)-$penalittty)*$amount)/100;
$insert="insert into percent_history(id,fullname,department,basic_salary,net_pay,percent,amount,penality_by,person,reason)values('$zz','$fullname','$department','$bs','$netsalary','$amount','$bass','$penality_by','$person','$reason')";
$ins=mysqli_query($db,$insert);
$select="select*from percent_month where id='$id'";
$sel=mysqli_query($db,$select);
if (mysqli_num_rows($sel)>0) {
$ppp=mysqli_query($db,$select);
$feachbalance=mysqli_fetch_array($ppp);
$balance=$feachbalance['amount'];
$percents=$feachbalance['percent'];
$perc=(int)$percents+(int)$amount;
$bbb=$balance+$bass;
$update = 'UPDATE percent_month set fullname ="'.$fullname.'",
         department ="'.$department.'",amount="'.$bbb.'",reason="'.$reason.'",penality_by="'.$penality_by.'",person="'.$person.'",percent="'.$perc.'" where id="'.$id.'"';
$upd=mysqli_query($db,$update);
 echo "<script>alert('Account Successfully Created!');
window.location='percentpenality.php';
</script>";
}
else{
  $ii="insert into percent_month(id,fullname,department,basic_salary,net_pay,percent,amount,penality_by,person,reason)values('$zz','$fullname','$department','$bs','$netsalary','$amount','$bass','$penality_by','$person','$reason')";
$in=mysqli_query($db,$ii);
      echo "<script>alert('Account Successfully Created!');
window.location='percentpenality.php';
</script>";
}

//if ($ins&& $upd) {
//echo "<script>alert('Insert successfully')</script>";
//header('location:addpenality.php');
}
//}
 ?>
              
 <!doctype html>
 <!DOCTYPE html>
 <html>
 <head>
   <meta charset="utf-8">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title></title>
 </head>
 <body>

  <style type="text/css">

/* Style the label to display next to the inputs */
label {
  padding: 12px 12px 12px 0;
  display: inline-block;
}

/* Style the submit button */
#update {
     margin-left:400px;
    width: 120px;
    margin-top: 23px;
    border-radius: 10px;
    border: 1px solid #FF4B2B;
    background-color: #FF4B2B;
    color: #FFFFFF;
    font-size: 9px;
    font-weight: bold;
    padding: 10px 10px;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: transform 80ms ease-in;
}

/* Style the container */
.container {
  border-radius: 5px;
  background-color: white;
  padding: 20px;
  margin-left: 220px;
}

/* Floating column for labels: 25% width */
.col-25 {
  float: left;
  padding-left: 50px;
  width: 20%;
  margin-top: 6px;
}
.col-26 {
  float: left;
  padding-left: -100px;
  width: 26%;
  margin-top: 6px;
  margin-left: 8px;
}

/* Floating column for inputs: 75% width */
.col-75 {
  float: left;
  margin-left:-80px;
  width: 35%;
  margin-top: 20px;
}

/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;}
   
 </style>

  <div class="container">
  <div style="background-color: white;">
   <form role="form" method="post" autocomplete="off">
        <div style="float: left;width: 100%;">
   <div class="row">
      <div class="col-25">
        <label>Id:</label>
      </div>
      <div class="col-75">
       <input type="text"   name="id" value="<?php echo $zz; ?>" disabled>
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <label>fullname</label>
      </div>
      <div class="col-75">
       <input type="text"   name="fullname" value="<?php echo $fullname; ?> "disabled>
      </div>
    </div>
   <div class="row">
      <div class="col-25">
        <label>Department</label>
      </div>
      <div class="col-75">
       <input type="text"   name="department" value="<?php echo $department; ?>"disabled>
      </div>
    </div>
      <div class="row">
      <div class="col-25">
        <label>Basic_salary</label>
      </div>
      <div class="col-75">
       <input type="text"   name="bs" value="<?php echo $bs; ?>"disabled>
      </div>
      </div>
     </div>
    <div style="float: right;margin-top: -220px;width:68%;">
     
     <div class="row">
      <div class="col-26">
        <label>Percent</label>
      </div>
      <div class="col-75">
       <input type="number"name="amount" placeholder="Enter Percent'%'" required="" min="0">
      </div>
    </div>
      <div class="row">
      <div class="col-26">
 <label>Penality By</label>
</div>
<div class="col-75">
            <select name="penality"class="form-control" style="width: 55%;">
             <option value="" Hidden>Select-Action </option>
           
         
             <option value="administrator">Administrator</option>
             <option value="other">Other</option>
             </select>
           </div></div>
     <div class="row">
      <div class="col-26">
        <label>ያስተላለፈዉ አካል </label>
      </div>
      <div class="col-75">
       <input type="text"name="person" required="">
      </div>
    </div>

      <div class="row">
      <div class="col-26">
        <label>Penality Reason</label>
      </div>
      <div class="col-75">
       <input type="text"name="reason" required="">
      </div>
    </div>
</div>
</div>
</div>
<div>
    <button type="submit" name="add" id="update" style="text-decoration: none;">Add Penality</button>
     <a href="percentpenality.php" id="update"style="text-decoration: none; margin-left: 200px;">Close</a> 
   </div>
  </form>
 </body>
 </html>
 
                        