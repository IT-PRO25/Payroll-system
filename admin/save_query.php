
<?php
require_once '../database/connection.php';

$statusMsg = '';
if(isset($_POST["save"])){
    if(isset($_POST["save"])){
    // Allow certain file formats
    // File upload path
  //$id=$_POST['id'];
$username=$_POST['username'];
 $password1=$_POST['password1'];
 $password2=$_POST['password2'];
  $usertype=$_POST['usertype'];
   $query="SELECT * FROM user WHERE username='".$username."'"; 
   $res=mysqli_query($db,$query); 
    $numrows=mysqli_num_rows($res);  
    if($numrows==0)
    {
  if($password1==$password2)
  {
  $pass=md5($password1);
            $insert2 = "insert into user(username,password,usertype) VALUES ('$username','$pass','$usertype')";
             $res2=mysqli_query($db,$insert2);
              if($res2){
               echo "<script>alert('Account Successfully Created!');
window.location='user.php';
</script>";
            }
          }else{

echo "<script>alert('The Enterd password is not Match!');
window.location='user.php';
</script>";
}
}else{

echo "<script>alert('The Enterd username already exit!');
window.location='user.php';
</script>";
}

}
}

?>
   