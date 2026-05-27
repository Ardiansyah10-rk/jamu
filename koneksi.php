<?php 
try{
	$kon = new \PDO('sqlite:'.__DIR__.'/jamu.db');
}catch(\PDOException $e){
    echo $e->getMessage();
}

$namaToko = "Jamu Wonogiri";

include('./pekerja.php');