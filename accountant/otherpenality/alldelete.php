<?php

    include('../../database/connection.php');
  mysqli_query($db, "DELETE FROM `penality_month`") or die(mysqli_error());
  header("location:penamonth.php");
?>