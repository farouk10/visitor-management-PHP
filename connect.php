<?php 

    $serveur = "localhost";
	$user ="root";
	$pass="";
    
    $options=array(
    
    PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8',
    
    );
    
	try{
        
	$db=new PDO("mysql:host=$serveur;dbname=app",$user,$pass,$options);
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
	echo "Bienvenue";

	}
	catch (PDOException $e){echo "erreur : ".$e->getMessage();}

?>