
<?php
// Include the database configuration file
include '../../database/connection.php';
include('header.php');
//$id=$_GET['id'];

?>
	<link rel="stylesheet" type="text/css" href="../css/bootstrap.css"/>

<!--this style used to avoid header and footer of modal print page like date and time and also link of your localhost link -->
  <style type="text/css" media="print">
    @page 
    {
        size: auto;   /* auto is the initial value */
        margin: 0mm;  /* this affects the margin in the printer settings */
    }
</style>
<!--End of avoid modal footer and header Thanks-->

  <style type="text/css">


/* Style the label to display next to the inputs */
label {
  padding: 12px 12px 12px 0;
  display: inline-block;
}


/* Style the container */
.container {
   border-radius: 5px;
   padding: 0px;
   border: 1px solid black;  padding: 280px 20px;
   width: 1123px;
   margin-left: 60px;
   height: 150px;


}

/* Floating column for labels: 25% width */
.col-25 {
  float: left;
  padding-left: 40px;
  width: 40%;
  margin-top: -4px;
   font-weight: bold;
}
.col-26 {
  float: left;
  padding-left: -100px;
  width: 0%;
  margin-top: -4px;
  margin-left: -330px;
   font-weight: bold;
}

/* Floating column for inputs: 75% width */
.col-75 {
  float: left;
  margin-left:-170px;
  width: 35%;
   margin-top: 10px;

 
}
.col-76 {
  float: left;
  margin-left:-5px;
  width: 35%;
margin-top: 10px;

}

/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
}
#update {
	 
     border-radius: 50%;
    border: 0px solid #FF4B2B;
    background-color: #FF4B2B;
    color: #FFFFFF;
    font-weight: bold;
    padding: -3px -2px;
    letter-spacing: 1px;
    text-transform:;
    transition: transform 80ms ease-in;
    width: 100px;
    text-align: center;
}
#updates{
   
     border-radius: 40px;
    border: 0px solid #FF4B2B;
    background-color: orange;
    color: white;
    font-weight: bold;
    padding: -3px -2px;
    letter-spacing: 1px;
    transition: transform 80ms ease-in;
    width: 100px;
    text-align: center;
    text-decoration: none;
    font-size: 18px;
}
#back{
   
     border-radius: 50%;
    border: 0px solid #FF4B2B;
    background-color: #FF4B2B;
    color: white;
    font-weight: bold;
    padding: -3px -2px;
    letter-spacing: 1px;
    transition: transform 80ms ease-in;
    width: 100px;
    text-align: center;
    text-decoration: none;
    font-size: 20px;
}

@media screen {
    #printSection {
        display: none;
    }
}
@media print {
    body * {
        visibility:hidden;
    }
    #printSection, #printSection * {
        visibility:visible;
    }
    #printSection {
        position:absolute;
        left:0;
        top:0;
    }
}

 </style>
<?php
  include('../../database/connection.php');
          if(isset($_POST['filt'])){
          $search = $_POST['filter'];
          $count=0;
          $cc=1;       
$select="select*from employee where fullname='$search' || id='$search'";
  $result = mysqli_query($db, $select) or die(mysqli_error($db));
             if(mysqli_num_rows($result)>0){
              while($row = mysqli_fetch_array($result))
              {   
                $zz= $row['id'];
                $fullname= $row['fullname'];
                //$fullname_amharic= $row['fullname_amharic'];
                $gender=$row['gender'];
                $department=$row['department'];
                $position=$row['position'];
                $hierd_date=$row['hierd_date'];
                $hierd_date_gregorian=$row['hierd_date_gregorian'];
            
$sele="select *from le where id='$zz'";
$q=mysqli_query($db,$sele);
$row=mysqli_fetch_array($q);
if($row)
{
  $used_leave1=$row['used_leave'];
}else{
  $used_leave1=0;
}
                
              }}
              else{
                 echo"<script>alert('This Employee is not Found ');
                 window.location='leave.php';
                 </script>";
              }
              
           } 


           $date=date('Y-m-d');

  $datetime1 = date_create($hierd_date_gregorian);
  $datetime2 = date_create($date);

  
  $interval = date_diff($datetime1, $datetime2);
  $wy=$interval->format('%y');
   $wys=$interval->format('%y,%m months');
 
 if ($interval->format('%y')==1) {
             $currentleave=14-(int)$used_leave1;   
               }   
                else if ($interval->format('%y')==2) {
             $currentleave=29-$used_leave1;   
               }   
  else if ($interval->format('%y')>2) {
             $currentleave=30-(int)$used_leave1;    
               } 
               else{
                 $currentleave=0;
               }  
 ?>
 <div>
  <br>

 <div class="container">
  <?php

