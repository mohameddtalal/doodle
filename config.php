<?php
ob_start();
try{
    $con=new PDO("mysql:dbname=doodle;host=localhost","root","");
    $con->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_WARNING); //user can still use website if there is no connect to db

}
catch(PDOException $e){
echo "Connection failed:" . $e->getMessage();
}



?>