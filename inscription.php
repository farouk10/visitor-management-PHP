<!DOCTYPE html>
<html>
	<head><?php include "connection.php"; ?>
		<title> تسجيل الزوار و المرتفقين </title>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0">

            <link rel="stylesheet" type="text/css" href="css/recherche.css">

        <!--    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.0/jquery.min.js"></script>  -->

        <style>
              @import url(https://fonts.googleapis.com/earlyaccess/amiri.css);
  /* font-family: 'Amiri', serif; */
  
  @import url(https://fonts.googleapis.com/earlyaccess/droidarabicnaskh.css);
  /*font-family: 'Droid Arabic Naskh', serif;*/
  
  @import url(https://fonts.googleapis.com/earlyaccess/lateef.css);
  /* font-family: 'Lateef', serif; */
  
  @import url(https://fonts.googleapis.com/earlyaccess/scheherazade.css);
  /*font-family: 'Scheherazade', serif;*/
  
  @import url(https://fonts.googleapis.com/earlyaccess/thabit.css);
  /* font-family: 'Thabit', serif; */
            
             
            body {
            /*   background: #EFEFEF; */
                padding: 0px;   
                margin: 0px 104px 0px 104px; 
            }   
                
           fieldset {
                
                background: #EFEFEF;
                border: 1px;
                width: 500px;
                margin-bottom: 20px;
                margin: 20px auto;
                
            }
   
                label,input{
                
                display: block;
                width: 200px;
                margin-bottom: 5px;
              
            }

           legend {
                background: #FFF;
                border: 4px solid #ccc;
                border-radius : 7px;
            }
           
            textarea {
    overflow-y: scroll;
    height: 100px;
    resize: none; /* Remove this if you want the user to resize the textarea */
                }
            
            
            label { 
            
    clear: both;
    float:left;
    margin-right:5px;
}
            
        .obligatoire {color: red;}
            
        #titre{
            background-color: antiquewhite;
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
        
	</head>
    <script>
        
        function getobjet(val)
        
        {
            
            $.ajax({
                
                type:"POST",
                url: "get_destination.php",
                data: 'idObjet='+val,
                success: function(data){
                $("#inpt").html(data);
                }

            });
        }
        
    </script>
 
    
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
	           
            
              <center> <h3 id="titre" dir="rtl"> تسجيل الزوار و المرتفقين :</h2> </center>

  
        <form name="registre" action="ajout.php" method="post">               
            
            <fieldset >
            
            <legend >معطيات شخصية للزائر</legend>
                <table width="630">
            <tr>
                <td><label for="nom">الإسم و النسب
                    </label></td>
                <td><input type="text" id="nom" name="nomPrenom" id="" value= "" required></td>
    
            </tr>
                    
            <tr>
                <td><label for="cin">رقم البطاقة الوطنية</label></td>
                <td><input type="text" name="cin" id="cin" value= "" required></td>        
            
            </tr>
            
            <tr>
            <td></label >الجنس</label></td>
             <td><select name="sexe" id="" value= "" required>
                    <option value="ذكر">ذكر</option>
                    <option value="أنثى">أنثى</option>
                 </select>
                </td>
            </tr>
            
            
            
            <tr>
            <td><label for="date">التاريخ</label></td>
            <td><input type="date" name="date" id="date" value= "" placeholder="aaaa-mm-jj" required>
            </td>
            </tr>
                 
           
                    
            <tr>
            <td><label for="tel" >الهاتف</label></td>
            <td><input type="text" name="tel" id="tel" value="" required></td>
            </tr>
                    
            <tr>
            <td><label for="email" >البريد الإلكتروني</label></td>
            <td><input type="email" name="email" id="email" value= "" required></td>
            </tr>
                                        
                    
                </table>
        
                    
        </fieldset>
    
            
            
         <fieldset >
            
            <legend >الهدف من الزيارة</legend>
                <table width="630">
           
             <tr>
                 <td>نوع الزيارة </td>
                     <td>
                         <select name="nomVisite" id="" value= "" required>                            
                             <option id="1" value="visiteur"> زائر </option> 
                             <option id="2" value="père"> أب </option>
                             <option id="3" value="x"> x </option>
                         </select>
                     </td>
            </tr>
                    
            <tr>           
                    <td>نوع الطلب</td>
                    <td>
                        <select id="" name="typeDem" id="objet-list" value= "" onchange="getobjet(this.value);" required> 
                            <option value= "" >لائحة الطلبات</option>
                            <?php
                                $sql="SELECT * FROM objet ";
                                $result=$dbhandle->query($sql);
                                $i=0;
                                while($rs=$result->fetch_assoc()){ ?>
                            <option id='<?php echo $i=$i+1; ?>' value= "<?php echo $rs["idObjet"] ?>" ><?php echo $rs["typeDem"] ?> </option>
                                
                           <?php } ?>
                            
                         </select>     
                    </td>
                    
            </tr>
                    
            <tr>     
                    <td><label for="sujet" >الموضوع</label></td>
                        
                    <td>
                        <textarea id="sujet" name="sujet" rows="4" cols="50" required>
                        </textarea>
                    </td>                                 
            </tr>
 
                </table>
            
        </fieldset>
                        
            
            
            <fieldset >
             
            <legend >الجهة المعنية</legend>
                
            <div id="inpt">
               <table width="630">
           
                <tr>
                    <td><label for="Div">القسم</label>
                    <input type="text"  name="nomDiv"  value= ''></td>
                                
               
                    <td><label for="Serv" >المصلحة</label>
                    <input type="text" name="nomServ"  value= ''></td>
                                
                    <td><label for="telServ">هاتف رئيس المصلحة</label>
                    <input type="text"  name="telServ" value= ''></td>
                 </tr>               
                   
                   
                <tr>
                    <td><label for="etage">الطابق
                        </label>
                   <input type="text"  name="etage"  value= ''></td>
                                
                </tr>

                   <tr>
                    <td><label for="DP">المديرية الإقليمية</label>
                    <input type="checkbox"  name="DP" value=''></td>

                    <td><label for="etabScol">المؤسسة التعليمية</label>
                    <input type="checkbox"  name="etabScolaire" value=''></td>
                       
                    <td><label for="Aref">Aref</label>
                    <input type="checkbox" name="Aref" value=''></td>
                                
                 </tr>       
              
                </table>
                </div>
            
            </fieldset>
            
      
            
        <fieldset >
             
            <legend >مدى تحقيق الهدف من الزيارة</legend>
               <table width="630">
           
            <tr>
               <td> <label>هل تم تحقيق الهدف من الزيارة</label> </td>
               <td><label for="oui"> نعم</label> <input type="radio" id="oui" name="realiser" value="oui"  checked >
                   
                   <!--<input type="radio" id="oui" name="realiser" value="oui"  checked
                                                       onclick="document.getElementById('dateP').disabled = 'disabled ' " > -->
                
                <label for="non"> لا</label> <input type="radio" id="non" name="realiser" value="non" >
                   <!--<input type="radio" id="non" name="realiser" value="non" 
                                                 onclick="document.getElementById('dateP').disabled = '' ">-->
                </td>
                  
            </tr>
                
            <tr>
            <td><label for="dateP">موعد الزيارة المقبلة</label></td>
                
                <div id="PDate">
            <td><input type="date" id="dateP" name="DateProchVisit" value= "" placeholder="aaaa-mm-jj" ></td>
                </div>
                
            </tr>
                    <tr>     
                    <td><label for="req">ملاحظات الجهة المعنية</label> </td>
                        
                    <td>
                        <textarea id="req" name="remarque" rows="4" cols="50">
                        </textarea>
                    </td>                                 
            </tr>
             
 
                </table>
            
        </fieldset>
    
             <tr>
                
                 <td><center> <input type="submit" name="aj" id="aj" value="تسجيل"></center></td>
            </tr>
            
    
    </form>
    </div>
</div>
</div>

</body>
</html>
<script src="js/ajax.js"></script>
<script src="js/ajax1.js"></script>