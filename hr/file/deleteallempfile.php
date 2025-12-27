<?php
include('../../database/connection.php');
$delete="delete from empfile";
$result=mysqli_query($db,$delete);
header('location:downloads.php');
?>