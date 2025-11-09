<!DOCTYPE html>

<html>

<head>
    
    <title>Recherche</title>
    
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
       <title>البحث عن المعطيات</title>

     <style>
        #titre{
            background-color: ;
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
      .container{
          background-color:  ;
      }
      .table-responsive{
           background-color: ;
      }
      #border{
          border: 1px solid black;
          border-radius: 5px;
          padding: 5px ;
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
          <?php require_once("connection.php"); ?>
          
    <div id="header"></div>
          
        <div class="container">
            
            
            
              <div class="topnav">
                      <a href="index.php">الرئيسية</a>
                        <a href="inscription.php">تسجيل الزوار و المرتفقين</a>
                      <a  class="active"  href="rechP1.php">البحث عن المعطيات</a>
                      <a href="event.php">المواعيد و التظاهرات</a>
                    </div>

            
            
            
            
            
            
            
            
            
            
              
  <center> <h3 id="titre" dir="rtl"> البحث عن المعطيات :</h2> </center> <br>
  <div id="border" >            
  <form class="form-inline" name="registre" action="rech.php" method="post">
      
    <div class="form-group">
        <label for="nom">الإسم و النسب</label>
        <input type="text" class="form-control" id="nom" placeholder="الإسم و النسب" name="nomPrenom" value= "">
    </div>&nbsp;&nbsp;
      
    <div class="form-group">
      <label for="cin">رقم البطاقة الوطنية</label>
      <input type="text" class="form-control" name="cin" placeholder="رقم البطاقة الوطنية" id="cin" value= "">
    </div>&nbsp;&nbsp;
      
    <div class="form-group">
        <label for="date">التاريخ</label>
        <input type="date" class="form-control" name="date" placeholder="aaaa-mm-jj" id="date" value= "" >
    </div>&nbsp;&nbsp;
      
      <div class="form-group">
            <label for="sujet">الموضوع</label></td>
            <input type="text" class="form-control" name="sujet" placeholder="الموضوع" id="sujet" value= "" >
    </div>&nbsp;&nbsp; 
              
    <div class="form-group">
            <label for="nomVisite">نوع الزائر</label></td>
            <select name="nomVisite" class=form-control> 
                            <option value= "" >نوع الزائر</option>
                            
                            <?php
                                $sql="SELECT * FROM type ";
                                $result=$dbhandle->query($sql);
                                while($rs=$result->fetch_assoc()){ ?>
                                <option value= "<?php echo $rs["nomVisite"] ?>" ><?php echo $rs["nomVisite"] ?>  </option>
                                
                           <?php } ?>
                            
                         </select> 
    </div>
          <br><br>
          
          <div class="form-group" >
           &nbsp;&nbsp;&nbsp;&nbsp; <label for="sujet">نوع الطلب</label></td>
            
          <select name="typeDem" class=form-control> 
                            <option value= "" >نوع الطلب</option>
                            <?php
                                $sql="SELECT * FROM objet ";
                                $result=$dbhandle->query($sql);
                                while($rs=$result->fetch_assoc()){ ?>
                                <option value= "<?php echo $rs["typeDem"] ?>" ><?php echo $rs["typeDem"] ?>  </option>
                                
                           <?php } ?>
                            
                         </select> 
          
         </div>&nbsp;&nbsp;
          
           <div class="form-group">
               
               <label>هل تم تحقيق الهدف من الزيارة : </label> &nbsp;&nbsp;
               <label for="oui"> لنعم</label> <input type="radio" id="oui" name="realiser" value="oui" class="form-control" >&nbsp;&nbsp;
                   
                   <!--<input type="radio" id="oui" name="realiser" value="oui"  checked
                                                       onclick="document.getElementById('dateP').disabled = 'disabled ' " > -->
                
                <label for="non"> لا</label> <input type="radio" id="non" name="realiser" value="non" class="form-control" >
                   <!--<input type="radio" id="non" name="realiser" value="non" 
                                                 onclick="document.getElementById('dateP').disabled = '' ">-->
    </div>&nbsp;&nbsp;
        
                
    <button type="submit" class="btn btn-primary" name="submit" id="aj" value="Recherche">Recherche</button>
        </div>
  </form>
      
</div>
        
          
                
          <?php 
                
          if(isset($_POST['submit'])) {
                
                $fields = array('nomPrenom', 'cin', 'date', 'sujet', 'typeDem', 'realiser', 'nomVisite');
                $conditions = array();
               
                
                foreach($fields as $field){
                    
                    if(isset($_POST[$field]) && $_POST[$field] != '') {
                       
                        $conditions[] = "`$field` LIKE '%" . mysqli_real_escape_string($dbhandle,$_POST[$field]) . "%' ";
                     
                }
                    }
                
                
                $query = "SELECT * FROM visitypobj INNER JOIN visiteur ON visitypobj.idVisiteur = visiteur.idVisiteur 
                                                   INNER JOIN type ON visitypobj.idTypeVisite = type.idTypeVisite
                                                   INNER JOIN objet ON visitypobj.idObjet = objet.idObjet INNER JOIN destination ON objet.idDestin = destination.idDestin ";
               
                if(count($conditions) > 0) {
                   
                    $query .= "WHERE " . implode (' AND ', $conditions); 
                    $query .= "GROUP BY visiteur.idVisiteur;";
                }
                
                $result = mysqli_query($dbhandle,$query); 
                
           ?>   
                
      <?php     
        echo( " <div class=''> <div class='container'> 
                    <h3 class='title' align='center'>جدول البحث</h3>  
                <br />  
                <div class='table-responsive'>  
        <table id='visitor_data' class='table table-striped table-bordered'>" );
                         echo( "  <thead>
                                    <tr><th >الإسم و النسب </th>
                                        <th >رقم البطاقة الوطنية </th>
                                        <th >تاريخ الزيارة </th>
                                        <th > الموضوع  </th>
                                        <th > نوع الطلب </th>
                                        <th > القسم </th>
                                    </tr>
                                    </thead> <tbody> " );
              
                         while( $rs = mysqli_fetch_array($result) )
                         {   ?>  
            
                    <?php echo "<tr>"; ?>
                                <?php echo "<td >" .$rs['nomPrenom']. "</td>"; ?>
                                <?php echo "<td >" .$rs['cin']. "</td>"; ?>
                                <?php echo "<td >" .$rs['date']. "</td>"; ?>  
                                <?php echo "<td >" .$rs["sujet"]. "</td>"; ?> 
                                <?php echo "<td >" .$rs["typeDem"]. "</td>"; ?> 
                                <?php echo "<td >" .$rs["nomDiv"]. "</td>"; ?>
                     <?php } }?>
                     <?php echo "</tr> </tbody>"; ?> 
        
                      <?php   echo( " </table> </div>  </div> </div>" );    ?>
          

          </div>
          
        </div>
        

    </body>

</html>
<script>  
 $(document).ready(function(){  
      $('#visitor_data').DataTable();  
 });  
 </script> 
<script src="js/dataTable.js"></script>
<script src="js/jquerydataTables.js"></script>

