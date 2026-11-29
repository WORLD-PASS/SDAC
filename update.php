<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
         ProductID:
        <input type="number" name="pid"><br>
        ProductName:
         <input type="text" name="pname"><br>
         ProductPrice:
          <input type="number" name="pprice"><br>
          <button type="submit">submit</button>
</form>
</body>
</html>
<?php
include 'db.php';
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $product_id=$_POST['pid'];
     $product_name=$_POST['pname'];
      $product_price=$_POST['pprice'];

      $sql=$conn->prepare('update product set pname=?,pprice=? where pid=?');
      $sql->bind_param('sdi',$product_name,$product_price,$product_id);
      if($sql->execute()){
        echo'data updated';
      }
      else{
        echo 'data not updated';
      }
}
?>