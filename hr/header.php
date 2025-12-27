<?php
session_start();
include("../database/connection.php");
?>
<!DOCTYPE html>
<html>
<head>
 <title>Hr system</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" />
  <div class="header" id="color">
    <br>
        <div class="dropdown">
      <a href="home.php"><button class="dropbtn">Dashboard</button></a>
 </div>
      <div class="dropdown">
      <button class="dropbtn">Manage Employee</button>
       <div class="dropdown-content">
      <a href="employee.php">Manage Employee</a>
   </div>
 </div>
 <div class="dropdown">
  <button class="dropbtn">Employee History</button>
 <div class="dropdown-content">
    <a href="history.php">Detail History</a>
     <a href="dep_transfer.php">Department Transfer</a>
      <a href="salary_transfer.php">Salary Transfer</a>
       <a href="out_employee.php">Terminated Employee</a>
     </div>
   </div>
    <div class="dropdown">
         <button class="dropbtn">Employee File</button>
         <div class="dropdown-content">
          <a href="file/downloads.php">File Present</a>
          <a href="file/filenull.php">File Null</a>
 </div>
</div>
<div class="dropdown">
  <button class="dropbtn">Attendance</button>
 <div class="dropdown-content">
  <a href="excel/index.php"> Monthly Attendance </a>
  <a href="excel/normal OT.php">Normal OT</a>
</div>
</div>
   <div class="dropdown">
  <button class="dropbtn">Leave</button>
 <div class="dropdown-content">
   <a href="leave/leave.php">Leave</a>
   <a href="leave/leavehistory.php">Leave History</a>
</div>
</div>

  <div class="dropdown">
  <button class="dropbtn" name="nam" style="margin-left: 220px;">Themes</button>
 <div class="dropdown-content" style="margin-left: 220px;height: 220px;">
<br>&nbsp;&nbsp;&nbsp;
  <button onclick="mycolor1()" style="background-color: tomato;width: 50px;height: 50px;"></button>
  <button onclick="mycolor2()" style="background-color: gray;width: 50px;height: 50px;"></button>
  <button onclick="mycolor3()" style="background-color: orange;width: 50px;height: 50px;"></button>
  <button onclick="mycolor4()" style="background-color: lightgrey;width: 50px;height: 50px;"></button>
  <br><br>&nbsp;&nbsp;&nbsp;
  <button onclick="mycolor5()" style="background-color: slateblue;width: 50px;height: 50px;"></button>
  <button onclick="mycolor6()" style="background-color: violet;width: 50px;height: 50px;"></button>
  <button onclick="mycolor7()" style="background-color: dodgerblue;width: 50px;height: 50px;"></button>
  <button onclick="mycolor8()" style="background-color: #3cb371;width: 50px;height: 50px;"></button>
  <br><br>&nbsp;&nbsp;&nbsp;
    <button onclick="mycolor9()" style="background-color: limegreen;width: 50px;height: 50px;"></button>
  <button onclick="mycolor10()" style="background-color: lawngreen;width: 50px;height: 50px;"></button>
  <button onclick="mycolor11()" style="background-color: olive;width: 50px;height: 50px;"></button>
  <button onclick="mycolor12()" style="background-color: chocolate;width: 50px;height: 50px;"></button>
</div>
</div>

    <div class="dropdown" >
  <button class="dropbtn"  style="margin-left: 30px;"><?php echo"Welcome",","," ",$_SESSION['username']?></button>
 <div class="dropdown-content" style="margin-left:30px;">

  <a href="profile.php">Change Password</a>
  <a href="../index.php">Logout</a>
  
