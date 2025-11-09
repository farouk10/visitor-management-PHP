<?php 

	
	$serveur = "localhost";
	$user ="root";
	$pass="";
	try{
	$db=new PDO("mysql:host=$serveur;dbname=app",$user,$pass);
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

	
	}
	catch (PDOException $e){echo "erreur : ".$e->getMessage();}
	
	
	$ID=$_GET['idEven'];
	$Nom=$_GET['nomEven'];
	
	
	$req="UPDATE evenements set idEven=? ,nomEven=? WHERE idEven=?";
	
	$stmt=$db->prepare($req);
	$stmt->bindValue(3,$ID,PDO::PARAM_INT);
	$stmt->bindValue(1,$ID,PDO::PARAM_INT);
	$stmt->bindValue(2,$Nom,PDO::PARAM_STR);
	
		
	$stmt->execute();
	
	

	
	header('location: event.php');
	
	
?>