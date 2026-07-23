<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
include './conexao.php';

if ( isset($_REQUEST["txtnome"]) &&
     isset($_REQUEST["txtsobrenome"]) &&
     isset($_REQUEST["linha"])   ){
    $nome = $_REQUEST["txtnome"];
    $sobrenome = $_REQUEST["txtsobrenome"];
    $id = $_REQUEST["linha"];
    // comando para a tualizar um registro
    $sql = "update pessoa set nome ='$nome',sobrenome = '$sobrenome' where id = $id ";
 /* 
    define("dsn", 'mysql:host=localhost;dbname=Exercicio');
    define("username" , 'root');
    define("password", '');
    
   try {
        $conexao = new PDO(dsn, username, password); 
        $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
    }
    catch ( PDOException $e )
    {
      echo 'Erro ao conectar com o MySQL: ' . $e->getMessage();
    }
 * 
 */
    // comando para executar a atualização e obter a quantidade de linhas afetadas.
    // não estou utilizado a informação obtida.
 $row = $conexao->exec($sql);
    
    
}
header("Location: ./impressao.php");