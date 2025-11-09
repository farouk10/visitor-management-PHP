<!DOCTYPE html>

<html>
    
<head>
    
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>

    </head>

    <body>

<?php
    
    require_once("connection.php");
        
    $query = " SELECT * FROM Objet,destination WHERE idObjet = '".$_POST["idObjet"]."' AND Objet.idDestin=destination.idDestin ";
    
    
    $result = mysqli_query($dbhandle,$query);
    
?>

        <?php
	while($rs = mysqli_fetch_array($result)) {
        ?>

        <table width="630">
           
                <tr>
                    <td><label for="Div">القسم</label>
                    <input type='text' name="nomDiv" value= '<?php echo $rs["nomDiv"]; ?>'></td>
               
                    <td><label for="Serv" >المصلحة</label>
                    <input type='text' name="nomServ" value= '<?php echo $rs["nomServ"]; ?>'></td>
                    
                    <td><label for="telServ">هاتف رئيس المصلحة</label>
                    <input type='text' name="telServ" value= '<?php echo $rs["telServ"]; ?>'></td>
                 </tr>               
                   
                <tr>
                    <td><label for="etage">الطابق
                        </label>
                   <input type="text"  name="etage"  value= '<?php echo $rs["etage"]; ?>'></td>
                                
                </tr>

                   <tr>
                    <td><label for="DP">المديرية الإقليمية</label>
                    <input type="checkbox" name="DP" <?php if($rs["DP"] == 'DP') {echo 'checked';} ?>>
                       
                    <td><label for="etabScol">المؤسسة التعليمية</label>
                      <input type="checkbox" name="etabScolaire"  <?php if($rs["etabScolaire"] == 'etabScolaire') {echo 'checked';} ?>> 
                    <td><label for="Aref">Aref</label>
                   <input type="checkbox" name="Aref" <?php if($rs["Aref"] == 'Aref') {echo 'checked';} ?>>

                       </td>
                                
                 </tr>       
              
                </table>

        
        <?php
        }
        ?>
        

        
    </body>

</html>