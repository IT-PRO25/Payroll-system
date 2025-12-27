<?php
session_start();
include('../../database/connection.php');
?>

  <!DOCTYPE html>
<html>
<head>
 <title>finance page</title>
   <link rel="icon" type="images/x-icon" href="logo.jfif" /></title>
   <script type="text/javascript">
      function perventBack(){window.history.forward()};
      setTimeout("perventBack()",0);
      window.onunload=function(){null;}
  </script> 
  <div class="header">
    <br>
    <a href="../ind.php">Dashboard</a>&nbsp;&nbsp;&nbsp;&nbsp;
    <a href="../payroll.php">View Payroll</a> 
    <a href="../assigndept.php">Assign Department</a>
       <a href="#">Penality</a>
     <select style="width:20px;"name="forma" onchange="location = this.value;">
    <option value="" hidden>select</option>
  <option value="percentpenality.php">Add Percent(%) Penality</option>
  <option value="penamonthpercent.php">PenalityHistory</option>
    <option value="addotherpenality.php">Add Other Penality</option>
  <option value="penamonthother.php">Other PenalityHistory</option>
 </select> 
     <a href="" id="h" style="padding-left: 570px;"><?php echo"Hello",","," ",$_SESSION['username']?></a> 
  <select style="float: right;width:20px;"name="forma" onchange="location = this.value;">
<option value="" hidden>select</option>
 <option value="#">profile</option>
  <option value="../index.php">logout</option>
 </select>
        
  </div>
  <meta charset="utf-8">
  <link rel="stylesheet" href="../../admin/css/bootstrap.min.css">
  <style type="text/css">
     .header a #h{
        padding-left: 30px;
        font-size: 40px;
    }
      .header{
        background-color:white;
        height: 50px;
        width: 100%;
         margin-top: -10px;
      margin-left: -10px;
      padding-right: 20px;
      }
      .header a{
        color:black;
        text-decoration: none;
        margin-left: 40px;
        font-size: 16px;
  
        
      }
     body{
       background-color:#F2F3F4 ;
     }
       .form
      {
        background-color: orange;
        height: 200px;
        width: 40%;
        margin-left: 200px;
        margin-top: 80px;

      }
      .table{
        width:px;
        padding: 100px;
      }

.count{
 padding-left: 40px;
 padding-top: 30px;


  </style>
<body style="background-color:#F2F3F4;">


    <!--search---->
     <form method="Post" action='searchhistory.php'outocomplete="off">
        <div style="padding-left:300px;float:right;margin-top:25px;margin-right:100px;">
        <input type="text" placeholder="Search data" name="search">
        <button name="submit">search</button>
</div>
      </form>
    <!--end of search-->
     <h2 style="font-family: Garamond;padding-left: 200px;"><center><b>Percent Penality History</b></center></h2>
    <hr style="border-top:1px dotted #ccc;" />
      <!--delete all confirmation-->
      <button type="button" class="btn btn-danger pull-left" data-target="#modal_confirm1" data-toggle="modal"><span class="glyphicon glyphicon-trash"></span> Delete All</button>
      <!--end of delete confirmation button-->
    <table class="table table-bordered">
      <thead class="alert-success">
        <tr>
          <th>personnel id</th>
          <th>fullname</th>
          <th>Department</th>
          <th>Gross salary</th>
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
          $query = $db->query("SELECT * FROM Penality_month WHERE  (id LIKE '%$search%') || (department LIKE '%$search%') || (fullname LIKE '%$search%') ");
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
<script src="../admin/js/jquery-3.2.1.min.js"></script>
<script src="../admin/js/bootstrap.js"></script>
</html>