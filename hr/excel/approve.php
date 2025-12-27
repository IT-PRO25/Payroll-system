<?php
include('../../database/connection.php');
$delt="delete from normal_ot";
$delres=mysqli_query($db,$delt);
header('location:normal ot.php');
?>