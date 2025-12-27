<?php

include('../leave/header.php');

  ?>
<!DOCTYPE html>
<html lang="en">
	<head>
    <!-- Bootstrap CDN -->

		 <title>Hr system</title>
   <link rel="icon" type="images/x-icon" href="../logo.jfif" />
		<meta charset="UTF-8" name="viewport" content="width=device-width, initial-scale=1"/>
		<link rel="stylesheet" type="text/css" href="../../admin/css/bootstrap.css"/>
		<link rel="stylesheet" type="text/css" href="../css/bootstrap.css"/>
		<script type="text/javascript">
    /*
      function perventBack(){window.history.forward()};
      setTimeout("perventBack()",0);
      window.onunload=function(){null;}
      */
  </script> 
	</head>
<body style="background-color:#F2F3F4;">
	<div class="col-md-13 well">
<h4 style="font-family:cursive;margin-top: -10px;font-size: 25px;"><center><span style="color:red;">*</span>የመስክ እና የበር መውጫ ፎርም <span style="color:red;">*</span> </center></h4>
<!--የበር መውጫ ---->
		 <div style="padding-left:10px;margin-top:7px;float:left;">
		 <form method="Post" action='' autocomplete="off">
       <?php
       $selec="select fullname from employee ORDER BY fullname ASC";
       $resss=mysqli_query($db,$selec);
    $row=mysqli_fetch_all($resss,MYSQLI_ASSOC);
       
       ?>
       
        <select name="first">
   <option>ስም ምረጥ</option>
  <?php
  foreach($row as $row) {
  ?>
    <option value="<?php echo $row['fullname']; ?>"><?php echo $row['fullname']; ?></option>
    <?php 
    }
   ?>
</select>

     
      </div>
      <div style="margin-left:-110px;margin-top:7px;float:left;">
		 
       <?php
       $selec="select fullname from employee ORDER BY fullname ASC";
       $resss=mysqli_query($db,$selec);
    $row=mysqli_fetch_all($resss,MYSQLI_ASSOC);
       
       ?>
       
        <select name="second">
   <option>ስም ምረጥ </option>
  <?php
  foreach($row as $row) {
  ?>
    <option value="<?php echo $row['fullname']; ?>"><?php echo $row['fullname']; ?></option>
    <?php 
    }
   ?>
</select>

      
      </div>

       <div style="margin-left:-80px;margin-top:7px;float:left;">
	
       <?php
       $selec="select fullname from employee ORDER BY fullname ASC";
       $resss=mysqli_query($db,$selec);
    $row=mysqli_fetch_all($resss,MYSQLI_ASSOC);
       
       ?>
       
        <select name="third">
   <option>ስም ምረጥ </option>
  <?php
  foreach($row as $row) {
  ?>
    <option value="<?php echo $row['fullname']; ?>"><?php echo $row['fullname']; ?></option>
    <?php 
    }
   ?>
</select>

  <button name="filt" style="border-radius: 50px;font-weight: bold;font-size: 17px;background: orange;">የበር መውጫ </button>
<!-- end of የበር መውጫ -->



<!-- የመስክ-->

      </form>
      </div>

       <div style="padding-left:10px;margin-top:7px;float:left;">
		 <form method="Post" action='' autocomplete="off">
       <?php
       $selec="select fullname from employee ORDER BY fullname ASC";
       $resss=mysqli_query($db,$selec);
    $row=mysqli_fetch_all($resss,MYSQLI_ASSOC);
       
       ?>
       
        <select name="f">
   <option>ስም ምረጥ</option>
  <?php
  foreach($row as $row) {
  ?>
    <option value="<?php echo $row['fullname']; ?>"><?php echo $row['fullname']; ?></option>
    <?php 
    }
   ?>
</select>

     
      </div>
      <div style="margin-left:-110px;margin-top:7px;float:left;">
		 
       <?php
       $selec="select fullname from employee ORDER BY fullname ASC";
       $resss=mysqli_query($db,$selec);
    $row=mysqli_fetch_all($resss,MYSQLI_ASSOC);
       
       ?>
       
        <select name="s">
   <option>ስም ምረጥ </option>
  <?php
  foreach($row as $row) {
  ?>
    <option value="<?php echo $row['fullname']; ?>"><?php echo $row['fullname']; ?></option>
    <?php 
    }
   ?>