$query = $db->query("SELECT * FROM empfile WHERE id='$zz'");

if($query->num_rows > 0){
    while($rows = $query->fetch_assoc()){
        $imageURL = '../file/uploads/'.$rows['photo'];
        
?>
    <img src="<?php echo $imageURL; ?>"style="margin-left: 430px;height: 100px;border-radius: 70%;
    border: 2px solid black;  padding: 12px 8px;margin-top: -465px;"/>
<?php }
}else{ ?>
    <img src="../../image/icon.png" style="margin-left: 430px;height: 100px;border-radius: 70%;
    border: 2px solid black;  padding: 8px 15px;margin-top: -465px;"/>
<?php } ?>

   <form role="form" method="post" action="approve.php">
        <div style="float: left; margin-left: 123px;margin-top: -210px;">
    <div class="row">
      <div class="col-25">
        <label>ID</label>
      </div>
      <div class="col-76" name="id">
  <input type="text" name="id" value="<?php echo $zz; ?>" readonly style="border: 0px;">
    </div>
  </div>

    <div class="row">
      <div class="col-25">
        <label>Fullname</label>
      </div>
      <div class="col-76" >
      	<div style="width:300px;"name="fullname">
<input type="text" name="fullname" value="<?php echo $fullname; ?>" readonly style="border: 0px;">
</div>
      </div>
    </div>


    <div class="row">
      <div class="col-25">
        <label>Gender</label>
      </div>
      <div class="col-76">
  <input type="text" name="gender" value="<?php echo $gender; ?>"style="border: 0px;" readonly>         
      </div>
    </div>
     
      <div class="row">
      <div class="col-25">
        <label for="country">Department</label>
      </div>   
      <div class="col-76">
<input type="text" name="department" value="<?php echo $department; ?>"style="border: 0px;" readonly> 
 </div>
   </div >

      <div class="row">
      <div class="col-25">
        <label for="country">Position</label>
      </div>   
      <div class="col-76" style="width:200px;">
<input type="text" name="position" value="<?php echo $position; ?>"style="border: 0px;" readonly> 
 </div>
   </div >
     
      <div class="row">
      <div class="col-25" style="width:150px;">
        <label for="country">Hired Date</label>
      </div>   
      <div class="col-76">
<input type="text" name="hierd_date" value="<?php echo $hierd_date; ?>"style="border: 0px;" readonly> 
 </div>
   </div >
    <div class="row">
      <div class="col-25" style="width:160px;">
        <label for="country">Gregorian Date</label>
      </div>   
      <div class="col-76">
<input type="text" name="hierd_date_gregorian" value="<?php echo $hierd_date_gregorian; ?>"style="border: 0px;" readonly>
 </div>
   </div >
        
</div>
    <div style="float: right;margin-top: -210px;padding-left; width:13%;">

    <div class="row">
      <div class="col-26"  style="width:160px;">
        <label for="country">Requested Date</label>
      </div>   
      <div class="col-75" style="width: 80px;">
<input type="text" name="date" value="<?php echo $date; ?>"style="border: 0px;" readonly>
 </div>
   </div >

      <div class="row">
      <div class="col-26"  style="width:160px;">
        <label for="country">Worked Year</label>
      </div>   
      <div class="col-75" style="width: 80px;">
<input type="text" name="wys" value="<?php echo $wys; ?>"style="border: 0px;" readonly>
 </div>
   </div >


    <div class="row">
      <div class="col-26"  style="width:160px;">
        <label for="country">Used leave</label>
      </div>   
      <div class="col-75" style="width: 80px;">
<input type="text" name="used_leave1" value="<?php echo $used_leave1; ?>"style="border: 0px;" readonly>
 </div>
   </div >


       <div class="row">
      <div class="col-26"  style="width:160px;">
        <label for="country">Current Leave</label>
      </div>   
      <div class="col-75" style="width: 80px;">

<input type="text" name="currentleave" value="<?php echo $currentleave; ?>"style="border: 0px;" readonly>
 </div>
   </div >




        <div class="row">
      <div class="col-26" style="width:200px;">
        <label for="country">Enter Leave Day</label>
      </div>   
      <div class="col-75">
<input type="number" name="leave" min="1" id='leave_day'>
 </div>
   </div >
<div>
       <div class="row">
      <div class="col-26" style="width:200px;">
        <label for="country">Start Date</label>
      </div>   
      <div class="col-75">
<input type="date" name="startdate" id='start_date'>
 </div>
   </div >

        <div class="row">
      <div class="col-26" style="width:200px;">
        <label for="country">End Date</label>
      </div>   
      <div class="col-75">
<input type="text" name="enddate" onclick="add()" id='end_date' readonly>
 </div>
   </div >
