<?php

    include('../database/connection.php');
  mysqli_query($db, "DELETE FROM `user`") or die(mysqli_error());
  header("location:user.php");
?>
