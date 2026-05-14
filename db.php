<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
if($_SERVER['REQUEST_METHOD']=="OPTIONS"){ exit; }
$conn=new mysqli("localhost","root","Santhanam@123","library_db");
if($conn->connect_error){ die("DB Connection failed"); }
header("Content-Type: application/json");
?>