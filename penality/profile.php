<?php
include('../database/connection.php');
session_start();
$username=$_SESSION['username'];
?>
<!DOCTYPE html>
<html>
<head>
 <title>Penality system</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" /></title>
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
    <a href="penalityy.php">Dashboard</a>
</div>
<div class="dropdown">
    <a href="Employee.php">Employee</a>
</div>
  <div class="dropdown">
  <button class="dropbtn"style="background-color:#E5E8E8;">Deduction</button>
 <div class="dropdown-content">
    <a href="otherpenality.php">Add Deduction</a>
     <a href="penamonth.php">Deduction Permonth</a>
      <a href="viewpenality_his.php">Deduction History</a>
     </div>
   </div>
      <div class="dropdown">
  <a href="#" id="h" style="padding-left: 650px;"><button class="dropbtn" style="background-color:#E5E8E8;"><?php echo"Welcome",","," ",$_SESSION['username']?></button></a>
 <div class="dropdown-content" style="margin-left:650px;">
   <a href="profile.php" >Change Password</a>
    <a href="../index.php" >logout</a>
     </div>
   </div>     
  </div>

  <meta charset="utf-8">
  <link rel="stylesheet" href="../admin/css/bootstrap.min.css">
  <style type="text/css">
     .header a #h{
        padding-left: 30px;
        font-size: 40px;
    }
      .header{
        background-color:#E5E8E8;
        height: 60px;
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
           #change{
     margin-left: 80px;
       width: 120px;
          border-radius: 20px;
    border: 1px solid #FF4B2B;
    background-color: #FF4B2B;
    color: #FFFFFF;
    font-size: 10px;
    font-weight: bold;
    padding: 12px 30px;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: transform 80ms ease-in;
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
  background-color:white;
  color: black;
  font-size: 18px;
  border: none;
  cursor: pointer;
  text-align: center;
  text-decoration: none;
}


.image-upload > input
{
    display:none;
}

.image-upload img
{    width: 80px;
    cursor: pointer;
    position: absolute;
    top: 212px;
    left: 330px;
    color: var(--white);
}

</style>
<?php
$query = $db->query("SELECT * FROM user WHERE username='$username'");
if($query->num_rows > 0){
    while($rows = $query->fetch_assoc()){
      if($rows['photo']!=""){
        $imageURL = 'uplod/file/'.$rows['photo'];?>
    <?php
  }
        else{
      $imageURL =  '../image/icon.png';
   
      
      }

    
?>
 
<?php 
}}
else{
 $imageURL =  '../image/icon.png';
}
?>


<form action="usertypephoto.php" method="post" autocomplete="off"  enctype="multipart/form-data">   
  <div class="image-upload">
    <label for="file-input">
        <img src="<?php echo $imageURL; ?>" style="height: 70px;width: 90px;margin-left: 260px; margin-top: -125px; border-radius: 70%;">
    </label>

    <input id="file-input" type="file"  name="userphoto" / required>
    
    <button type="submit" name="UP" style="border: 0px;"><img src="../image/uplod.png" style="margin-top: -100px;margin-left: 350px;width: 50px;"></button>
</div>
</form>

   
         <?php
         $query = "select*from user where username='$username' ";
             $result = mysqli_query($db, $query) or die(mysqli_error($db));
              while($row = mysqli_fetch_array($result))
              {   
                $zz= $row['id'];
                $password= $row['password'];
              
          }
    if(isset($_POST['Create']))
    {
        $pass=$_POST['password'];
         $new=$_POST['password1'];
          $new2=$_POST['password2'];
         if($password==md5($pass)&& $new==$new2)
         {
            $pas=md5($new);
            $query = 'UPDATE user set 
                    password ="'.$pas.'" WHERE id ="'.$zz.'"';
                    $result = mysqli_query($db, $query) or die(mysqli_error($db));
          echo "<script> alert('password successfully Updated');
          window.location='../index.php';
          </script>";
       
    }
else{
            echo'Enterd password not Matched';
        }}
    ?>
     <br><br><br><br><br>
     <div class="form" style="margin-left:400px;">  
<form action="profile.php" method="post" enctype="multipart/form-data" autocomplete="off">
  
          <label>Old Password:</label>
        <input type="text" name="password" placeholder="Password" required=""style="margin-left: 60px;"><br><br>
              <label>Enter new Password:</label>
         <input type="text" name="password1" placeholder="Re-Password" required=""style="margin-left: 18px;"><br><br>
          <label>Confirm new Password:</label>
         <input type="text" name="password2" placeholder="Re-Password" required=""style="margin-left: 2px;"><br><br>
     <br>
          <input type="submit" name="Create" value="change" id="change">
          <a href="penalityy.php"style="text-decoration: none;color: white;padding-left: 20px;"id="change"><b>Close</b></a>
</form>
</div>