</select>

      
      </div>

       <div style="margin-left:-80px;margin-top:7px;float:left;">
	
       <?php
       $selec="select fullname from employee ORDER BY fullname ASC";
       $resss=mysqli_query($db,$selec);
    $row=mysqli_fetch_all($resss,MYSQLI_ASSOC);
       
       ?>
       
        <select name="t">
   <option>ስም ምረጥ </option>
  <?php
  foreach($row as $row) {
  ?>
    <option value="<?php echo $row['fullname']; ?>"><?php echo $row['fullname']; ?></option>
    <?php 
    }
   ?>
</select>

  <button name="ber" style="border-radius: 50px;font-weight: bold;font-size: 17px;background: orange;">የመስክ መውጫ </button>

      </form>
      </div>

<!-- end የመስክ-->

<br><br><br>

<?php
if(isset($_POST['filt'])){
  $first=$_POST['first'];
  $second=$_POST['second'];
  $third=$_POST['third'];
  $dat=date("h");
  $dat2=date("i");
  $dat3=$dat+3;
  $date4=$dat3.':'.$dat2;


?>

<?php
$sss="select id from employee where fullname='".$first."'|| fullname='".$second."'|| fullname='".$third."'";
$es=mysqli_query($db,$sss);
if(mysqli_num_rows($es)>0)
{
while($rrr=mysqli_fetch_array($es))
{
	$id=$rrr['id'];
}
}
else{
	$id="no";
}
?>




       
   

<div style="border:1px solid black;border-radius: 5px;
   padding: 0px;
   border: 1px solid black;  padding: 160px 20px;
   width: 823px;
   margin-left: 60px;
   height: 20px;">
   <form action="" method="POST">
   <h4 style="margin-top: -140px;background-color: ghostwhite;"><center>የበር መውጫ</center></h4>
   <h4 style="float: right;"> ቀን፡<?php echo date('Y-m-d');?></h4> <br><br>
   ለጥበቃ<br>
  ለ አቶ ወ/ሪት/ሮ: <?php echo $first.','.$second.','.$third; ?><br>
  የስራ ድርሻ 
     <?php
       $see="select department from employee ORDER BY department ASC";
       $re=mysqli_query($db,$see);
    $roo=mysqli_fetch_all($re,MYSQLI_ASSOC);
       
       ?>
        <select name="de">
   <option>የስራ ድርሻ ምረጥ </option>
  <?php
  foreach($roo as $roo) {
  ?>
    <option value="<?php echo $roo['department']; ?>"><?php echo $roo['department']; ?></option>
    <?php 
    }
   ?>
</select><br>
   የወጣበት ሰዓት <input type="text" name="ff" value="<?php echo $date4;?>"><br>
   የፈቀደው ስም <input type="text" name="gg"><br>
   ያጸደቀው ስም <input type="text" name="bb"><br>
   <input type="text" name="fir" value="<?php echo $first;?>" hidden><br>
   <input type="text" name="sec" value="<?php echo $second;?>" hidden><br>
   <input type="text" name="thi"value="<?php echo $third;?>" hidden><br>

<button type="button" data-target="#modal_confirm" data-toggle="modal" style="margin-left: 400px;border: 0px;font-weight: bold;text-decoration: none;color: black;font-size: 20px;">መጠየቂያ ላክ </button>


<!--delete all confirmation div class-->
    <div class="modal fade" id="modal_confirm" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
        </div>
        <div class="modal-body">
          <center><h4>ፎርሙን በሚገባ መሙላቶዎን አረጋግጠዋል ?</h4></center><br>
          ፎርሙን በሚገባ ከሞሉ የርሶዎ መለያ ቁጥር<input type="text" style="border:0px;"name="id" value="<?php echo $id;?>">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">የለም </button>
         
          <?php
          echo '<button type="submit" class="btn btn-success" name="berr">አዎ</button>';?>
        </div>
      </div>
    </div>
  </div>

   
	<?php 

}

