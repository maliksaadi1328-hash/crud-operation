<?php
$host = "localhost";
$dbname = "crud";
$username = "root";
$password = "";
try{
    $con = new PDO("mysql:host=$host; dbname=$dbname;charset=utf8mb4", $username, $password);
    $con->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    //echo "Successfully Connected";
}
catch(PDOException $e){
    echo "Failed:" .$e->getMessage();
}
?>