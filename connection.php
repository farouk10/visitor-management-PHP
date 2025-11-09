<?php


define("HOSTNAME","localhost");
define("USERNAME","root");
define("PASSWORD","");
define("DATABASE","app");

$dbhandle = new mysqli(HOSTNAME,USERNAME,PASSWORD,DATABASE) or die("Unable to connect to Database");

mysqli_set_charset($dbhandle,"utf8");


?> 