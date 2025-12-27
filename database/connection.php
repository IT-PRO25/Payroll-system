
<?php
$mysql_hostname = "localhost";
$mysql_user = "root";
$mysql_password = "";
$mysql_database = "payroll";
$db = mysqli_connect($mysql_hostname, $mysql_user, $mysql_password) 
or die("Opps some connection thing went wrong");
$d=mysqli_select_db($db,$mysql_database) or die("Opps some thing went wrong".mysqli_connect_error());
//mysqli_set_charset($d , 'utf8');
?>