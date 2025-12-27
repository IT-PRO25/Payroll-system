<?php
session_start();
$username=$_SESSION['username'];
if(!$username){
  header('location:../../index.php');
}
include('header.php');
?>
  
</head>
<body>
<hr style="border-top:1px dotted #ccc;margin-top: 3px;" />
<div style="float:right; margin-top:-5px;margin-right: 100px;">
<form method="post" action="penamonthsearch.php" autocomplete="off">                                     
  <input type="text" name="search" placeholder="Search Data">
<button name="submit"style="padding: 1px 12px 1px 12px;"><b>Search</b></button>
   </form></div>
   <div style="margin-top: -15px;">
<h3 style="margin-left:600px;"><span style="color: red;font-size:23px;font-weight: bold;">*</span>Add Other penality<span style="color: red;font-size:23px;font-weight: bold;">*</span></h3>
</div>
<div style="padding-left: 50px;">
<div class="col"style="width: 250px;float: left;">
      
        </div>

      </div>

<table class="table table-bordered">
     <thead class="alert-success">
       
            <tr class="static">
              
              <th style="text-align: center;">personnel id</th>
              <th style="text-align: center;">Fullname</th>
              <th style="text-align: center;">Department</th>
             <th style="text-align: center;">Basic Salary</th>
              <th style="text-align: center;">Action</th>
   
            </tr> 
          </thead>
<?php
include('../../database/connection.php');
   $select="select*from employee";
   $res=mysqli_query($db,$select);
    while($row=$res->fetch_array()){
          echo'<tr>';
            
            echo'<td>'.$row['id'].'</td>';
              echo'<td>'.$row['fullname'].'</td>';
                echo'<td>'.$row['department'].'</td>';
                  echo'<td>'.$row['basic_salary'].'</td>'; 
                  ?>

               <td> <a href="addpena.php?id=<?php echo $row['id'];?>"><button type="button" class="btn btn-primary"style="color:orange;"><b>Add Deduction</b></button></a></td>
                   
                 <?php  
          echo'</tr>';

}
  ?>

</table><br><br>
 


          </div></div>

  </body>
</html>
    <script src="../admin/js/jquery-3.2.1.min.js"></script>
<script src="../admin/js/bootstrap.js"></script>