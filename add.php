<?php 

define("HOSTNAME","localhost");
define("USERNAME","root");
define("PASSWORD","");
define("DATABASE","app");

$dbhandle = new mysqli(HOSTNAME,USERNAME,PASSWORD,DATABASE) or die("Unable to connect to Database");

mysqli_set_charset($dbhandle,"utf8");
	
	
	$nomEven =$_POST['nomEven'];
	

	$query="INSERT INTO `evenements`(`nomEven`) VALUES ('$nomEven')";
    
    $sql=mysqli_query($dbhandle,$query);
    
    if(!$sql)
    {
      // something went wrong with the query, add error handling here
      trigger_error('query failed', E_USER_ERROR);
    }
    
    $idEvent = mysqli_insert_id($dbhandle);
    
    $idDestin =$_POST['idDestin'];
    $dateDebut =$_POST['dateDebut'];
    $dateFin =$_POST['dateFin'];
    $query="INSERT INTO `enevorg`(`dateDebut`,`hDebut`,`dateFin`,`hFin`,`place`,`sujetEven`,`idDestin`,`idEven`)
    VALUES (DATE( NOW() ),'NULL',DATE( NOW() ),'NULL','x','y',$idDestin,$idEvent)";

    $sql = mysqli_query($dbhandle,$query);

    

	header('location: event.php');
	

?>
