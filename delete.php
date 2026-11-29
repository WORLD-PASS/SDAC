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
        <input type="number" name="pid">
        <button type="submit">submit</button>
</form>
</body>
</html>
<?php
include 'db.php';
if($_SERVER["REQUEST_METHOD"]==="POST"){
     $product_id=$_POST['pid'];

       $sql=$conn->prepare('delete from product where pid=?');
      $sql->bind_param('i' ,$product_id);
      if($sql->execute()){
        echo 'data deleted';

      }
      else{
        echo 'data not deleted';
      }
}
?>