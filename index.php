<!DOCTYPE html>
<html>
	<head><?php include "connection.php"; ?>

		<title> VisApp </title>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width,initial-scal=1.0">
              <link rel="stylesheet" href="css/ArabicFont.css" type="text/css" media="all">

	</head>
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
        .bouton1 a,.bouton2 a,.bouton3 a {
display:block;
width:150px;
line-height:50px;
text-align:center;
vertical-align:middle;
background:url(images/boutonnoir.png) no-repeat;
color:white;
text-decoration: underline;
font-size: 17px;
            font-family:'Amiri', serif;
}
.bouton1 a:hover, .bouton2 a:hover, .bouton3 a:hover {
background:url(images/boutonnoir2.png) no-repeat;
}
                 .bouton1 {
                     float: right;
                     padding-right: 500px;

                 }
                 .bouton2 {
                     float: right;
                     padding-right: 5px;
                 }
                 .bouton3 {
                     float: right;
                     padding-right: 5px;
                 }
           
        #bg{
            position:fixed;
            left:0;
            top:0;
            z-index: -1;
            margin: 0px 150px 0px 150px ;
            }
        </style>
	<body>
        
        <img src="images/acceuil.jpg" id="bg" alt="">
    <div  class="bouton1">
  <p>
   <a  href="inscription.php">تسجيل الزوار و المرتفقين</a>
</p>
    </div>
    <div class="bouton2">
        <p>
        <a href="rechP1.php">البحث عن المعطيات</a>
        </p>
    </div>
            
<div class="bouton3">
 <p>
   <a href="event.php">المواعيد و التظاهرات</a>
 </p>
</div>
       
	</body>
</html>
