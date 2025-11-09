<!DOCTYPE html>
<html>
<head><?php include "connection.php"; ?>
     <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0">

            <link rel="stylesheet" type="text/css" href="css/recherche.css">
            <link rel="stylesheet" href="css/style.css" type="text/css" media="all">
            <link rel="stylesheet" href="css/bootstap.css" type="text/css" media="all">
            <link rel="stylesheet" href="css/datatable.css" type="text/css" media="all">

            <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>  
            <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />  
            <script src="https://cdn.datatables.net/1.10.12/js/jquery.dataTables.min.js"></script>  
            <script src="https://cdn.datatables.net/1.10.12/js/dataTables.bootstrap.min.js"></script>            
            <link rel="stylesheet" href="https://cdn.datatables.net/1.10.12/css/dataTables.bootstrap.min.css" /> 
<title> إدارات المواعيد و التظاهرات </title>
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
    h2{text-decoration:underline;
    padding-right: 65px;}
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


 <div class='table-responsive'> 
<table id='visitor_data' class='table table-striped table-bordered'>
<thead>
                
<tr> <th> إسم الحدث </th> <th> القسم المنظم </th><th> تاريخ البداية </th><th> تاريخ النهاية </th></tr>
    </thead>
    <tbody>
    <?php

	
	$query="SELECT * FROM enevorg INNER JOIN evenements ON enevorg.idEven=evenements.idEven
                                    INNER JOIN destination ON enevorg.idDestin=destination.idDestin";
    
     $result = mysqli_query($dbhandle,$query);
    
	while($rs = mysqli_fetch_array($result))
    {  ?>
                    <tr>
    
                            <?php echo "<td >" .$rs['nomEven']. "</td>"; ?>  
                            <?php echo "<td >" .$rs['nomDiv']. "</td>"; ?>
                            <?php echo "<td >" .$rs['dateDebut']. "</td>"; ?>
                            <?php echo "<td >" .$rs['dateFin']. "</td>"; ?>
                          
                            <td><center> <a href="del.php?x=<?=$rs['idEven'];?>" onclick="return confirm('هل أنت متأكد أنك تريد حذف هذا الحدث بشكل نهائي؟')"> <img class="icon" src="images/supprimer-icone-5418-64.png " > </a></center></td>
	                        <td>  <a href="modif.php?x=<?=$rs['idEven'];?>" > <center><img class="icon" src="images/edit.ico" ></center> </a></td>
                         <?php }?>
                   </tr>
	

    </tbody>
     </table></div>

<h2 dir="rtl"> إضافة حدث جديد </h2>
<form action="add.php" method="post">   

<div id="arabic">
<input type="text" name="nomEven" id="" value= "" placeholder="الحدث" required><label>  إسم الحدث </label><br>
    
         
                  
                    
                        <select name="idDestin" required> 
                            <option value= "" >قائمة الأقسام</option>
                            <?php
                            
                                $sql="SELECT * FROM destination ";
                                $result=$dbhandle->query($sql);
                            
                                while($rs=$result->fetch_assoc()){ ?>
                                
                                <?php if($rs["nomDiv"]!='') {
                                    
                                    $DIV=$rs["nomDiv"];
                                    
                                }elseif($rs["DP"]!=''){
                                    
                                    $DIV=$rs["DP"];
                                    
                                }elseif($rs["etabScolaire"]!=''){
                                    
                                    $DIV=$rs["etabScolaire"];
                                    
                                }else
                                    $DIV='Aref';
                                
                            
                            
                            
                            ?>
                                
                                <option value= "<?php echo $rs["idDestin"] ?>" ><?php echo $DIV ?>  </option>
                                
                           <?php } ?>
                            
                         </select> <label>القسم المنظم</label>  <br>    
    <input type="date" name="dateDebut" id="" value= "" placeholder="aaaa-mm-jj" required><label>  تاريخ البداية </label><br>
    <input type="date" name="dateFin" id="" value= "" placeholder="aaaa-mm-jj" required><label>   تاريخ النهاية  </label><br>

    
    <input type="submit" name="aj" id="aj" value="جديد"> 
        
  
</div>
</form>
                      </div></div></div>
</body>
</html>



<script src="js/dataTable.js"></script>
<script src="js/jquery.dataTables.min.js"></script>
