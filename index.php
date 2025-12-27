<?php
session_start();//this the session in order to use the username for many pages and also the session is declared in the login form below 
?>

<!DOCTYPE html>
<html>
<head>

  <title>Hr system</title>
   <link rel="icon" type="images/x-icon" href="image/logo.jfif" />
  
  <script type="text/javascript" language="javascript">
    
   window.history.forward();
      
       
  </script>
 
  <style type="text/css">
   #h{
        padding-left: 30px;
        font-size: 16px;
    }
      .header{
        background-color:black;
        height: 50px;
        width: 100%;
         margin-top: -10px;
      margin-left: -10px;
      padding-right: 20px;
      }
      .header a{
        color:white;
        text-decoration: none;
        margin-left: 40px;
        
      }
     body{
       background-size:1670px;

    
     }
       .form
      {
        background-color: #C0C0C0;
        height: 290px;
        width: 40%;
        margin-left: 500px;
        margin-top: 80px;

      }
      #login{
       margin-left: 130px;
       width: 170px;
          border-radius: 20px;
    border: 1px solid #FF4B2B;
    background-color: #FF4B2B;
    color: #FFFFFF;
    font-size: 12px;
    font-weight: bold;
    padding: 12px 45px;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: transform 80ms ease-in;
      }
input {
    background-color: #eee;
    border: none;
    padding: 12px 15px;
    margin: 8px 0;
    width: 200px;
}


  </style>
</head>
<body background="image/Capture.PNG">
<div class="for" style="float: right;height: 600px;width: 620px;">
<form action="" method="post" enctype="multipart/form-data"autocomplete="off">
    
    <h3 style="text-align: center;"><b></b></h3>
  
    <div style="padding-top: 1px;padding-left: 60px;">
        <img src="image/login.jpg" style="margin-left: 120px;height: 120px;width:130px;border-radius: 70%;
    border: 0px solid black;  padding: 12px 25px;margin-top: 35px;"/>
    <br>
             <?php
    include('database/connection.php');
    if(isset($_POST['submit']))
    {
        $use=$_POST['username'];
        $pass=$_POST['password'];
    $sql="select*from user";
$res=mysqli_query($db,$sql);
while ($row=mysqli_fetch_array($res)){
$passs=md5($pass);
$ut=$row['usertype'];
if($passs==$row['password'] && $use==$row['username'] )
        {
        if($res && $ut=='admin')
        {
            $_SESSION['username']=$_POST['username'];
            $_SESSION['password']=$_POST['password'];

    header('location:admin/home.php');
        }elseif($res && $ut=='hr'){
            $_SESSION['username']=$_POST['username'];
            $_SESSION['password']=$_POST['password'];

           header('location:hr/home.php');
        }elseif($res && $ut=='late'){
            $_SESSION['username']=$_POST['username'];
            $_SESSION['password']=$_POST['password'];

            header('location:deduction/penality.php');
        }
        elseif($res && $ut=='penality'){
            $_SESSION['username']=$_POST['username'];
            $_SESSION['password']=$_POST['password'];

            header('location:penality/penalityy.php');
        }
         elseif($res && $ut=='fmanager'){
            $_SESSION['username']=$_POST['username'];
            $_SESSION['password']=$_POST['password'];

            header('location:finance-m/ind.php');
        }

elseif($res && $ut=='accountant'){
   // $_SESSION['id']=$_POST['id'];
  //header('location:accountant/accountant.php');            
$un=$_POST['username'];
 $_SESSION['username']=$_POST['username'];
             $sss="select * from user where username='$un'";
             $qqq=mysqli_query($db,$sss);
             $ff=mysqli_fetch_array($qqq);
             $_SESSION['id']=$ff['id'];
             $_SESSION['usertype']=$ff['usertype'];
                 $_SESSION['username']=$_POST['username'];
                 $_SESSION['password']=$_POST['password'];
            header('location:accountant/accountant.php');
        }}
            elseif($passs!=$row['password'] && $use!=$row['username'] ){
    echo "<script>alert('You are Enterd Incorrect password and username!');
window.location='index.php';
</script>";
        }        elseif($use!=$row['username'] ){
    echo "<script>alert('The Enterd username is not Exit!');
window.location='index.php';
</script>";
        }  elseif($passs!=$row['password']){
    echo "<script>alert('The Enterd password is not Exit!');
window.location='index.php';
</script>";
        }
       
         }
}
    

    ?>
<div style="background-color: white;width: 75%;">
    &nbsp;  &nbsp;  &nbsp;<label>Enter username:</label>
          &nbsp;  &nbsp;<input type="text" name="username" placeholder="username"><br><br>
           &nbsp;  &nbsp;  &nbsp;<label>Enter Password:</label>
         &nbsp;  &nbsp;<input type="Password" name="password" placeholder="Password" ><br><br>
          <input type="submit" name="submit" value="Login" id="login">
      </div>
</form>
</body>
</html>



