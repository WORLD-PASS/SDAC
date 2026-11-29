<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action=""method="GET">
       Email
        <input type="text" name="uname"><br>
        Password:
        <input type="text" name="pass"><br>
        <br>
         <input type="checkbox" value="subscribe" id="">
          <?php
$subscribe = isset($_GET["subscribe"]) ? "subscribed" : "not subscribed";
?>

        Are you subscribed to the newsltter <br>



<input type="submit">submit</button><br>



</body>
</html>
<?php
if($_SERVER["REQUEST_METHOD"]==="GET"){
    $email=$_GET["uname"];
    $subscribe =$_GET["subscribe"];

    echo "thanku for signing up $email . you have $subscribe to the newsletter";
}
?>