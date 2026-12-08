<?php 
$user=$_GET['user']??'';?>
<html><head><title>welcome page</title></head>
<body><h2 align="center">welcome<?php
echo htmlspecialchars($user);?></h2>
<center><a href="20.php" target="_blank">
Logout</a></center></body></html>
