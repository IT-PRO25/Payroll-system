<?php

  //session_start();
include("../database/connection.php");
include('header.php');
  ?>

<body style="background-color:#F2F3F4;">

<button type="button" class="btn btn-danger pull-left" data-target="#modal_confirm1" data-toggle="modal" style="margin-top: -20px;"><span class="glyphicon glyphicon-trash"></span> Delete All</button>
    <!--search---->
<div style="float:right; margin-top:-10px;padding-right: 80px;">
<form method="post"Action="searchpenamonth.php" autocomplete="off">                                     
 
  <input type="text" name="Search" placeholder="Search Data" style="border:2px solid black;font-weight: bold;">
<button name="search"style="border-radius: 50px;"><b>Search</b></button>
   </form></div>
    <!--end of search-->
    <div style="margin-top:-25px;">
     <h2 style="padding-left: 200px;"><center><span style="color:red;font-size: 25px;">*</span>List of Penality Information<span style="color:red;font-size: 25px; font-weight: bold;">*</span></center></h2>
   </div>
    <hr style="border-top:1px dotted #ccc;" />
      <!--delete all confirmation-->
      <div style="margin-top: -40px;">
    <table class="table table-bordered">
      <thead class="alert-success">
        <tr class="static">
          <th>personnel id</th>
          <th>fullname</th>
          <th>Department</th>
          <th>Amount</th>
          <th>Date</th>
          <th>View</th>
        

        </tr>
      </thead>
      <tbody style="background-color:#fff;">
        <?php
          include('../database/connection.php');
          
          if(isset($_POST['submit'])){
          $search = $_POST['search'];
          $query = $db->query("SELECT * FROM Penality_month WHERE  (id LIKE '%$search%') || (department LIKE '%$search%') || (fullname LIKE '%$search%') ");
          while($fetch = $query->fetch_array()){
         echo '<tr>';
          echo'<td>'.$fetch['id'].'</td>';
          echo'<td>'.$fetch['fullname'].'</td>';
          echo'<td>'.$fetch['department'].'</td>';
          //echo'<td>'.$fetch['basic_salary'].'</td>';
          echo'<td>'.$fetch['amount'].'</td>';
          echo'<td>'.$fetch['date'].'</td>';
          echo'<td>';
            echo ' <a  type="button"  href="detailpena.php?action=detail & id='.$fetch['id'] . '">Detail </a> </td>';
                            echo '</tr> ';
        

          }
        }
        ?>
      </tbody>
    </table>
  </div>
    <!--delete all confirmation div class-->
    <div class="modal fade" id="modal_confirm1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
        </div>
        <div class="modal-body">
          <center><h4>Are you sure you want to delete all data?</h4></center>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">No</button>
          <a type="button" class="btn btn-success" href="alldelete.php">Yes</a>
        </div>
      </div>
    </div>
  </div>
<!--End of Delete confirmation-->
</body>
<script src="../admin/js/jquery-3.2.1.min.js"></script>
<script src="../admin/js/bootstrap.js"></script>
</html>