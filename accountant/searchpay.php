<?php
session_start();
 include('../database/connection.php');

 $bbb=$_SESSION['username'];
 $usertype=$_SESSION['usertype'];
 $idacc=$_SESSION['id'];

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
    /*
      function perventBack(){window.history.forward()};
      setTimeout("perventBack()",0);
      window.onunload=function(){null;}
      */
  </script> 
  <div class="header">
    <br>
     <div class="dropdown">
    <a href="accountant.php">Dashbord</a>
</div>
           <div class="dropdown">
    <a href="Payroll.php">Payroll</a>
</div>
 <div class="dropdown">
 <button class="dropbtn">Percent Penality</button>
 <div class="dropdown-content">
    <a href="percentpenality/percentpenality.php">Add Percent(%) Penality</a>
     <a href="percentpenality/penamonthpercent.php">PenalityHistory</a>
     </div>
     </div>
  <div class="dropdown">
 <button class="dropbtn">OtherPenality</button>
 <div class="dropdown-content">
    <a href="otherpenality/penamonth.php">Add Other Penality</a>
     <a href="otherpenality/otherpenality.php">Other PenalityHistory</a>
     </div>
     </div>
   <div class="dropdown">
  <a href="#" id="h" style="padding-left: 450px;"><button class="dropbtn"><?php echo"Welcome",","," ",$_SESSION['username']?></button></a>
 <div class="dropdown-content" style="margin-left:450px;">
   <a href="profile.php" >profile</a>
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
        height: 65px;
        width: 100%;
      margin-top: -10px;
      margin-left: -10px;
      padding-right: 20px;
      }
      .header a{
        color:black;
        text-decoration: none;
        margin-left: 40px;
        font-size: 20px;
  
        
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
.dropdown-content a:hover {background-color:#E5E8E8;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {
  display: block;
}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {
  background-color: #E5E8E8;
}
.dropbtn {
  margin-left: 20px;
  background-color:#E5E8E8;
  color: black;
  font-size: 18px;
  border: none;
  cursor: pointer;
  text-align: center;
  text-decoration: none;
}


  </style>
</head>
<body>
  <button class="btn btn-primary" onclick="printTable();"style="float: right;margin-top:20px;margin-right: 100px;"><span class="glyphicon glyphicon-print"></span> Print</button>
      <form method="Post" action='searchpay.php'outocomplete="off">
        <div style="float:right;margin-top:25px;margin-right:20px;">
        <input type="text" placeholder="Search data" name="search" style="border:1px solid black;font-weight: bold;t">
        <button name="submit" style="border-radius: 50px;font-weight:bold;font-size: 15px;">search</button>
</div>
      </form>
       <div style="margin-top: -10px;">
      <h3 style="margin-left:300px;font-family: gerogorian;"><span style="color: red;font-weight: bold;font-size: 25px;">*</span>Employee payroll system for specific Department<span style="color: red; font-size: 25px;font-weight: bold;">*</span></h3>
      </div>
<table id="toPrint" class="table table-bordered">
      <thead class="alert-success">
  <tr class="static">
    <td>Id</td>
      <td>Full Name</td>
        <td>Department</td>
        <td>position</td>
          <td>Basic Salary</td>
             <td style="width: 5px;">Absence</td>
               <td>OT</td>
            <td>Total Allowance</td>
                 <td>Gross Salary</td>
                  <td>Tax</td>
                  <td>Pension(7%)</td>
                  <td>Pension(11%)</td>
                  <td>Net Salary</td>
                  <td>Remark</td>
                    <td>signature</td>
                    <td>Action</td>
  </tr>
</thead>
<?php
$seldep="select*from acc_dept where id='$idacc' ";
$accdep=mysqli_query($db,$seldep);
$accfecth=mysqli_fetch_array($accdep);
$departmnt=$accfecth['department'];
  //$select="select*from employee where department='$departmnt' ";
   if(isset($_POST['submit'])){
          $search = $_POST['search'];
            $query=$db->query("SELECT * FROM employee WHERE (id LIKE'%$search%') || (fullname LIKE '%$search%') || (gender LIKE '%$search%') || (department LIKE '%$search%')  ORDER BY id asc");
  //$query=mysqli_query($db,$select);
  while ($row=mysqli_fetch_array($query)) {
    $idd=$row['id'];
    $position=$row['position'];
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

$abs=0;
    }


if ($wot=="") {
  // code...
}

$normalovertime=$not;
$weekendovertime=($wot*$novertime)*2;
$holidayovertime=($hot*$novertime)*2.5;

$absent=(int)$basicsalary/30;
//$abs=$absence*$absent;
$aaa=$absence+$early_out+$morning_absence;
//$absent=$basicsalary/30;
$abss=$aaa*$absent;
$abs=round($abss,2);

$overti=$normalovertime+$weekendovertime+$holidayovertime;
$overtimee=round($overti,2);
//END NORMAL OVERTIME
//pension start
//$basicsalary3=(int)$basicsalary-$abs;
 $pension=((int)$basicsalary*7)/100;
 $pension2=((int)$basicsalary*11)/100;
 //$totalpenstion=$pension+$pension2;



//pension end

//TAX CALCULATION

$grosssalary=($basicsalary-$abs+$overtimee+$total_allowance);

//pension end

//TAX CALCULATION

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

//$lateeee=$ll['late_balance'];

$netsa=((($basicsalary+$overtimee)-$abs)-$tax)-$pension+$total_allowance;
$taxx=round($tax,2);
$netsalary=round($netsa,2);
   echo'<tr>';
            
            echo'<td>'.$row['id'].'</td>';
              echo'<td>'.$row['fullname'].'</td>';
                echo'<td>'.$row['department'].'</td>';
                echo'<td>'.$row['position'].'</td>';
                  echo'<td>'.$row['basic_salary'].'</td>'; 
                   echo'<td>'.$abs .'</td>';
                        echo'<td>'.$overtimee.'</td>';
                  echo'<td>'.$total_allowance.'</td>';
              
                   
                  echo'<td>'.$grosssalary .'</td>';
                  //echo'<td>'.$lateee.'</td>'; 
                 
           
              echo'<td>'.$taxx.'</td>';
               echo'<td>'.$pension.'</td>';
                 echo'<td>'.$pension2.'</td>';
                      //echo'<td>'.$totalpenstion.'</td>';
                       //echo'<td>'.$penalittty.'</td>'; 
           echo'<td>'.$netsalary.'</td>';
           echo'<td>'.$result.'</td>'; 
           echo'<td>'.''.'</td>';  
?>
           <td><a href="detail.php?id=<?php echo $row['id'];?>&& net=<?php echo $netsalary;?>" style=" " ><button type="button" class="btn btn-primary">Detail</button></a></td>

          <?php     
                     echo'<tr>';


  }}

  ?>

</table>
  <b><button type="button" name="finish" class="btn btn-primary" style="float:right; margin-top:30px; color:green; width:10%; background-color:#cccfff;">Finish</button></b>

      
</body>
</html>
                          
             <?php
           if (isset($_POST['finish'])) {

$idddd=$row['id'];
$fn=$row['fullname'];
$dept=$row['department'];
$bs=$row['basic_salary'];
$llate=$row['late_balance'];




 $fin="insert into payroll_history(id,fullname,department,basic_salary,late_balance,penality,ot,tax,pension,net_salary)values
 ('$idddd','$fn' ,'$dept' ,'$bs' ,'$llate','$penalittty','$overtimee','$taxx','$pension','$netsalary')";
            $finish=mysqli_query($db,$fin);

            if ($finish) {
              echo "<script> alert('payroll inserted successfully')</script>";
            }
else{
   echo "<script> alert('does not inserted ')</script>";
}

           }
             ?>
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
