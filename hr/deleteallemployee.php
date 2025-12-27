<?php
include('../database/connection.php');
$delete="delete from employee";
$result=mysqli_query($db,$delete);
header("location:employee.php");
?>