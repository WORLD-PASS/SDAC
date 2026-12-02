<?php

$conn = new mysqli("localhost","root","","php",3306);
session_start();

if(!$conn){
    echo "Connection failed";
}

?>