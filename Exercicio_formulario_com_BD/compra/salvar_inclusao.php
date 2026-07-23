<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
include '../conexao.php';
if ( isset($_REQUEST["id_pessoa"]) &&
     isset($_REQUEST["id_produto"]) &&
     isset($_REQUEST["txtquantidade"]) ){
    $id_pessoa = $_REQUEST["id_pessoa"];
    $id_produto = $_REQUEST["id_produto"];
    $qtd = $_REQUEST["txtquantidade"];
    
    // COMANDO EM SQL PARA EXECUTAR A INSERÇÀO DO DADO
    $sql = "insert into compra (id_pessoa,codigo_prod,qtd) values "
            . "('$id_pessoa','$id_produto',$qtd)";
    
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
    // $ROW ARMAZENA A QUANTIDADE DE REGISTROS INSERIDOS
    // 
    
    $row = $conexao->exec($sql);
    $sql = "update produto set QTD = QTD - $qtd where codigo_prod = '$id_produto'";
    $row = $conexao->exec($sql);
}
header("Location: ../index.php");