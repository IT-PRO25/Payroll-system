<?php

//select.php



//database_connection.php

$connect = new PDO("mysql:host=localhost;dbname=payroll", "root", "");



$query = "SELECT * FROM employee ORDER BY id DESC";

$statement = $connect->prepare($query);

if($statement->execute())
{
 while($row = $statement->fetch(PDO::FETCH_ASSOC))
 {
  $data[] = $row;
 }

 echo json_encode($data);
}

?>
