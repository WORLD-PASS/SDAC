<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "demo";

$conn = new mysqli($servername,$username,$password,$dbname);
if(!$conn){
    echo 'not connecteed';

}

else{
    echo 'connected to bd';
}

?>