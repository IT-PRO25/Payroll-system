<?php
session_start();
include('../../database/connection.php');
include('header.php');
?>

</head>
<body>
<hr style="border-top:1px dotted #ccc;margin-top: -3px;" />

<h3 style="text-align:center;font-family: gergorian;">Percent penality</h3>

<div style="padding-left: 50px;">
<div class="col"style="width: 250px;float: left;">
      
        </div>

      </div>
      <div style="float:right; margin-top:-30px;margin-right: 100px;">
<form method="post" action="searchemployee.php">                                     
 
  <input type="text" name="Search" placeholder="Search Data">
<button name="search"><b>Search</b></button>
   </form></div>


<table class="table table-bordered">
     <thead class="alert-success">
       
            <tr class="static">
              
              <th style="text-align: center;">personnel id</th>
              <th style="text-align: center;">Fullname</th>
              <th style="text-align: center;">Department</th>
             <th style="text-align: center;">Gross Salary</th>
              <th style="text-align: center;">Action</th>
   
            </tr> 
          </thead>
<?php
include('../../database/connection.php');
if (isset($_POST['search'])) {
  $search=$_POST['Search'];
   $query = $db->query("SELECT * FROM employee WHERE (id LIKE '%$search%') || (fullname LIKE '%$search%')||(department LIKE '%$search%')");
          if (mysqli_num_rows($query)>0) {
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
       else{
  echo "data not found!";
}
}
  ?>

</table><br><br>
 


          </div></div>

  </body>
</html>
    <script src="../admin/js/jquery-3.2.1.min.js"></script>
<script src="../admin/js/bootstrap.js"></script>