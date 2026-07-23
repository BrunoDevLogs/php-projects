<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
include '../conexao.php';
if ( isset($_REQUEST["id"]) &&
     isset($_REQUEST["txtnome"]) &&
     isset($_REQUEST["txtdescricao"])&&
     isset($_REQUEST["txtquantidade"]) ){
    $nome = $_REQUEST["txtnome"];
    $descricao = $_REQUEST["txtdescricao"];
    $qtd = $_REQUEST["txtquantidade"];
    $id = $_REQUEST["id"];
    // COMANDO EM SQL PARA EXECUTAR A INSERÇÀO DO DADO
    $sql = "insert into produto (codigo_prod,nome ,DESCRICAO,QTD) values "
            . "('$id','$nome','$descricao',$qtd)";
    
    /* 
     * define("dsn", 'mysql:host=localhost;dbname=Exercicio');
    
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
    // ORDER PARA EXECUTRAR O COMANDO SQL
    // $ROW ARMAZENA A QUANTIDADE DE REGISTROS INSERIDOS.
    $row = $conexao->exec($sql);
    
}
header("Location: ./impressao.php");