<?php
$dsn = "mysql:host=localhost;dbname=esh";
$user ="root" ;
$pass ="" ;
$options = array(
    PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4'
);
try{
    $con= new PDO($dsn , $user , $pass, $options);
    echo " ";
}
catch(PDOException $error){
    echo $error->getMessage();
}


?>