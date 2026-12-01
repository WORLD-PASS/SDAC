<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employee_management";

$conn = new mysqli($servername,$username,$password,$dbname,3307);
if(!$conn){
    echo 'not connecteed';

}


?>