</div>
</div>

  </div>
  </div>
  <style type="text/css">
      .header{
        background-color:#E5E8E8;
        height: 55px;
        width: 100%;
      margin-top: -10px;
      margin-left: -10px;
      padding-right: 20px;
      

      }

     body{
         background-color:#F2F3F4 ;
     }
  
        #login{
       margin-left: 250px;
      }
      .left{
        width: 45%;
        float: left;
      }
      .right{

        float: left;

      }
      #up{
        margin-top: 250px;
        margin-left: 40px;
      }
  select{
    width:40%;
  }
 thead{
  width: 15%;
 }
 .static{
  top:0;
   position: sticky;
   background:#ABEBC6;
}
.dropbtn {
  margin-left: 20px;
  color:black;
  font-size: 15px;
  border: none;
  cursor: pointer;
  font-weight: bold;
  text-align: center;
  text-decoration: none;

    border: none;
    background: none;
    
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
.dropdown-content a:hover {background-color: #70B27A;}

/* Show the dropdown menu on hover */
.dropdown:hover .dropdown-content {
  display: block;
}

/* Change the background color of the dropdown button when the dropdown content is shown */
.dropdown:hover .dropbtn {
  background-color: #3e8e41;
}
  </style>
    <!--start of translation-->
  <div id="google_translate_element" style="float: right;margin-top: 5px;width: 20%;margin-right: -105px;"></div>

<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
}
</script>

<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
<!--end of translation-->
</head>
<body>

</body>
</html>
<script>
function mycolor1() {
  document.getElementById("color").style.backgroundColor = "tomato";
  let nodeList = document.querySelectorAll("button.dropbtn");
nodeList[0].style.color = "white"; 
nodeList[1].style.color = "white"; 
nodeList[2].style.color = "white"; 
nodeList[3].style.color = "white"; 
nodeList[4].style.color = "white"; 
nodeList[5].style.color = "white"; 
nodeList[6].style.color = "white"; 
nodeList[7].style.color = "white"; 
}
function mycolor2() {
  document.getElementById("color").style.backgroundColor = "gray";
    let nodeList = document.querySelectorAll("button.dropbtn");
nodeList[0].style.color = "white"; 
nodeList[1].style.color = "white"; 
nodeList[2].style.color = "white"; 
nodeList[3].style.color = "white"; 
nodeList[4].style.color = "white"; 
nodeList[5].style.color = "white"; 
nodeList[6].style.color = "white"; 
nodeList[7].style.color = "white"; 

}
function mycolor3() {
  document.getElementById("color").style.backgroundColor = "orange";

    let nodeList = document.querySelectorAll("button.dropbtn");
nodeList[0].style.color = "white"; 
nodeList[1].style.color = "white"; 
nodeList[2].style.color = "white"; 
nodeList[3].style.color = "white"; 
nodeList[4].style.color = "white"; 
nodeList[5].style.color = "white"; 
nodeList[6].style.color = "white"; 
nodeList[7].style.color = "white"; 

}
function mycolor4() {
  document.getElementById("color").style.backgroundColor = "lightgray";

    let nodeList = document.querySelectorAll("button.dropbtn");
nodeList[0].style.color = "white"; 
nodeList[1].style.color = "white"; 
nodeList[2].style.color = "white"; 
nodeList[3].style.color = "white"; 
nodeList[4].style.color = "white"; 
nodeList[5].style.color = "white"; 
nodeList[6].style.color = "white"; 
nodeList[7].style.color = "white"; 

}
function mycolor5() {
  document.getElementById("color").style.backgroundColor = "slateblue";

    let nodeList = document.querySelectorAll("button.dropbtn");
nodeList[0].style.color = "white"; 
nodeList[1].style.color = "white"; 
nodeList[2].style.color = "white"; 
nodeList[3].style.color = "white"; 
nodeList[4].style.color = "white"; 
nodeList[5].style.color = "white"; 
nodeList[6].style.color = "white"; 
nodeList[7].style.color = "white"; 

}
function mycolor6() {
  document.getElementById("color").style.backgroundColor = "violet";

    let nodeList = document.querySelectorAll("button.dropbtn");
nodeList[0].style.color = "white"; 
nodeList[1].style.color = "white"; 
nodeList[2].style.color = "white"; 
nodeList[3].style.color = "white"; 
nodeList[4].style.color = "white"; 
nodeList[5].style.color = "white"; 
nodeList[6].style.color = "white"; 
nodeList[7].style.color = "white"; 

}
function mycolor7() {
  document.getElementById("color").style.backgroundColor = "dodgerblue";

    let nodeList = document.querySelectorAll("button.dropbtn");
nodeList[0].style.color = "white"; 
nodeList[1].style.color = "white"; 
nodeList[2].style.color = "white"; 
nodeList[3].style.color = "white"; 
nodeList[4].style.color = "white"; 
nodeList[5].style.color = "white"; 
nodeList[6].style.color = "white"; 
nodeList[7].style.color = "white"; 

}
function mycolor8() {
  document.getElementById("color").style.backgroundColor = "#3cb371";
    let nodeList = document.querySelectorAll("button.dropbtn");
nodeList[0].style.color = "white"; 
nodeList[1].style.color = "white"; 
nodeList[2].style.color = "white"; 
nodeList[3].style.color = "white"; 
nodeList[4].style.color = "white"; 
nodeList[5].style.color = "white"; 
nodeList[6].style.color = "white"; 
nodeList[7].style.color = "white"; 

}
function mycolor9() {
  document.getElementById("color").style.backgroundColor = "limegreen";
    let nodeList = document.querySelectorAll("button.dropbtn");
nodeList[0].style.color = "white"; 
nodeList[1].style.color = "white"; 
nodeList[2].style.color = "white"; 
nodeList[3].style.color = "white"; 
nodeList[4].style.color = "white"; 
nodeList[5].style.color = "white"; 
nodeList[6].style.color = "white"; 
nodeList[7].style.color = "white"; 

}
function mycolor10() {
  document.getElementById("color").style.backgroundColor = "lawngreen";
    let nodeList = document.querySelectorAll("button.dropbtn");
nodeList[0].style.color = "white"; 
nodeList[1].style.color = "white"; 
nodeList[2].style.color = "white"; 
nodeList[3].style.color = "white"; 
nodeList[4].style.color = "white"; 
nodeList[5].style.color = "white"; 
nodeList[6].style.color = "white"; 
nodeList[7].style.color = "white"; 

}
function mycolor11() {
  document.getElementById("color").style.backgroundColor = "olive";
    let nodeList = document.querySelectorAll("button.dropbtn");
nodeList[0].style.color = "white"; 
nodeList[1].style.color = "white"; 
nodeList[2].style.color = "white"; 
nodeList[3].style.color = "white"; 
nodeList[4].style.color = "white"; 
nodeList[5].style.color = "white"; 
nodeList[6].style.color = "white"; 
nodeList[7].style.color = "white"; 

}
function mycolor12() {
  document.getElementById("color").style.backgroundColor = "chocolate";
    let nodeList = document.querySelectorAll("button.dropbtn");
nodeList[0].style.color = "white"; 
nodeList[1].style.color = "white"; 
nodeList[2].style.color = "white"; 
nodeList[3].style.color = "white"; 
nodeList[4].style.color = "white"; 
nodeList[5].style.color = "white"; 
nodeList[6].style.color = "white"; 
nodeList[7].style.color = "white"; 

}
</script>