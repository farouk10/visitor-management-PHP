<?php 

/*define("HOSTNAME","localhost");
define("USERNAME","root");
define("PASSWORD","");
define("DATABASE","app");

$dbhandle = new mysqli(HOSTNAME,USERNAME,PASSWORD,DATABASE) or die("Unable to connect to Database");

mysqli_set_charset($dbhandle,"utf8");
	 
	 $id = $_GET['x'];
	 
     
     // reque="DELETE FROM evenements WHERE idEven =$idd"; 
     
     reque = "DELETE FROM `evenements` WHERE `idEven`=$id";
     
     
	$res=mysqli_query($dbhandle,$reque);
	 
	 
    header('location: event.php');*/

    $serveur = "localhost";
	$user ="root";
	$pass="";
	try{
	$db=new PDO("mysql:host=$serveur;dbname=app",$user,$pass);
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

	echo "connexion reussie";
	}
	catch (PDOException $e){echo "erreur : ".$e->getMessage();}
	
	
	$idd = $_GET['x'];
	
	
	$req="DELETE FROM evenements WHERE idEven=?";
	
	$stmt=$db->prepare($req);
	$stmt->bindValue(1,$idd,PDO::PARAM_INT);
		
	$stmt->execute();
	
	header('location: event.php');
	

?>
