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
<div style="float:right; margin-top:10px;margin-right: 120px;">
<form method="post" action="penamonthsearch.php">                                     
  <input type="text" name="search" placeholder="Search Data">
<button name="submit"style="padding: 1px 12px 1px 12px;"><b>Search</b></button>
   </form></div>
<h3 style="text-align:center;font-family: gergorian;"> Add Other penality</h3>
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
 if(isset($_POST['submit'])){
          $search = $_POST['search'];
        $query=$db->query("SELECT * FROM employee WHERE (id LIKE'%$search%') || (fullname LIKE '%$search%') || (gender LIKE '%$search%') || (department LIKE '%$search%')");
    while($row=$query->fetch_array()){
          echo'<tr>';
            
            echo'<td>'.$row['id'].'</td>';
              echo'<td>'.$row['fullname'].'</td>';
                echo'<td>'.$row['department'].'</td>';
                  echo'<td>'.$row['basic_salary'].'</td>'; 
                  ?>

               <td> <a href="addpena.php?id=<?php echo $row['id'];?>"><button type="button" class="btn btn-primary"style="color:orange;"><b>Add Deduction</b></button></a></td>
                   
                 <?php  
          echo'</tr>';

}}
   

  ?>

</table><br><br>
 


          </div></div>

  </body>
</html>
    <script src="../admin/js/jquery-3.2.1.min.js"></script>
<script src="../admin/js/bootstrap.js"></script>