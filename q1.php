<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="POST" >
        Name:
        <input type="text" name="name"><br>
        Age:
        <input type="text" name="age"><br>
        Gender:
        <select name="gender" id="">
            <option value="male">male</option>
             <option value="female">female</option>
              <option value="other">other</option>
</select><br>

<button type="submit">submit</button>


    </form>
</body>
</html>
<?php
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name=$_POST["name"];
    $age=$_POST["age"];
    $gender=$_POST["gender"];

    echo "hello myself $name.!!!<br> My age is $age-years and my gender is $gender ";
}
?>