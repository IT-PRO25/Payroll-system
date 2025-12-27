
<?php
require_once '../database/connection.php';
 //include '../New folder/filesLogic.php';

$statusMsg = '';
if(isset($_POST['yes'])){
    $id=$_POST['id'];
    $phone1=$_POST['number1'];
    $phone2=$_POST['number2'];
    $cname=$_POST['cname'];
    $caddres=$_POST['address'];
    $name=$_POST['gname'];
    $qty=$_POST['gu'];
    // name of the uploaded file
    $filename = $_FILES['myfile']['name'];
    $filename2 = $_FILES['file2']['name'];
     $phot = $_FILES['photo']['name'];




    // destination of the file on the server
    $destination = 'file/guarntie/' . $filename;
    $destination2 = 'file/uploads/' . $filename2;
      $destination3 ='file/uploads/'. $phot;

    // get the file extension
    $extension = pathinfo($filename, PATHINFO_EXTENSION);
     $extension2 = pathinfo($filename2, PATHINFO_EXTENSION);

    // the physical file on a temporary uploads directory on the server
    $file2 = $_FILES['file2']['tmp_name'];
    $size = $_FILES['file2']['size'];
     $file = $_FILES['myfile']['tmp_name'];
     $phots = $_FILES['photo']['tmp_name'];
    $size2 = $_FILES['myfile']['size'];
        // move the uploaded (temporary) file to the specified destination
          move_uploaded_file($file,$destination);
         move_uploaded_file($file2,$destination2);
         move_uploaded_file($phots,$destination3);
          $select = "select * from empfile where id='$id' && Qty='$qty'";
          $q=mysqli_query($db,$select);
          $row=mysqli_fetch_array($q);
      if(mysqli_num_rows($q)>0){
//only photo present
          $id=$row['id'];
          $Qty=$row['Qty'];
           $emp=$row['emp'];
            $gu=$row['gu'];
            $photo=$row['photo'];

            if($photo&&!$gu&&!$emp){
              if($phot==""&&$filename2&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }  elseif($phot&&$filename2&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            } elseif($phot&&$filename2&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot&&$filename2==""&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2==""&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2==""&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
}
//end of only photo present condiion



//photo and gurantie present

   elseif($photo&&$gu&&!$emp){
              if($phot==""&&$filename2&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }  elseif($phot&&$filename2&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            } elseif($phot&&$filename2&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot&&$filename2==""&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2==""&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2==""&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
                    elseif($phot&&$filename2==""&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
}

//end of above





//photo and employee present

   elseif($photo&&!$gu&&$emp){
              if($phot==""&&$filename2&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }  elseif($phot&&$filename2&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            } elseif($phot&&$filename2&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" whereid="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot&&$filename2==""&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2==""&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2==""&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
                    elseif($phot&&$filename2==""&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
}

//end of above

//photo only null

   elseif(!$photo&&$gu&&$emp){
              if($phot==""&&$filename2&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }  elseif($phot&&$filename2&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            } elseif($phot&&$filename2&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot&&$filename2==""&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2==""&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2==""&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
                  elseif($phot&&$filename2==""&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$phot.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
}

//end of above

//employee only present

   elseif(!$photo&&!$gu&&$emp){
              if($phot==""&&$filename2&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }  elseif($phot&&$filename2&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            } elseif($phot&&$filename2&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot&&$filename2==""&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2==""&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2==""&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
                  elseif($phot&&$filename2==""&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
}

//end of above



//employee and photo null

   elseif(!$photo&&$gu && !$emp){
              if($phot==""&&$filename2&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }  elseif($phot&&$filename2&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            } elseif($phot&&$filename2&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot&&$filename2==""&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2==""&&$filename){
          $query='UPDATE  empfile SET gu="'.$filename.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($phot==""&&$filename2==""&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
                  elseif($phot&&$filename2==""&&$filename==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
}

//end of above


    elseif($gu&&$emp&&$photo){
                if($filename2==""&& $filename==""&& $phot==""){
          $query='UPDATE  empfile SET gu="'.$gu.'",emp="'.$emp.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
            elseif($filename==""&&$filename2&& $phot){
                $query='UPDATE  empfile SET emp="'.$emp.'",photo="'.$photo.'",gu="'.$gu.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($filename && $phot&& $filename2==""){
                $query='UPDATE  empfile SET gu="'.$filename.'",photo="'.$photo.'",emp="'.$emp.'"where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
             elseif($filename==""&&$phot&&$filename2==""){
                $query='UPDATE  empfile SET photo="'.$photo.'", emp="'.$emp.'", gu="'.$gu.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }  elseif($filename && $phot==""&& $filename2==""){
                $query='UPDATE  empfile SET photo="'.$photo.'", emp="'.$emp.'", gu="'.$filename.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            } elseif($filename=="" && $phot==""&& $filename2){
                $query='UPDATE  empfile SET photo="'.$photo.'", emp="'.$emp.'", gu="'.$gu.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }elseif($filename&& $phot==""&& $filename2){
                $query='UPDATE  empfile SET photo="'.$photo.'", emp="'.$emp.'", gu="'.$filename.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
            else{
              $query='UPDATE  empfile SET emp="'.$emp.'",gu="'.$filename.'",photo="'.$photo.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
          }

              elseif($emp){
                if($filename2=="" && $photo==""){
          $query='UPDATE  empfile SET emp="'.$emp.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }else{
              $query='UPDATE  empfile SET emp="'.$emp.'" where id="'.$id.'" && Qty="'.$Qty.'"';
              $res2=mysqli_query($db,$query);
              header('location:employee.php');
            }
            }


          
        
          }else{

          $s = "select * from empfile where id='$id'";
          $qs=mysqli_query($db,$s);
          $ro=mysqli_fetch_array($qs);
      if(mysqli_num_rows($qs)>0){
//only photo present
          //$id=$row['id'];
          //$Qty=$row['Qty'];
           $emp=$ro['emp'];
            //$gu=$row['gu'];
            $photo=$ro['photo'];

      $insert="insert into empfile(id,gu,emp,photo,gurantie_name,phone1,phone2,company_name,address,Qty)values('$id','$filename','$emp','$photo','$name','$phone1','$phone2','$cname','$caddres','$qty')";
             $res2=mysqli_query($db,$insert);
               header('location:employee.php');
              }else{

                  $insert3="insert into empfile(id,gu,emp,photo,gurantie_name,phone1,phone2,company_name,address,Qty)values('$id','$filename','$filename2','$phot','$name','$phone1','$phone2','$cname','$caddres','$qty')";
             $res3=mysqli_query($db,$insert3);
               header('location:employee.php');
              }
    
                           }
                         }
          
?>

