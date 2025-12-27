<?php

 ini_set('max_execution_time', 600);

session_start();
 include('../database/connection.php');
 //include('finished.php');
//$bssss=$_SESSION[$netsalary];
 $bbb=$_SESSION['username'];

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

  if(($ms!=$ma)||($ys!=$ya)){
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
  <a href="#" id="h" style="padding-left: 450px;"><button class="dropbtn"><?php echo"Welcome",","," ",$_SESSION['username']?></button></a>
 <div class="dropdown-content" style="margin-left:500px;">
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
    font-weight: bold;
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
  margin-left: 60x;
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

  <button class="btn btn-primary" onclick="printTable();"style="float: right;margin-top:38px;"><span class="glyphicon glyphicon-print"></span> Print</button>
      <form method="Post" action='payroll_history_search.php'outocomplete="off">
        <div style="float:right;margin-top:45px;margin-right:25px;">
        <input type="text" placeholder="Search data" name="search" style="border:1px solid black;font-weight: bold;t">
        <button name="submit" style="border-radius: 50px;font-weight:bold;font-size: 15px;">search</button>
</div>
      </form>
      <h3 style="margin-left:400px;font-family: gerogorian;"><span style="color: red;">*</span>Employee payroll History<span style="color: red;">*</span></h3>
<h3 style="text-align:;font-size: 18px;"></h3>
</div>


<table id="toPrint" class="table table-bordered">
      <thead class="alert-success">
  <tr class="static">

            <td>Id</td>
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
            <td style="width:115px;">Date</td>
                      
  </tr>
</thead>
<?php
 if(isset($_POST['submit'])){
          $search = $_POST['search'];
          $count=0;
            $query = $db->query("SELECT * FROM payroll_history WHERE (id LIKE'%$search%') || (fullname LIKE '%$search%') || (date='$search')|| (department LIKE '%$search%')");
  //$select="select*from payroll_history";
  //$query=mysqli_query($db,$select);
  while ($row=mysqli_fetch_array($query)) {
    $idd=$row['id'];
    $fullname=$row['fullname'];
    $department=$row['department'];
    $basic_salary=$row['basic_salary'];
    $abs=$row['absence'];
    $overtimee=$row['total_ot'];
    $total_allowance=$row['total_allowance'];
    $grosssalary=$row['gross_salary'];
    $taxx=$row['tax'];
    $pension=$row['penstion7'];
    $pension2=$row['penstion11'];
     $date=$row['date'];
      $netsalary=$row['net_salary'];
   
   echo'<tr>'; 
            echo'<td>'.$idd.'</td>';
              echo'<td >'.$fullname.'</td>';
              echo'<td>'.$department.'</td>';
              echo'<td>'.$basic_salary.'</td>'; 
             echo'<td>'.$abs.'</td>'; 
              echo'<td>'.$overtimee.'</td>';
                  echo'<td>'.$total_allowance.'</td>';
                  echo'<td>'.$grosssalary .'</td>';
              echo'<td>'.$taxx.'</td>';
               echo'<td >'.$pension.'</td>';
                 echo'<td>'.$pension2.'</td>';
           echo'<td>'.$netsalary.'</td>';
           echo'<td>'.$date.'</td>';

           echo'<tr>';
         }
            
            }
?>
    
</table> 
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