?>
</form>
</div>

<?php
if(isset($_POST['berr'])){

  //$d=$_POST['ff'];
   $dat=date("h");
  $dat2=date("i");
  $dat3=$dat+3;
  $date4=$dat3.':'.$dat2;
	$gg=$_POST['gg'];
	$bb=$_POST['bb'];
	$id=$_POST['id'];
	$de=$_POST['de'];
	$first=$_POST['fir'];
	$second=$_POST['sec'];
	$third=$_POST['thi'];
		$reqdate=date('Y-m-d');
	
$inser1berr="insert into leavefield (id,department,name1,name2,name3,out_time,permissionman,approvedman,status,status2,date)values('$id','$de','$first','$second','$third','$date4','$gg','$bb','Requesting','Reject','$reqdate')";
$berrres=mysqli_query($db,$inser1berr);
if($berrres)
{
	echo'<script>alert("sucess");
	window.location="leaveform.php";
	</script>';
}
}
?>


<?php
if(isset($_POST['ber'])){
  $f=$_POST['f'];
  $s=$_POST['s'];
  $t=$_POST['t'];
  $dat=date("h");
  $dat2=date("i");
  $dat3=$dat+3;
  $date4=$dat3.':'.$dat2;
?>

<div style="border:1px solid black;border-radius: 5px;
   padding: 0px;
   border: 1px solid black;  padding: 160px 20px;
   width: 823px;
   margin-left: 60px;
   height: 20px;">
   <form action="" method="POST">
   <h4 style="margin-top: -140px;background-color: ghostwhite;"><center>የመስክ  መውጫ</center></h4>
   <h4 style="float: right;"> ቀን፡<?php echo date('Y-m-d');?></h4> <br><br>

   <lable>የሰራተኛው ስም:</lable> <?php echo $f.','.$s.','.$t; ?><br>
   <lable>የስራ ድርሻ:</lable> 
    <?php
       $se="select department from employee ORDER BY department ASC";
       $r=mysqli_query($db,$se);
    $ro=mysqli_fetch_all($r,MYSQLI_ASSOC);
       
       ?>
        <select name="m">
   <option>የስራ ድርሻ ምረጥ </option>
  <?php
  foreach($ro as $ro) {
  ?>
    <option value="<?php echo $ro['department']; ?>"><?php echo $ro['department']; ?></option>
    <?php 
    }
   ?>
</select>
<br>
   <lable>የሚሄድበት ቦታ:</lable> <input type="text" name="gg" style="border:0px;"><br>
  <lable>የወጣበት ሰዓት:</lable> <input type="text" name="bb" disabled style="border:0px;" value="<?php echo $date4;?>"><br>
  <lable>ምርመራ:</lable>  <input type="text" name="cc" style="border:0px;"><br>
   <lable>የፈቀደው የቅርብ ሃላፊ:</lable>  <input type="text" name="dd" style="border:0px;"><br>
  
   <lable>ያረጋገጠው ሃላፊ ስም:</lable> <input type="text" name="ee"style="border:0px;"><br>
   


<button type="button" data-target="#modal_confirm2" data-toggle="modal" style="margin-left: 400px;border: 0px;font-weight: bold;text-decoration: none;color: black;font-size: 20px;">መጠየቂያ ላክ </button>


<!--delete all confirmation div class-->
    <div class="modal fade" id="modal_confirm2" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
        </div>
        <div class="modal-body">
          <center><h4>ፎርሙን በሚገባ መሙላቶዎን አረጋግጠዋል ?</h4></center>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">የለም </button>
         
          <?php
          echo '<button type="submit" class="btn btn-success" name="mesk">አዎ</button>';?>
        </div>
      </div>
    </div>
  </div>

<?php 

}

?>
</form>
</div>

<!-- FOR POP UP FUNCTION-->
 <script src="../js/jquery-3.2.1.min.js"></script>
<script src="../js/bootstrap.js"></script>
<!--END OF POP UP FUNCTION-->