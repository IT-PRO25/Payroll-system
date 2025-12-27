
 <?php 
 include('../database/connection.php');

 //Delete  last month Employee late  before the coming month approve and inserted
    $del="delete from late";
    $delres=mysqli_query($db,$del);

        $SQLSELECT = "SELECT * FROM attendance ";
        $result_set =  mysqli_query($db,$SQLSELECT);
        while($row = mysqli_fetch_array($result_set)){
          $late_ins=$row['late_in'];
          $late=fmod((int)$late_ins,20000);
          $idd=$row['id'];
          $fullname=$row['fullname'];
          $department=$row['department'];

          if ($late>0) {
           
         $mysql="SELECT * FROM  employee  WHERE id='$idd' ";
        $query=mysqli_query($db,$mysql);
        $rr=mysqli_fetch_array($query);
        ///$salary=$rr['basic_salary'];
        if(mysqli_num_rows($query)>0) {
       $ss2=$rr['basic_salary'];
          $s2=str_replace(',','',$ss2);
          $salary2=intval($s2);
           $mysqlss="select * from  advanced_salary  WHERE id='".$rr['id']."' ";
        $queryss=mysqli_query($db,$mysqlss);
        $rrs=mysqli_fetch_array($queryss);
       if (mysqli_num_rows($queryss)>0)
       {
         
        $ss1=$rrs['salary'];
         $s1=str_replace(',','',$ss1);
          $salary1=intval($s1);
        $total=$salary2+$salary1;
      }else{
        $salary1=0;
        $total=$salary2+$salary1;
      }
        if($total<=5000){
             $calculate=$late*5;
           }
             elseif ($total>5000 && $total<=10000) {
           $calculate=$late*8.33;
         }
         elseif ($total>10000 && $total<=15000) {
           $calculate=$late*15;
         }
          elseif ($total>15000 && $total<=20000) {
           $calculate=$late*18.33;
         }
          elseif ($total>20000 && $total<=30000) {
           $calculate=$late*21.67;
         }
          elseif ($total>30000 && $total<=40000) {
           $calculate=$late*25;
         }
          elseif ($total>40000 && $total<=50000) {
           $calculate=$late*28.33;
         }
          elseif ($total>50000 && $total<=60000) {
           $calculate=$late*31.67;
         }
          elseif ($total>60000 && $total<=70000) {
           $calculate=$late*35;
         }
          elseif ($total>70000) {
           $calculate=$late*38.33;
         }
           


//a new row authomatically inserted into  employee Late History
   $insert="insert into late_in(id,fullname,department,basic_salary,salary2,Total,late_in,late_balance)
values('".$row['id']."','".$row['fullname']."','".$row['department']."', '".$salary2."', '".$salary1."','".$total."','".$late."' ,'$calculate') ";
  $res=mysqli_query($db,$insert);

//insert new employee late
  $ii="insert into late(id,fullname,department,basic_salary,salary2,Total,late_in,late_balance)
values('".$row['id']."','".$row['fullname']."','".$row['department']."', '".$salary2."', '".$salary1."','".$total."','".$late."' ,'$calculate') ";
$in=mysqli_query($db,$ii);






 }else{
  continue;
 }
}
}

echo"<script>alert('successful Approved');
window.location='viewlate.php';
</script>";
             ?>
