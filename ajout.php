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
    
	/* echo "Bienvenido "; */

	}
	catch (PDOException $e){echo "erreur : ".$e->getMessage();}
    
    
    $Nom =$_POST['nomPrenom'];
    $tel=$_POST['tel'];
	$cin =$_POST['cin'];
    $email=$_POST['email'];
    $sexe=$_POST['sexe'];
    
    
	$req="INSERT INTO visiteur values('',?,?,?,?,?)";
	
	$stmt=$db->prepare($req);
    
	$stmt->bindValue(1,$Nom,PDO::PARAM_STR);
    
    $stmt->bindValue(2,$tel,PDO::PARAM_INT);
    
	$stmt->bindValue(4,$cin,PDO::PARAM_INT);
    
    $stmt->bindValue(3,$email,PDO::PARAM_STR);
    
    $stmt->bindValue(5,$sexe,PDO::PARAM_STR);
    
	$stmt->execute();
    
    $idVisiteur = $db->lastinsertid();
    
	///////////////////////////////////////
    
    $nomVisite=$_POST['nomVisite'];
    
    if($nomVisite=="visiteur")
    {
        $idTypeVisite=1;
    }
    
    elseif($nomVisite=="père")
    {
        $idTypeVisite=2;
    }
    elseif($nomVisite=="x")
    {
        $idTypeVisite=3;
    }
    
    ///////////////////////////////////
    
    $typeDemt = $_POST["typeDem"];
    
    if($typeDemt==1)
    {
         $idDestin=3;
    }
    elseif($typeDemt==2)
    {
         $idDestin=1;
    }
    elseif($typeDemt==3)
    {
         $idDestin=2;
    }
    elseif($typeDemt==4)
    {
         $idDestin=4;
    }
    elseif($typeDemt==5)
    {
         $idDestin=4;
    }
    elseif($typeDemt==6)
    {
         $idDestin=4;
    }
    elseif($typeDemt==7)
    {
         $idDestin=4;
    }
    elseif($typeDemt==8)
    {
         $idDestin=4;
    }
    
    else
    {
         $idDestin=4;
    }
$idObjet=$typeDemt;    
                        /*$date=$_POST["date"];*/
                        $DateProchVisit = $_POST["DateProchVisit"];
                        $sujet = $_POST["sujet"];
                        $realiser = $_POST["realiser"];
                        $remarque = $_POST["remarque"];


                            $req2="INSERT INTO visitypobj values('',DATE( NOW() ),?,?,?,?,?,?,?)";

                            $stmt2=$db->prepare($req2);
                           /* $stmt2->bindValue(1,$date,PDO::PARAM_STR);*/
                            $stmt2->bindValue(1,$sujet,PDO::PARAM_STR);
                            $stmt2->bindValue(2,$realiser,PDO::PARAM_STR);
                            $stmt2->bindValue(3,$DateProchVisit,PDO::PARAM_STR);
                            $stmt2->bindValue(4,$remarque,PDO::PARAM_STR);
                            $stmt2->bindValue(5,$idVisiteur,PDO::PARAM_INT);
                            $stmt2->bindValue(6,$idTypeVisite,PDO::PARAM_INT);
                            $stmt2->bindValue(7,$idObjet,PDO::PARAM_INT);

                            $stmt2->execute();
        
    
    
   /*	header('location: formulaire.php');*/

?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
	<head>
		<title> تسجيل الزوار و المرتفقين </title>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <style>
            body {
            /*   background: #EFEFEF; */
                padding: 0px;   
                margin: 0px 104px 0px 104px; 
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
        
        </style>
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
                  <a class="active" href="inscription.php">تسجيل الزوار و المرتفقين</a>
                  <a href="rechP1.php">البحث عن المعطيات</a>
                  <a href="event.php">المواعيد و التظاهرات</a>
                </div>
	           
            
              <center> <h3 id="titre" dir="rtl"> بطاقة الزائر :</h2> </center>
    <div id="imprimer">
        
       <h2> معطيات شخصية للزائر</h2>
        
         الإسم و النسب : <?php echo $_POST['nomPrenom']; ?> <br>
         رقم البطاقة الوطنية : <?php echo $_POST['cin']; ?> <br>
         الهاتف : <?php echo $_POST['tel']; ?> <br>
         الجنس : <?php echo $_POST['sexe']; ?> <br>
         البريد الإلكتروني : <?php echo $_POST['email']; ?> <br>
        
        <h2> الهدف من الزيارة</h2>
        
        نوع الزيارة : <?php echo $_POST['nomVisite']; ?> <br>
        نوع الطلب: <?php echo $_POST['typeDem']; ?> <br>
        الموضوع: <?php echo $_POST['sujet']; ?> <br>
        
        <h2> الجهة المعنية</h2>
        
        
        
         القسم : <?php echo $_POST['nomDiv']; ?> <br>
         المصلحة : <?php echo $_POST['nomServ']; ?> <br>
         هاتف رئيس المصلحة : <?php echo $_POST['telServ']; ?> <br>
         الطابق : <?php echo $_POST['etage']; ?> <br>
        
        <?php 
        
        if(isset($_POST['DP'])){ ?>
            
            المديرية الإقليمية : <?php echo $_POST['DP']; ?> <br>
        
         <?php 
        }elseif(isset($_POST['etabScolaire'])){ ?>
        
        المؤسسة التعليمية :  <?php  echo $_POST['etabScolaire'] ; ?> <br>
        
         <?php 
                                               
        }elseif(isset($_POST['Aref'])){  ?>
        
            Aref :  <?php  echo $_POST['Aref'] ; }?>
        
            
            </div>
            <form>
  <input id="impression" name="impression" type="button" onclick="print()" value="Imprimer cette page" />
                <br><br>
</form>
            
</body>
                      
</html>
<script type="text/javascript">
function print() {
     
    var zone = document.getElementById("imprimer");
    var f = window.open(
        "",
        "",
"height=730,width=920,toolbar=0,menubar=0,scrollbars=1,resizable=0,status=0,location=0,left=10,top=10"
    );
    f.document.write('<html><head><title>Impression</title></head><body onload="window.print();window.close();">'+zone.innerHTML+'</body></html>');
    f.document.close();
    return;
}
</script>