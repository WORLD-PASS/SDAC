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
          ProductCategory:
           <input type="text" name="pcategory"><br>
           ProductQuantity:
            <input type="number" name="pquantity"><br>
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
       $product_category=$_POST['pcategory'];
        $product_quantity=$_POST['pquantity'];

        $sql=$conn->prepare('insert into product values(?,?,?,?,?)');
        $sql->bind_param('isdsi',$product_id,$product_name,$product_price,$product_category,$product_quantity);
        if($sql->execute()){
            echo 'data inserted';
        }
        else{
            echo 'data not inserted';
        }


}
?>