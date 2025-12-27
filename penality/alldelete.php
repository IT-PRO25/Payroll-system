<?php

    include('../database/connection.php');
  mysqli_query($db, "DELETE FROM `penality`") or die(mysqli_error());
  header("location:penamonth.php");
?>