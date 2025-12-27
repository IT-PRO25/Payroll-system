<?php 
include('../database/connection.php');
include('header.php');
//include('edits.php');
$ii=$_GET['id'];
$query = 'SELECT * FROM user
              WHERE
              id ='.$_GET['id'];
            $result = mysqli_query($db, $query) or die(mysqli_error($db));
              while($row = mysqli_fetch_array($result))
              {   
                $zz= $row['id'];
                $username= $row['username'];
                $password=$row['password'];
                $usertype=$row['usertype'];
             
             
              }
              
              $id = $_GET['id'];
 ?>
	
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>Hr system</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" />
    
  </title>
  <style type="text/css">

/* Style the label to display next to the inputs */
label {
  padding: 12px 12px 12px 0;
  display: inline-block;
}

/* Style the submit button */
#update {
	 margin-left: 130px;
       width: 120px;
          border-radius: 20px;
    border: 1px solid #FF4B2B;
    background-color: #FF4B2B;
    color: #FFFFFF;
    font-size: 10px;
    font-weight: bold;
    padding: 2px 5px;
    letter-spacing: 1px;
    text-transform: uppercase;
    transition: transform 80ms ease-in;
}

/* Style the container */
.container {
  border-radius: 5px;
  background-color: #f2f2f2;
  padding: 20px;
  margin-left: 400px;
}

/* Floating column for labels: 25% width */
.col-25 {
  float: left;
  padding-left: 50px;
  width: 25%;
  margin-top: 6px;
}

/* Floating column for inputs: 75% width */
.col-75 {
  float: left;
  margin-left:-180px;
  width: 35%;
  margin-top: 20px;
}

/* Clear floats after the columns */
.row:after {
  content: "";
  display: table;
  clear: both;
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

</head>

<body>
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



   
  <div class="image-upload">
    <label for="file-input">
        <img src="<?php echo $imageURL; ?>" style="height: 70px;width: 90px;margin-left: 240px; margin-top: -150px; border-radius: 70%;">
    </label> 
  
</div>







	<div class="container" style="margin-top: 40px;">
   <form role="form" method="post" action="edits.php">
   	<div>
    <input type="hidden" name="id" value="<?php echo $zz; ?>" />      
   	</div>
    <div class="row">
      <div class="col-25">
        <label>username</label>
      </div>
      <div class="col-75">
        &nbsp;&nbsp;&nbsp;&nbsp;
       <input type="text"   name="username" value="<?php echo $username; ?>">
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <label>password</label>
      </div>
      <div class="col-75">
        &nbsp;&nbsp;&nbsp;&nbsp;
     <input type="text"  name="password" value="<?php echo $password; ?>"><br>
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <label for="country">Usertype</label>
      </div>
      <div class="col-75">
        &nbsp;&nbsp;&nbsp;&nbsp;
          <select id="country" name="usertype"value="<?php echo $usertype; ?>">
             <option value="admin">Admin</option>
             <option value="hr">HR</option>
             <option value="late">Late</option>
             <option value="penality">Penality</option>
             <option value="fmanager">F-Manager</option>
             <option value="accountant">Accountant</option>
                      </select>
      </div>
    </div>
    <br>
    <button type="submit" name="submit" id="update" style="margin-left:50px;">Update Record</button> 
      <button id="update" style="margin-left: 80px;"> <a href="user.php" style="color: white; text-decoration: none;">Back </a></button> 
  
  </form>

</div>
             
</body>
</html>
           
                        