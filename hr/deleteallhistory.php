<?php
include('../database/connection.php');

$delete="delete from employee_history";
$result=mysqli_query($db,$delete);
header('location:history.php');
include('header.php');
?>