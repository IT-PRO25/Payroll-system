<?php
session_start();
include('../../database/connection.php');
include('header.php');
?>
<body>
<!--delete all confirmation-->
      <button type="button" class="btn btn-danger pull-left" data-target="#modal_confirm1" data-toggle="modal" style="margin-top:20px;"><span class="glyphicon glyphicon-trash"></span> Delete All</button>
      <!--end of delete confirmation button-->

    <!--search---->
     <form method="Post" action='searchhistory.php'outocomplete="off">
        <div style="padding-left:300px;float:right;margin-top:20px;margin-right:90px;">
        <input type="text" placeholder="Search data" name="search">
        <button name="submit" style="border-radius: 50px;font-weight: bold; font-size: 16px;">search</button>
</div>
      </form>
    <!--end of search-->
     <h2 style="font-family: Garamond;padding-left: 300px;margin-top:5px;"><center><b>Percent Penality History</b></center></h2>
    <table class="table table-bordered" style="margin-top: -5px;">
      <thead class="alert-success">
        <tr class="static">
          <th>personnel id</th>
          <th>fullname</th>
          <th>Department</th>
          <th>Basic salary</th>
          <th>Amount</th>
          <th>Date</th>
          <th>View</th>
        

        </tr>
      </thead>
      <tbody style="background-color:#fff;">
        <?php
          include('../../database/connection.php');
          
          if(isset($_POST['submit'])){
          $search = $_POST['search'];
          $query = $db->query("SELECT * FROM percent_month WHERE  (id LIKE '%$search%') || (department LIKE '%$search%') || (fullname LIKE '%$search%') ");
          while($fetch = $query->fetch_array()){
         echo '<tr>';
          echo'<td>'.$fetch['id'].'</td>';
          echo'<td>'.$fetch['fullname'].'</td>';
          echo'<td>'.$fetch['department'].'</td>';
          echo'<td>'.$fetch['basic_salary'].'</td>';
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
<script src="../../admin/js/jquery-3.2.1.min.js"></script>
<script src="../../admin/js/bootstrap.js"></script>
</html>