<?php
$host='localhost';$dbname='os_deploy_db';$username='root';$password='';
try{
$pdo=new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4",$username,$password,[
PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
PDO::ATTR_EMULATE_PREPARES=>false,
]);
}catch(PDOException $e){die("db conn fail lol: ".htmlspecialchars($e->getMessage()));}
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}