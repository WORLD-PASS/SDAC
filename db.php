<?php
$servername="localhost";
$username="root";
$password="";
$dbname="demo";

$conn= new mysqli($servername,$username,$password,$dbname,3307);

if(!$conn){
    echo'no connected';
}

?>