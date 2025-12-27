<?php
include('../../database/connection.php');
include('header.php');
?>
<style type="text/css">
  
  td {
  padding-top: 7px;
  padding-bottom: 10px;
}
</style>

<br>
<br>
  
<table style="width: 80%; margin-top: 120px;">
  <thead>
  <tr>
     <th style="font-weight: bold;">
    #
  </th>
  <th>
    Guarantee Name
  </th>
  <th>
    Company Name
  </th>
  <th>
   Company Address
  </th>
  <th>
    Phone Number-1
  </th>
 <th>
    Phone Number-2
  </th>
  <th>
    Gurantie_File
  </th>
  </tr>
  </thead>

  <tbody style="padd">

<?php
$photo="";

              $id =$_GET['id'];
              $select="select*from empfile where id='$id'";
              $result = mysqli_query($db, $select) or die(mysqli_error($db));
              while($row = mysqli_fetch_array($result))
              {   
                $zz= $row['id'];
                $gu= $row['gu'];
                $emp= $row['emp'];
                $gurantie_name=$row['gurantie_name'];
                $phone1=$row['phone1'];
                $phone2=$row['phone2'];
                $company_name= $row['company_name'];
                $address=$row['address'];
                $Qty=$row['Qty'];
                $id = $_GET['id'];
                $photo = $row['photo'];


?>  
 <tr>
              <td style="width: 10%; text-align: center;"> <?php echo $Qty; ?> </td>
              <td style="width: 20%; text-align: center;"> <?php echo $gurantie_name; ?> </td>
              <td style="width: 20%; text-align: center;"> <?php echo $company_name; ?> </td>
              <td style="width: 20%; text-align: center;"> <?php echo $address; ?> </td>
              <td style="width: 15%; text-align: center;"> <?php echo $phone1; ?> </td>
              <td style="width: 15%; text-align: center;"> <?php echo $phone2; ?> </td>
              <?php
      echo' <td style="width: 15%; text-align: center;"><a href="guarntie/'.$gu.'"style="text-decoration: none;color:green;font-weight:bold;">&nbsp;&nbsp;&nbsp;'.$gu.'</a></td>';
              ?>

    </tr>


<?php }
          
              ?>
  </tbody>


</table>
<?php
if($photo!=""){
        $imageURL = 'uploads/'.$photo;?>
               <img src="<?php echo $imageURL; ?>"style="margin-left: 540px;height: 90px;border-radius: 70%;
    border: 1px solid black;  padding: 3px 8px;margin-top: -300px;margin-bottom: 120px;"/>
    <?php
  }
        else{?>
      
        <img src="<?php echo '../../image/icon.png'; ?>"style="margin-left: 520px;height: 90px;border-radius: 70%;
    border: 1px solid black;  padding: 3px 8px;margin-top: -300px; margin-bottom: 120px;"/>
        <?php
      }

?>


