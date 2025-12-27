<?php
session_start();
 include('../database/connection.php');
?>
  <!DOCTYPE html>
<html>
<head>
 <title>Late system</title>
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
    <a href="penality.php">Dashboard</a>&nbsp;&nbsp;&nbsp;&nbsp;
    <a href="viewlate.php">late Time</a> 
 <a href="viewlatee.php">late History</a>
  
 <div class="dropdown">
  <a href="#" id="h" style="padding-left: 650px;"><button class="dropbtn"><?php echo"Welcome",","," ",$_SESSION['username']?></button></a>
 <div class="dropdown-content" style="margin-left:650px;">
   <a href="profile.php" >Change Password</a>
    <a href="../index.php" >logout</a>
     </div>
   </div>  
        
  </div>
  <meta charset="utf-8">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <style type="text/css">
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
         .header a:hover {
        background-color:#E5E8E8;
        text-decoration: none;
        
      
  
        
      }
     body{
       background-color:white ;
     }
       
      .table{
        width:px;
        padding: 100px;
      }

.count{
 padding-left: 40px;
 padding-top: 30px;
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

.dropbtn {
  color: black;
  font-size: 18px;
  border: none;
  cursor: pointer;
  text-align: center;
  text-decoration: none;
  background-color: #E5E8E8;
}
.static{
  top:0;
   position: sticky;
   background:#ABEBC6;
   color: black;
}

.dropdown-content a:hover {
  background-color:#E5E8E8;
}
  </style>

<link rel="stylesheet" type="text/css" href="../admin/css/bootstrap.css"/>
</head>
<body>
<hr style="border-top:1px dotted #ccc;margin-top: 3px;" />
<div style="float:right; margin-top:6px;margin-right: 260px;">
<form method="post" action="searchmonthlate.php" autocomplete="off">                                    
  <input type="text" name="Search" placeholder="Search Data">
<button name="submit" style="font-weight: bold;border-radius: 50px;background: orange;">search</button>
   </form></div>
</div>

<hr style="border-top:1px dotted #ccc;" />
  <div style="margin-top:-25px;">
<h3 style="font-size: 20px;text-align:center;font-family: gergorian;font-size: 25px;"><span style="color: red;">*</span>Employee Late Per Month<span style="color: red;">*</span></h3>
</div>
  <div id="wrap">
  <div class="container" style="width: 1350px;"> 
  <!--delete all confirmation-->
      <button type="button" class="btn btn-primary pull-right" data-target="#modal_confirm" data-toggle="modal" style="margin-right: 100px;margin-top: -35px;"><span class="glyphicon glyphicon-edit"></span>Approve</button>
      <!--end of delete confirmation button-->
      <div style="margin-top:-20px;">     
    <table class="table table-bordered">
      <thead class="alert-success">
        <tr class="static">
              
              <th style="text-align:center;">personnel id</th>
              <th>Fullname</th>
              <th>Department</th>
             <th>payroll</th>
              <th>Salary</th>
               <th>Total</th>
              <th>Late_in(<span style="color:red;">M</span>)</th>
              <th>Calculate Late(<span style="color:red;">BIRR</span>)</th>
            </tr> 
          </thead>
    <?php
    if(isset($_POST['submit'])){
          $search = $_POST['Search'];
        //$SQLSELECT = "select*from attendance where id='$search'||fullname='$search'||department='$search'";
        $SQLSELECT = $db->query("SELECT * FROM attendance WHERE id='$search' || (fullname LIKE '%$search%')  || (department LIKE '%$search%')");
        //$query =mysqli_query($db,$SQLSELECT);
        while($row=$SQLSELECT->fetch_array()){
          $late_ins=$row['late_in'];
          $late=fmod((int)$late_ins,20000);
          $idd=$row['id'];
          if($late>0) {
         $mysql="select * from  employee  WHERE id='$idd' ";
        $query=mysqli_query($db,$mysql);
        $rr=mysqli_fetch_array($query);
        if (mysqli_num_rows($query)>0) 
        {
          $ss2=$rr['basic_salary'];
          $s2=str_replace(',','',$ss2);
          $salary2=intval($s2);
           $mysqlss="select * from  advanced_salary  WHERE id='".$rr['id']."' ";
        $queryss=mysqli_query($db,$mysqlss);
        $rrs=mysqli_fetch_array($queryss);
       if (mysqli_num_rows($queryss)>0)
       {
         
        $ss1=$rrs['salary'];
         $s1=str_replace(',','',$ss1);
          $salary1=intval($s1);
        $total=$salary2+$salary1;
      }else{
        $salary1=0;
        $total=$salary2+$salary1;
      }
        if($total<=5000){
             $calculate=$late*5;
           }
             elseif ($total>5000 && $total<=10000) {
           $calculate=$late*8.33;
         }
         elseif ($total>10000 && $total<=15000) {
           $calculate=$late*15;
         }
          elseif ($total>15000 && $total<=20000) {
           $calculate=$late*18.33;
         }
          elseif ($total>20000 && $total<=30000) {
           $calculate=$late*21.67;
         }
          elseif ($total>30000 && $total<=40000) {
           $calculate=$late*25;
         }
          elseif ($total>40000 && $total<=50000) {
           $calculate=$late*28.33;
         }
          elseif ($total>50000 && $total<=60000) {
           $calculate=$late*31.67;
         }
          elseif ($total>60000 && $total<=70000) {
           $calculate=$late*35;
         }
          elseif ($total>70000) {
           $calculate=$late*38.33;
         }
             ?>
    
          <tr>
            
            <td style="text-align: center"><?php echo $row['id']; ?></td>
            <td><?php echo $rr['fullname']; ?></td>
            <td><?php echo $row['department']; ?></td>
           <td><?php  echo $salary2 ;?> </td>
           <td><?php  echo $salary1 ;?> </td>
           <td><?php  echo $total ;?> </td>
            <td><?php echo $late; ?></td>
             <td><?php echo $calculate; ?></td>

         
          </tr>
<?php
}
else{
  continue;
}
}else{
  continue;
  }
}
}
      ?>
    </table>
  </div>
        <!--delete all confirmation div class-->
    <div class="modal fade" id="modal_confirm" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
        </div>
        <div class="modal-body">
          <center><h4>Are you sure you want to Approve?</h4></center>
        </div>
        <div class="modal-footer">
          <a type="button"class="btn btn-success" href="approve.php">Yes</a>
          <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
        </div>
      </div>
    </div>
  </div>
<!--End of Delete confirmation-->
    </div></div>
</body>
<script src="../admin/js/jquery-3.2.1.min.js"></script>
<script src="../admin/js/bootstrap.js"></script>
</html>
        