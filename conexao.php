<?php

$host = 'sql303.infinityfree.com'; 
$db   = 'if0_41695923_empresa';    
$user = 'if0_41695923';           
$pass = 'A9SqhuUaNPJ';         

try {

     $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
     
   
     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
     
} catch (PDOException $e) {
     
     echo "Erro na conexão com o banco de dados: " . $e->getMessage();
}