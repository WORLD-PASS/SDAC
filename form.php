<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST">
        Name:
        <input type="text" name="name">
        Email
        <input type="text" name="email">
        Password:
         <input type="text" name="Pass">
         Confirm Password:
         <input type="text" name="Pass2">
         <button type="submit">submit</button>
</form>

        
</body>
</html>
<?php
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $pass=$_POST['Pass'];
    $cpass=$_POST['Pass2'];




    if(empty($name)){
        echo"<script> alert('name cannot be null')</script>";
    }
    if($pass!=$cpass){
        echo"<script>alert('password does not match')</script>";
    }
    

}