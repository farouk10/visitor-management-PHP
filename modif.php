<?php 

	
	$serveur = "localhost";
	$user ="root";
	$pass="";
	try{
	$db=new PDO("mysql:host=$serveur;dbname=app",$user,$pass);
	$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

	
	}
	catch (PDOException $e){echo "erreur : ".$e->getMessage();}
	
	$idd = $_GET['x']; 
	
	$req="SELECT * FROM enevorg INNER JOIN evenements ON enevorg.idEven=evenements.idEven
    WHERE evenements.idEven=?";
	$stmt=$db->prepare($req);
	$stmt->bindValue(1,$idd,PDO::PARAM_INT);
		
	$stmt->execute();
	
	$lig = $stmt->fetch(PDO::FETCH_OBJ);
    if(!$lig){	
	header('location: event.php');
	}
	$db=null;
?>


<!DOCTYPE html>
<html>
<head>
     <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0">

            <link rel="stylesheet" type="text/css" href="css/recherche.css">
            <link rel="stylesheet" href="css/bootstap.css" type="text/css" media="all">

<title>إدارات المواعيد و التظاهرات</title>
     
<style type="text/css">
     body {
            /*   background: #EFEFEF; */
                padding: 0px;   
                margin: 0px 104px 0px 104px; 
            }   
label {
display: inline-block;
width: 280px;
margin-left: 10px;
}
input[type="submit"] {
margin-left: 294px;
width: 150px;
}
input { margin-bottom: 10px; }
fieldset {
    margin-left: auto;
margin-right: 236px;

width: 650px;
background-color: #E3FAF4;
}
        .corps{ 
      overflow: hidden; 
      margin: 0px auto; 
      width: 100%; 
    } 
        
      .topnav {
  overflow: hidden;
  background-color: #333;
}

.topnav a {
  float: right;
  display: block;
  color: #f2f2f2;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
  font-size: 17px;
}

.topnav a:hover {
  background-color: #ddd;
  color: black;
}

.topnav a.active {
    background-color: #4CAF50;
    color: white;
}
    #titre{
            background-color: antiquewhite;
        }
    .icon{
        height: 20px;
        width: 20px;
    }
    #arabic{
        float: right;
    }
    #formModif{
        float: right;
    }

</style>
</head>

<body>
    
    
    <header>
       <!-- <a href="inscription.php"><img src="images/header.png" width="1350" height="200"></a> -->
        <center> <a href="index.php"><img src="images/logoarefrsk1.png" ></a> </center>    
        </header><br>
     <div class="corps">
                  <div class="colonnes">
    
 
        <div class="container">
                <div class="topnav">
                  <a href="index.php">الرئيسية</a>
                  <a  href="inscription.php">تسجيل الزوار و المرتفقين</a>
                  <a href="rechP1.php">البحث عن المعطيات</a>
                  <a class="active" href="event.php">المواعيد و التظاهرات</a>
                </div>
	           
            
              <center> <h3 id="titre" dir="rtl">إدارات المواعيد و التظاهرات :</h2> </center><br>
    
    
<div id="formModif">

<form action="save.php">   
<fieldset>
    <legend align="right"><B> تعديل الحدث</B> </legend>
    <div id="arabic">
<br><label><B> المعلومات الخاصة بالحدث </B></label>
<table>
<tr><td><input type="text" style ="visibility : hidden;" name="idEven" id="" value= "<?=$lig->idEven?>"></td></tr>
<tr><td><input type="text" name="nomEven" id="" value= "<?=$lig->nomEven?>" required><label>  إسم الحدث </label><br></td></tr>
<!--<tr><td>prix de l'article</td><td><input type="text" name="prix" id="" value= ""></td></tr>
<tr><td>fournisseur</td><td><input type="text" name="fr" id="" value= ""></td></tr>-->
 <tr><td>   <input type="date" name="dateDebut" id="" value= "<?=$lig->dateDebut?>" placeholder="jj/mm/aaaa" required><label>  تاريخ البداية </label><br></td></tr>
 <tr><td>   <input type="date" name="dateFin" id="" value= "<?=$lig->dateFin?>" placeholder="jj/mm/aaaa" required><label>   تاريخ النهاية  </label><br></td></tr>
<tr><td><input type="submit" name="envoyer" id="save" value="حفظ" onclick="return confirm('هل أنت متأكد من إجراء هذا التغيير ؟')"><br></td></tr>
</table>
</fieldset>
</form></div>
            </div>