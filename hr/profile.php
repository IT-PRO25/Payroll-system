<?php
include("header.php");
  include('../database/connection.php');
  $username=$_SESSION['username'];
?>
<style type="text/css">
    #change{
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
        $imageURL = 'userphoto/photo/'.$rows['photo'];?>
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
        <img src="<?php echo $imageURL; ?>" style="height: 70px;width: 90px;margin-left: 260px; margin-top: -130px; border-radius: 70%;">
    </label>

    <input id="file-input" type="file"  name="userphoto" / required>
    
    <button type="submit" name="UP" style="border: 0px;"><img src="../image/uplod.png" style="margin-top: -90px;margin-left: 350px;width: 50px;"></button>
</div>
</form>
         <?php
         $query ="select*from user where username='$username' ";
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
        //$res=mysqli_query($db,$query);
        echo "<script> alert('password successfully Updated');
          window.location='../index.php';
          </script>";
    }
else{
            echo'Enterd password not Matched';
        }}
    ?>
     <div style="margin-left:400px;margin-top:106px;">
        <form action="profile.php" method="post" enctype="multipart/form-data" autocomplete="off">
          <label>Old Password:</label>
        <input type="text" name="password" placeholder="Password" required=""style="margin-left: 60px;"><br><br>
              <label>Enter new Password:</label>
         <input type="text" name="password1" placeholder="Enter-Password" required=""style="margin-left: 18px;"><br><br>
          <label>Confirm new Password:</label>
         <input type="text" name="password2" placeholder="Re-Password" required=""style="margin-left: 2px;"><br><br>
     <br>
          <input type="submit" name="Create" value="change" id="change" style="margin-left:30px;width: 130px;">
          <a href="home.php"style="text-decoration: none;color: white;padding-left: 30px;font-size: 9px;"id="change"><b>Close</b></a>
      </div>
</form>
</div>




