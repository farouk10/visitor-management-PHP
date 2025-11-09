<!DOCTYPE html>
<html>
	<head><?php include "connection.php"; ?>
		<title> VisApp </title>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width,initial-scal=1.0">
	</head>
    
        
	<body>
        <form name="registre" action="rech.php" method="post"> 
        <table>
            <tr>
                <td><label for="nom">الإسم و النسب
                    </label></td>
                <td><input type="text" id="nom" name="nomPrenom" id="" value= ""></td>
    
            </tr>
        
        <tr>
                <td><label for="cin">رقم البطاقة الوطنية</label></td>
                <td><input type="text" name="cin" id="cin" value= ""></td>        
            
            </tr>
            
            <tr>
            <td><label for="date">التاريخ</label></td>
            <td><input type="date" name="date" id="date" value= "" >
            </td>
            </tr>
                 
          </table>  
            
            <tr>
                
                 <td> <input type="submit" name="aj" id="aj" value="recherche"> </td>
            </tr>
            
        </form>
        
       <table border="1">
                       <tr><th>date </th> <th> sujet </th>
        
 
                        
        
                     </table>

        
	</body>
</html>
