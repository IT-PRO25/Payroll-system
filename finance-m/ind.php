<?php
session_start();
 include('../database/connection.php');
 $bb=$_SESSION['username'];

if ($bb=="") {
 header('location:../index.php');
}

?>

  <!DOCTYPE html>
<html>
<head>

<script type = "text/javascript" language="javascript" >
   window.history.forward(); 
</script>
  

 <title>finance page</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" /></title>
   
  <div class="header">
    <br>
    <a href="ind.php">Dashboard</a>&nbsp;&nbsp;&nbsp;&nbsp;
    <a href="payroll.php">Payroll</a>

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
  <a href="#" id="h" style="padding-left: 440px;"><button class="dropbtn"><?php echo"Welcome",","," ",$_SESSION['username']?></button></a>
 <div class="dropdown-content" style="margin-left:440px;">
   <a href="profile.php" >Change Password</a>
    <a href="../index.php" >logout</a>
     </div>
   </div>
        
  </div>
  <hr style="border-top:1px dotted #ccc;margin-top: 3px;" />
<div style="float: left;">
  <img src="../image/logo.jfif" style="height:60px;margin-top:-10px;">
<h4 style="margin-left: 60px;font-family:cursive;margin-top: -40px;color:green; font-size: 20px;">&nbsp;&nbsp;<b>Super Double 'T' General Trading P.L.C</b></h4>
</div>
<div style="float:right;margin-right: 50px;">
<h4 style="font-family: gergorian;margin-top: 10px;font-size: 22px;"><b>እግዚአብሔር ይባረክ!!!</b></h4>
</div>
<div>
<h4 style="margin-left: 690px;font-family: cursive;margin-top: 15px;color: #8E44AD;font-size: 22px;"><b>We Trust in God</b></h4>
</div>
 <hr style="border-top:1px dotted #ccc;margin-top: 3px;" />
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
        font-size: 20px;
  
        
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
#img{
  width: 100%;
  height: 500px;
  margin-top: -10px;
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

<img src="../image/finance.png" id="img">
  <br><br>   
</body>
</html>
                          
                        </div>
                    </div>
                </div>
            </div>
        </div>

      </div>

      
</body>
</html>