</div>
     
</div>
<br>
<br>
<br>
<br><br><br><br>
<button  type="button" data-target="#myModal" data-toggle="modal" style="margin-left:250px;background-color: orange;border: 0px;font-weight: bold;text-decoration: none;color: black;font-size: 20px;">Leave Form</button>


<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="width:640px;">
        <div class="modal-content">
            <div id="printThis" class="modal-body">
                <h3><b><u><center style="font-size: 20px;">Employee Leave Request Form</u></b></center></h3>
                 <h3 style="font-size:14px;"><b>Request Date: <?php echo date('Y-m-d').' ' .'G'.'.'.'C';?> </b></h3>
                 <table border="1px"  width="615px">
                   <tr >
                     <th >Employee Fullname:<?php echo $fullname;?></th>
                     <th>Employee Department:<?php echo $department;?></th>
                      </tr>
                    </table>
                   <br>
                       <table border="0"> 
                    <tr> 
                      <td> Reason Of Requested Form(Please Tick Appropriate Box)<br>
                      <input type="checkbox"  name="fr" value="1">Annual Leave<br>
                      <input type="checkbox"  name="fr" value="1">Sick Leave<br>
                      <input type="checkbox"  name="fr" value="1">Unpaid Leave<br>
                      <input type="checkbox" name="fr" value="1">Parental Leave</br>
                      <input type="checkbox"  name="fr" value="1">Other
                    </td>
<tr>
  <td>Date Requested:From &nbsp;&nbsp;&nbsp; /   &nbsp; &nbsp;&nbsp;&nbsp;     / &nbsp; &nbsp;&nbsp;&nbsp;</td>
</tr><tr>
  <td>TO: &nbsp; &nbsp;&nbsp;&nbsp;  /   &nbsp; &nbsp;&nbsp;&nbsp;   /&nbsp; &nbsp;&nbsp;&nbsp; </td>
                    </tr>
                    <tr>  
                    <td>Employee Signature:_________________.</td>
                    </tr>
                     <tr>
                    <td>Manager Approval:
                    <input type="checkbox"  name="Annual Leave"> Approved

                      <input type="checkbox"  name="Annual Leave"> Rejected
                    </td>
                    
                    </tr>
                 <tr>  
                    <td>Approval Signature:_________________.</td>
                    </tr>
                     </tr>    
                </table> 
          
                  
               
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>

                <button type="button" id="Print" class="btn btn-primary" data-dismiss="modal" style="margin-left:250px;background-color: orange;border: 0px;font-weight: bold;text-decoration: none;color: black;font-size: 20px;">Print</button>
            </div>
        </div>
    </div>
</div>

<button type="button" data-target="#modal_confirm" data-toggle="modal" style="margin-left: 150px;background-color: orange;border: 0px;font-weight: bold;text-decoration: none;color: black;font-size: 20px;">Approve</button>
<button style="margin-left:220px; background-color: orange;border: 0px;font-weight: bold;text-decoration: none;color: black;font-size: 20px;"><a href="leave.php">Back</a></button>
</div>


<!--delete all confirmation div class-->
    <div class="modal fade" id="modal_confirm" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
        </div>
        <div class="modal-body">
          <center><h4>Are you sure to Approve Employee Leave?</h4></center>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
         
          <?php
          echo '<button type="submit" class="btn btn-success" name="Approve">Yes</button>';?>
        </div>
      </div>
    </div>
  </div>
 </form>
<!--End of Delete confirmation-->

  <script src="../js/jquery-3.2.1.min.js"></script>
<script src="../js/bootstrap.js"></script>

</div>

<!-- for authomatic add or display end date of employee leave-->
<script type="text/javascript">
  function add(){
    var leave_day = parseInt(document.getElementById('leave_day').value);
    var start_date = document.getElementById('start_date').value;
    var start_date_new = new Date(start_date);
    var result = start_date_new.setDate(start_date_new.getDate()+leave_day);
    document.getElementById('end_date').value = new Date(result).toISOString().split('T')[0];  
  }
</script>
<!-- end of add of  Enddate authomaticaly right-->




<!--for modal print script code-->

<script type="text/javascript">
  
  document.getElementById("Print").onclick = function () {
    printElement(document.getElementById("printThis"));
};

function printElement(elem) {
    var domClone = elem.cloneNode(true);

    var $printSection = document.getElementById("printSection");

    if (!$printSection) {
        var $printSection = document.createElement("div");
        $printSection.id = "printSection";
        document.body.appendChild($printSection);
    }

    $printSection.innerHTML = "";
    $printSection.appendChild(domClone);
    window.print();
}

</script>
  <!--End of  modal print script code-->