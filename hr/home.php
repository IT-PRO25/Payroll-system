

<?php
include('header.php');
include('../database/connection.php'); 
?>
<!DOCTYPE html>
<html>
<head>
<script type = "text/javascript" language="javascript" >
   window.history.forward(); 
</script>
  
</head>

 <style>
      .table{
        width:px;
        padding: 100px;
      }

.count{
 padding-left: 40px;
 padding-top: 30px;}
 #circle {
    background: lightblue;
    border-radius: 50%;
    width: 75px;
    height: 75px;
}
.footer{
  background: silver;
  height: 200px;
  width: 1349px;
  margin-top: 45px;


}
li{
  color:black;
  font-weight: bold;
  font-family: gergorian;
}
#dep{
  color:purple;
   font-family: "Lucida Handwriting",cursive;
   margin-top: -11px;
}



  </style>
</head>
<?php
include('../database/connection.php');
$select="select*from employee";
$res=mysqli_query($db,$select);
$cm=0;
$cf=0;

$ct=0;
$cs=0;
$cmm=0;
$ca=0;
$cp=0;
$cpaint=0;
$cgg=0;
$cgj=0;
$cau=0;
while($row=mysqli_fetch_array($res)){
$gende=$row['gender'];
$dep=$row['department'];
if($gende=='male'){
  $cm++;
}else{
  $cf++;
}
if($dep=='Technic'){
  $ct++;
}elseif($dep=='Sales'){
  $cs++;
}elseif($dep=='Multimidea'||$dep=='Multi Media'||$dep=='Camera'){
  $cmm++;
}elseif($dep=='Finance'||$dep=='HRM'||$dep=='ICT'){
  $ca++;
}elseif($dep=='Production'||$dep=='Finishing'){
  $cp++;
}elseif($dep=='Guard & Janitor'){
  $cgj++;
}//elseif($dep=='Paint'){
  //$cpaint++;}
elseif($dep=='Auditor'){
  $cau++;
}else{
  $cgg++;
}
}
?>

<body>
<hr style="border-top:1px dotted #ccc;margin-top: 3px;" />
<div style="float: left;">
  <img src="../image/logo.jfif" style="height:50px;margin-top:-13px;">
<h4 style="margin-left: 60px;font-family:Lucida Handwriting,cursive;margin-top: -40px;color:green;font-size: 20px;">We Trust in God</h4>
</div>
<div style="float:right;margin-right: 50px;">
<h4 style="font-family: gergorian;margin-top: -10px;font-size: 30px;"><b>እግዚአብሔር ይባረክ</b></h4>
</div>
<div>

</div>
<h3 style="text-align:;font-size: 18px;"></h3>
<hr style="border-top:1px dotted #ccc;" />
  <br><br>
<div style="padding-left: 50px;">
<div class="col"style="width: 250px;float: left;">
            <div class="card">
                <div class="card-body">
                    <div class="">
                        <img src="../image/group.png"style="height:80px;width: 160px;margin-left: -30px;margin-top: -20px;">
                         <span class=""style="width: 200px;"></span>
                        <div class="">
            <div class="fs-5"style="width: 200px;"><b>Total n<u>o</u> of Employee</b></div>
                            <div>
                            </div>
                                
                            <div class="fs-6 text-end fw-bold" style="margin-left:40px;">
                                <?php 
                                $count=0;
                                $select="select id from employee";
                                $qq=mysqli_query($db,$select) or die(mysqli_error());
                              while($row=mysqli_fetch_array($qq)){
                                $count++;
                                
                            }
                            echo "$count";

                              
                                ?>
                                
                             
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

      </div>
      <br><br>
      <div style="margin-left:-200px; width: ;">
     <?php
$dataPoints = array(
  array("label"=> "Technic", "y"=> $ct ),
  array("label"=> "Production", "y"=>$cp),
  array("label"=> "Administrator", "y"=>$ca),
  array("label"=> "Sales", "y"=> $cs),
  array("label"=> "Multi Media", "y"=>$cmm),
  array("label"=> "Auditor", "y"=>$cau),
  //array("label"=> "Paint", "y"=>$cp),
  array("label"=> "Guard & Janitor", "y"=>$cgj),
  array("label"=> "Other", "y"=>$cgg)
);
  
?>
</div>
<div id="chartContaine" style="height: 320px; width: 70%;margin-top: -50px;margin-left: 200px;"></div>
<script src="dashboard/dash.js"></script>
<div  class="footer">
<div style="float: left;margin-top: 30px;">
  <li id="dep">
   Technic
 </li>
    <ol type="a">
      <li>Driver</li>
      <li>Metal</li>
       <li>mechanic</li>
          <li>Electrical</li>
      <li>Gps</li>
    </ol>
</div>
<div style="float:right;margin-right: 1080px;margin-top: 30px;">
  <li id="dep">
    production
  </li>
    <ol type="a">
      <li>Production</li>
       <li>Finshing</li>
       
    </ol>
</div>

<div style="margin-top:-80px;margin-left: 200px;float: right;margin-right: 200px;">
 <li id="dep">
Other
</li>
   <ol type="a">
      <li>Getema</li>
      <li>Genda</li>
       <li>Marble</li>
       <li>assmble Getema</li>
       <li>Paint</li>
       <li>Paint store</li>
       <li>store</li>

        
    </ol>  

</div>
<div style="margin-top:-170px;margin-left: 200px;float: right;margin-right: 710px;">
<li id="dep">
   Sales
    </li>
    <ol type="a">
      <li>Cash Register Sales</li>
      <li>Sales I</li>
       <li>Sales II</li>
        
    </ol>
</div>
<div style="margin-top:-170px;margin-left: 100px;float: right;margin-right: 916px;">
<li id="dep">
   Administrator
 </li>
    <ol type="a">
      <li>ICT</li>
       <li>Finance</li>
        <li>HR</li>
    </ol>
</div>
<div style="margin-top:-170px;margin-left: 190px;float: right;margin-right: 550px;">
<li id="dep">
   Multi Media
 </li>
    <ol type="a">
      <li>Multi media</li>
       <li>Camera man</li>
        <li>Video Editing</li>
    </ol>
</div>
<div style="margin-top:-170px;margin-left: 190px;float: right;margin-right: 430px;">
<li id="dep">
   Auditor
 </li>
    <ol type="a">
      <li>Auditor</li>

    </ol>
</div>
</div>
</div>
<div style="margin-top: -300px;margin-left: 200px;float: right;">
  <div>
    <img src="../image/female.jpeg"style="margin-left: -1250px;height: 130px;width: 100px;margin-top: -88px;">
 <h5 style="margin-top:7px;margin-left: -1220px;">Female</h3>
  <div style="margin-left: -1210px;margin-top: -20px;">
  <h5 ><?php echo $cf;?></h5>
</div>
</div>
</div>
<br>
<div  style="margin-top:-600px;">
 <img src="../image/man.png" style="margin-left:-300px;height: 140px;margin-top: 190px;">
     <h5 style="margin-left: 50px;"><?php echo $cm;?></h5>
    <h5 style="margin-top:-60px;margin-left: 45px;">Male</h3>
  


     </div> 


<script>
window.onload = function () {
 
var chart = new CanvasJS.Chart("chartContaine", {
  animationEnabled: true,
  theme: "light2", // "light1", "light2", "dark1", "dark2"
  title: {
    text: "Super Double 'T' General Trading P.L.C"
  },
  axisY: {
    title: "Number of Employees"
  },
  data: [{
    type: "column",
    dataPoints: <?php echo json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>
  }]
});
chart.render();


}
</script>

</body>
</html>
